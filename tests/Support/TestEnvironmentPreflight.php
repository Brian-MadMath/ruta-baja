<?php

namespace Tests\Support;

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Container\Container;
use Illuminate\Database\Connectors\ConnectionFactory;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Database\Events\MigrationsStarted;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use RuntimeException;

/**
 * Effective-configuration preflight and fail-closed service guards for every automated test (S0-T06).
 *
 * Default (agent) mode accepts only PHP 8.3, SQLite :memory: and Laravel's in-process drivers.
 * The explicit operator PostgreSQL mode (docs/development/testing-and-quality-gates.md §5.5)
 * changes only the database target, never the in-process cache, session, queue, mail or broadcast drivers.
 *
 * Messages never include hosts, ports, users, passwords or connection strings.
 */
final class TestEnvironmentPreflight
{
    public const MODE_AGENT = 'agent';

    public const MODE_OPERATOR_PGSQL = 'operator-pgsql';

    public const OPERATOR_FLAG = 'RUTABAJA_OPERATOR_PGSQL_VERIFICATION';

    public const OPERATOR_TARGET = 'RUTABAJA_OPERATOR_PGSQL_TARGET';

    public const PGSQL_GROUP = 'pgsql';

    /**
     * Commands that create, change or destroy schema or data. They may only target SQLite :memory:.
     */
    private const DESTRUCTIVE_COMMANDS = [
        'db:seed',
        'db:wipe',
        'migrate',
        'migrate:fresh',
        'migrate:install',
        'migrate:refresh',
        'migrate:reset',
        'migrate:rollback',
        'schema:dump',
    ];

    /**
     * Checks that need no application: PHP 8.3, pdo_sqlite, no cached configuration, operator group selection.
     *
     * @param  list<string>  $argv
     */
    public static function assertProcessPreconditions(string $basePath, array $argv = []): void
    {
        if (PHP_MAJOR_VERSION !== 8 || PHP_MINOR_VERSION !== 3) {
            self::refuse('PHP 8.3 is required for automated tests; running PHP '.PHP_VERSION.'.');
        }

        if (! extension_loaded('pdo_sqlite')) {
            self::refuse('The pdo_sqlite extension is required for automated tests.');
        }

        if (is_file(self::cachedConfigurationPath($basePath))) {
            self::refuse('Cached application configuration is present; run "php artisan config:clear" in the task worktree.');
        }

        if (self::operatorFlagRequested() && ! self::argumentsSelectOnlyPgsqlGroup($argv)) {
            self::refuse('Operator PostgreSQL verification runs only the "'.self::PGSQL_GROUP.'" group: pass --group='.self::PGSQL_GROUP.'.');
        }
    }

    /**
     * Inspects the booted application's effective configuration and returns the accepted mode.
     */
    public static function assertEffectiveConfiguration(Application $app): string
    {
        $config = $app['config'];

        if ($app->configurationIsCached() || is_file($app->getCachedConfigPath())) {
            self::refuse('Cached application configuration is active.');
        }

        if ($config->get('app.env') !== 'testing' || ! $app->environment('testing')) {
            self::refuse('APP_ENV must resolve to "testing".');
        }

        $get = fn (string $key): mixed => $config->get($key);

        self::assertInProcessDrivers($get);

        $default = $config->get('database.default');

        if ($default === 'sqlite') {
            self::assertSqliteInMemory($config->get('database.connections.sqlite'), 'database.default');
            self::assertFailedJobStore($get);

            return self::MODE_AGENT;
        }

        if ($default === 'pgsql' && self::operatorFlagRequested()) {
            self::assertOperatorTarget($config->get('database.connections.pgsql'));

            return self::MODE_OPERATOR_PGSQL;
        }

        self::refuse('database.default must resolve to the SQLite in-memory connection; resolved ['.self::describe($default).'].');
    }

    /**
     * Installs the fail-closed guards on a fresh application, before its kernel bootstraps.
     *
     * Order of protection:
     * 1. The effective configuration is checked right after it loads (afterBootstrapping LoadConfiguration),
     *    before any service provider registers or boots; a refusal stops the bootstrap.
     * 2. Every database connection is authorized by GuardedConnectionFactory before any connection object,
     *    connector or PDO exists, so a refused connection is never cached and stays refused on every retry.
     * 3. A ConnectionEstablished backstop covers resolvers registered through DB::extend(): it removes the
     *    refused instance from the database manager before refusing, so it cannot be retrieved afterwards.
     * 4. Resolving the Redis manager is refused on every attempt; no Redis connection object is ever built.
     * 5. Destructive commands and migration runs are refused unless the default connection is SQLite :memory:.
     *
     * Until the configuration check accepts operator PostgreSQL mode, only SQLite :memory: is authorized.
     */
    public static function protect(Application $app): void
    {
        if ($app->hasBeenBootstrapped()) {
            self::refuse('Test guards must be installed before the application bootstraps.');
        }

        if ($app->resolved('db') || $app->resolved('db.factory') || $app->resolved('redis')) {
            self::refuse('A database or Redis manager was resolved before the test guards were installed.');
        }

        $mode = self::MODE_AGENT;

        $app->afterBootstrapping(LoadConfiguration::class, function (Application $app) use (&$mode): void {
            $mode = self::assertEffectiveConfiguration($app);
        });

        $authorize = function (array $config, string $name) use (&$mode): void {
            self::assertConnectionAuthorized($config, $name, $mode);
        };

        $app->extend('db.factory', fn (ConnectionFactory $factory, Container $container): ConnectionFactory => new GuardedConnectionFactory($container, $authorize));

        $app->extend('redis', function (): never {
            self::refuse('Redis is never used by automated tests; use the in-process drivers. Live Redis checks are manual (Redis).');
        });

        $events = $app['events'];

        $events->listen(ConnectionEstablished::class, function (ConnectionEstablished $event) use ($app, $authorize): void {
            $connection = $event->connection;

            try {
                $authorize((array) $connection->getConfig(), (string) $connection->getName());
            } catch (RuntimeException $refusal) {
                $manager = $app['db'];

                foreach ($manager->getConnections() as $key => $cached) {
                    if ($cached === $connection) {
                        $manager->purge($key);
                    }
                }

                throw $refusal;
            }
        });

        $events->listen(MigrationsStarted::class, function () use ($app): void {
            self::assertDestructiveTarget($app, 'migrations');
        });

        $events->listen(CommandStarting::class, function (CommandStarting $event) use ($app): void {
            if (in_array($event->command, self::DESTRUCTIVE_COMMANDS, true)) {
                self::assertDestructiveTarget($app, (string) $event->command);
            }
        });
    }

    /**
     * Authorizes one connection configuration: SQLite :memory: always; the identified pgsql target only in
     * operator PostgreSQL mode. Read/write split configurations are refused.
     *
     * @param  array<array-key, mixed>  $config
     */
    public static function assertConnectionAuthorized(array $config, string $name, string $mode): void
    {
        $driver = $config['driver'] ?? null;

        if (! isset($config['read']) && ! isset($config['write'])) {
            if (self::isSqliteInMemory($driver, $config['database'] ?? null, $config['url'] ?? null)) {
                return;
            }

            if ($mode === self::MODE_OPERATOR_PGSQL && $driver === 'pgsql' && self::matchesOperatorTarget($config)) {
                return;
            }
        }

        self::refuse('Database connection ['.$name.'] with driver ['.self::describe($driver).'] is not authorized for automated tests.');
    }

    /**
     * Destructive operations (refresh, migrate, wipe, seed) may only target SQLite :memory: (FR-07).
     */
    public static function assertDestructiveTarget(Application $app, string $operation): void
    {
        $config = $app['config'];
        $default = (string) $config->get('database.default');
        $connection = $config->get("database.connections.{$default}");

        if (! is_array($connection)
            || ! self::isSqliteInMemory($connection['driver'] ?? null, $connection['database'] ?? null, $connection['url'] ?? null)) {
            self::refuse('Destructive test operation ['.$operation.'] is only allowed against SQLite :memory:.');
        }
    }

    public static function operatorFlagRequested(): bool
    {
        return self::processEnvironment(self::OPERATOR_FLAG) === '1';
    }

    /**
     * @param  list<string>  $argv
     */
    public static function argumentsSelectOnlyPgsqlGroup(array $argv): bool
    {
        $groups = [];

        foreach ($argv as $index => $argument) {
            if (str_starts_with($argument, '--group=')) {
                $groups[] = substr($argument, strlen('--group='));
            } elseif ($argument === '--group' && isset($argv[$index + 1])) {
                $groups[] = $argv[$index + 1];
            }
        }

        return $groups !== [] && array_values(array_unique($groups)) === [self::PGSQL_GROUP];
    }

    public static function cachedConfigurationPath(string $basePath): string
    {
        $override = self::processEnvironment('APP_CONFIG_CACHE');

        if ($override === null || $override === '') {
            return $basePath.'/bootstrap/cache/config.php';
        }

        return str_starts_with($override, '/') ? $override : $basePath.'/'.$override;
    }

    public static function isSqliteInMemory(mixed $driver, mixed $database, mixed $url): bool
    {
        return $driver === 'sqlite'
            && $database === ':memory:'
            && ($url === null || $url === '');
    }

    /**
     * @param  callable(string): mixed  $get
     */
    private static function assertInProcessDrivers(callable $get): void
    {
        $cacheStore = self::describe($get('cache.default'));

        if ($cacheStore !== 'array' || $get("cache.stores.{$cacheStore}.driver") !== 'array') {
            self::refuse('cache.default must resolve to the in-process "array" store; resolved ['.$cacheStore.'].');
        }

        if ($get('session.driver') !== 'array') {
            self::refuse('session.driver must resolve to "array"; resolved ['.self::describe($get('session.driver')).'].');
        }

        $queue = self::describe($get('queue.default'));

        if ($queue !== 'sync' || $get("queue.connections.{$queue}.driver") !== 'sync') {
            self::refuse('queue.default must resolve to the in-process "sync" connection; resolved ['.$queue.'].');
        }

        $mailer = self::describe($get('mail.default'));

        if ($mailer !== 'array' || $get("mail.mailers.{$mailer}.transport") !== 'array') {
            self::refuse('mail.default must resolve to the in-process "array" mailer; resolved ['.$mailer.'].');
        }

        $broadcaster = $get('broadcasting.default');

        if ($broadcaster !== null && ($broadcaster !== 'null' || $get('broadcasting.connections.null.driver') !== 'null')) {
            self::refuse('broadcasting.default must resolve to the null broadcaster; resolved ['.self::describe($broadcaster).'].');
        }
    }

    /**
     * @param  callable(string): mixed  $get
     */
    private static function assertFailedJobStore(callable $get): void
    {
        $failedConnection = self::describe($get('queue.failed.database'));

        self::assertSqliteInMemory($get("database.connections.{$failedConnection}"), 'queue.failed.database');
    }

    private static function assertSqliteInMemory(mixed $connection, string $key): void
    {
        if (! is_array($connection)
            || ! self::isSqliteInMemory($connection['driver'] ?? null, $connection['database'] ?? null, $connection['url'] ?? null)) {
            self::refuse($key.' must resolve to SQLite with database ":memory:" and an empty URL; servers, file-based SQLite and URLs are refused.');
        }
    }

    private static function assertOperatorTarget(mixed $connection): void
    {
        if (! is_array($connection) || ($connection['driver'] ?? null) !== 'pgsql') {
            self::refuse('Operator PostgreSQL mode requires the pgsql connection.');
        }

        if (! self::matchesOperatorTarget($connection)) {
            self::refuse('Operator PostgreSQL mode requires '.self::OPERATOR_TARGET.' to name the configured disposable target exactly as "<host>/<database>".');
        }
    }

    /**
     * @param  array<array-key, mixed>  $connection
     */
    private static function matchesOperatorTarget(array $connection): bool
    {
        $target = self::processEnvironment(self::OPERATOR_TARGET);

        if ($target === null || $target === '' || ! empty($connection['url'])) {
            return false;
        }

        $host = $connection['host'] ?? null;
        $database = $connection['database'] ?? null;

        if (! is_string($host) || $host === '' || ! is_string($database) || $database === '') {
            return false;
        }

        return hash_equals($host.'/'.$database, $target);
    }

    private static function processEnvironment(string $key): ?string
    {
        $value = getenv($key);

        return is_string($value) ? $value : null;
    }

    private static function describe(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : get_debug_type($value);
    }

    private static function refuse(string $reason): never
    {
        throw new RuntimeException('[S0-T06 test preflight] '.$reason);
    }
}
