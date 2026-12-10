<?php

/*
| Effective test configuration and in-process fail-closed guards (S0-T06 FR-04, FR-05, FR-07; AC-04, AC-05).
| No test here contacts a server: guards fail before any PDO or Redis socket is created.
*/

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Container\Container;
use Illuminate\Database\Events\MigrationsStarted;
use Illuminate\Database\PostgresConnection;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\BootProviders;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables;
use Illuminate\Foundation\Bootstrap\RegisterFacades;
use Illuminate\Foundation\Bootstrap\RegisterProviders;
use Illuminate\Redis\RedisManager;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Tests\Support\TestEnvironmentPreflight;

/*
| The console kernel's bootstrappers without HandleExceptions and SetRequestForConsole, so that bootstrapping a
| second application inside a test leaves PHP's global error and exception handlers untouched.
*/
const S0T06_BOOTSTRAPPERS = [
    LoadEnvironmentVariables::class,
    LoadConfiguration::class,
    RegisterFacades::class,
    RegisterProviders::class,
    BootProviders::class,
];

/**
 * Counts resolutions of a driver's connector. A refused connection must never reach its connector,
 * so the count proves that no PDO connection was attempted.
 */
function s0t06SpyConnector(string $driver, ?Application $app = null): object
{
    $spy = new class
    {
        public int $count = 0;
    };

    ($app ?? app())->bind("db.connector.{$driver}", function () use ($spy): never {
        $spy->count++;

        throw new LogicException('A refused connection must never reach its connector.');
    });

    return $spy;
}

function s0t06FreshApplication(): Application
{
    $app = require base_path('bootstrap/app.php');
    $app->useEnvironmentPath($_ENV['S0T02_TEST_ENV_DIRECTORY'] ?? base_path('tests/fixtures'));
    $app->loadEnvironmentFrom('testing.env');

    return $app;
}

/**
 * A second application replaces the global container and facade roots; give them back to the test application.
 */
function s0t06RestoreTestApplication(Application $app): void
{
    Container::setInstance($app);
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication($app);
}

it('resolves the effective configuration to SQLite :memory: and the in-process drivers', function (): void {
    expect(TestEnvironmentPreflight::assertEffectiveConfiguration($this->app))->toBe(TestEnvironmentPreflight::MODE_AGENT)
        ->and(PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION)->toBe('8.3')
        ->and(extension_loaded('pdo_sqlite'))->toBeTrue()
        ->and($this->app->configurationIsCached())->toBeFalse()
        ->and(Config::get('app.env'))->toBe('testing')
        ->and(Config::get('database.default'))->toBe('sqlite')
        ->and(Config::get('database.connections.sqlite.database'))->toBe(':memory:')
        ->and((string) Config::get('database.connections.sqlite.url'))->toBe('')
        ->and(Config::get('queue.failed.database'))->toBe('sqlite')
        ->and(Config::get('cache.default'))->toBe('array')
        ->and(Config::get('session.driver'))->toBe('array')
        ->and(Config::get('queue.default'))->toBe('sync')
        ->and(Config::get('mail.default'))->toBe('array')
        ->and(Config::get('broadcasting.default'))->toBeNull();
});

it('refuses an unauthorized connection on every resolution and never caches it', function (): void {
    $connectorResolutions = s0t06SpyConnector('pgsql');
    $refusals = 0;

    foreach (range(1, 3) as $attempt) {
        try {
            DB::connection('pgsql');
        } catch (RuntimeException $exception) {
            expect($exception->getMessage())->toContain('Database connection [pgsql] with driver [pgsql] is not authorized');
            $refusals++;
        }

        // The refused connection is not cached, so it cannot be retrieved and used afterwards.
        expect(DB::getConnections())->not->toHaveKey('pgsql');
    }

    expect($refusals)->toBe(3)
        ->and(fn () => DB::connection('pgsql')->select('select 1'))->toThrow(RuntimeException::class, 'is not authorized')
        ->and(fn () => DB::connection('pgsql::read'))->toThrow(RuntimeException::class, 'is not authorized')
        ->and(fn () => DB::reconnect('pgsql'))->toThrow(RuntimeException::class, 'is not authorized')
        ->and(fn () => DB::connectUsing('s0t06_dynamic', Config::get('database.connections.pgsql')))->toThrow(RuntimeException::class, 'is not authorized')
        ->and(fn () => DB::build(Config::get('database.connections.pgsql')))->toThrow(RuntimeException::class, 'is not authorized')
        ->and(DB::getConnections())->not->toHaveKeys(['pgsql', 'pgsql::read', 's0t06_dynamic'])
        // No PostgreSQL connector was ever resolved, so no PDO connection was attempted.
        ->and($connectorResolutions->count)->toBe(0);
});

it('refuses MySQL, MariaDB and SQL Server connections on every resolution', function (string $driver): void {
    $name = "s0t06_{$driver}";
    Config::set("database.connections.{$name}", ['driver' => $driver, 'host' => '192.0.2.10', 'database' => 's0t06_disposable']);
    $connectorResolutions = s0t06SpyConnector($driver);

    foreach (range(1, 2) as $attempt) {
        expect(fn () => DB::connection($name))->toThrow(RuntimeException::class, "Database connection [{$name}] with driver [{$driver}] is not authorized")
            ->and(DB::getConnections())->not->toHaveKey($name);
    }

    expect($connectorResolutions->count)->toBe(0);
})->with(['mysql', 'mariadb', 'sqlsrv']);

it('refuses a file-based SQLite connection on every resolution and never touches the file', function (): void {
    $path = sys_get_temp_dir().'/s0t06-guard-'.bin2hex(random_bytes(6)).'.sqlite';
    Config::set('database.connections.s0t06_file', ['driver' => 'sqlite', 'database' => $path, 'prefix' => '']);
    Config::set('database.connections.s0t06_file_url', ['driver' => 'sqlite', 'url' => 'sqlite://'.$path, 'database' => ':memory:']);
    $connectorResolutions = s0t06SpyConnector('sqlite');

    foreach (range(1, 2) as $attempt) {
        expect(fn () => DB::connection('s0t06_file'))
            ->toThrow(RuntimeException::class, 'Database connection [s0t06_file] with driver [sqlite] is not authorized')
            ->and(fn () => DB::connection('s0t06_file_url'))
            ->toThrow(RuntimeException::class, 'Database connection [s0t06_file_url] with driver [sqlite] is not authorized')
            ->and(DB::getConnections())->not->toHaveKeys(['s0t06_file', 's0t06_file_url']);
    }

    expect($connectorResolutions->count)->toBe(0)
        ->and(file_exists($path))->toBeFalse();
});

it('still allows SQLite :memory: connections', function (): void {
    Config::set('database.connections.s0t06_memory', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']);

    expect(DB::connection()->getDriverName())->toBe('sqlite')
        ->and(DB::connection()->selectOne('select 1 as ok')->ok)->toBe(1)
        ->and(DB::connection('s0t06_memory')->selectOne('select 2 as ok')->ok)->toBe(2)
        ->and(DB::connection('s0t06_memory'))->toBe(DB::connection('s0t06_memory'));
});

it('removes a refused connection built by a custom resolver and refuses it again', function (): void {
    $pdoAttempts = new class
    {
        public int $count = 0;
    };

    // A DB::extend() resolver bypasses the connection factory; the ConnectionEstablished backstop still applies.
    DB::extend('s0t06_custom', function (array $config, string $name) use ($pdoAttempts): PostgresConnection {
        return new PostgresConnection(function () use ($pdoAttempts): never {
            $pdoAttempts->count++;

            throw new LogicException('The PDO of a refused connection must never be created.');
        }, (string) $config['database'], '', $config + ['name' => $name]);
    });
    Config::set('database.connections.s0t06_custom', ['driver' => 'pgsql', 'host' => '192.0.2.10', 'database' => 's0t06_disposable']);

    try {
        foreach (range(1, 2) as $attempt) {
            expect(fn () => DB::connection('s0t06_custom'))
                ->toThrow(RuntimeException::class, 'Database connection [s0t06_custom] with driver [pgsql] is not authorized')
                ->and(DB::getConnections())->not->toHaveKey('s0t06_custom');
        }

        expect($pdoAttempts->count)->toBe(0);
    } finally {
        DB::forgetExtension('s0t06_custom');
    }
});

it('refuses to resolve Redis on every attempt and never builds a Redis manager or connection', function (): void {
    foreach (range(1, 2) as $attempt) {
        expect(fn () => app('redis'))->toThrow(RuntimeException::class, 'Redis is never used by automated tests')
            ->and(fn () => app(RedisManager::class))->toThrow(RuntimeException::class, 'Redis is never used by automated tests')
            ->and(fn () => app('redis.connection'))->toThrow(RuntimeException::class, 'Redis is never used by automated tests')
            ->and(fn () => Redis::connection('queue'))->toThrow(RuntimeException::class, 'Redis is never used by automated tests')
            ->and(fn () => Cache::store('redis'))->toThrow(RuntimeException::class, 'Redis is never used by automated tests')
            ->and(fn () => Queue::connection('redis'))->toThrow(RuntimeException::class, 'Redis is never used by automated tests');
    }

    $redisInstanceExists = (fn (): bool => isset($this->instances['redis']))->call(app());

    expect(app()->resolved('redis'))->toBeFalse()
        ->and($redisInstanceExists)->toBeFalse();
});

it('refuses to install the guards on an application that has already bootstrapped', function (): void {
    expect(fn () => TestEnvironmentPreflight::protect($this->app))
        ->toThrow(RuntimeException::class, 'Test guards must be installed before the application bootstraps.');
});

it('refuses an unauthorized connection opened by a service provider during bootstrap', function (): void {
    $app = s0t06FreshApplication();
    $connectorResolutions = s0t06SpyConnector('pgsql', $app);

    TestEnvironmentPreflight::protect($app);

    $app->beforeBootstrapping(BootProviders::class, function (Application $app): void {
        $app->register(new class($app) extends ServiceProvider
        {
            public function boot(): void
            {
                $this->app['db']->connection('pgsql')->getPdo();
            }
        });
    });

    try {
        expect(fn () => $app->bootstrapWith(S0T06_BOOTSTRAPPERS))
            ->toThrow(RuntimeException::class, 'Database connection [pgsql] with driver [pgsql] is not authorized');

        expect($app['db']->getConnections())->not->toHaveKey('pgsql')
            ->and($connectorResolutions->count)->toBe(0);
    } finally {
        s0t06RestoreTestApplication($this->app);
    }
});

it('stops the bootstrap on an unsafe configuration before any service provider registers', function (): void {
    $app = s0t06FreshApplication();
    $providersRegistered = false;

    // Registered first, so it runs right after the configuration loads and before the guard's check.
    $app->afterBootstrapping(LoadConfiguration::class, function (Application $app): void {
        $app['config']->set('database.default', 'pgsql');
    });

    TestEnvironmentPreflight::protect($app);

    $app->beforeBootstrapping(RegisterProviders::class, function () use (&$providersRegistered): void {
        $providersRegistered = true;
    });

    try {
        expect(fn () => $app->bootstrapWith(S0T06_BOOTSTRAPPERS))
            ->toThrow(RuntimeException::class, 'database.default must resolve to the SQLite in-memory connection');

        expect($providersRegistered)->toBeFalse()
            ->and($app->resolved('db'))->toBeFalse();
    } finally {
        s0t06RestoreTestApplication($this->app);
    }
});

it('refuses destructive commands and migrations unless the default connection is SQLite :memory:', function (string $command): void {
    Config::set('database.default', 'pgsql');

    expect(fn () => event(new CommandStarting($command, new ArrayInput([]), new NullOutput)))
        ->toThrow(RuntimeException::class, "Destructive test operation [{$command}] is only allowed against SQLite :memory:")
        ->and(fn () => event(new MigrationsStarted('up')))
        ->toThrow(RuntimeException::class, 'Destructive test operation [migrations] is only allowed against SQLite :memory:');
})->with(['migrate', 'migrate:fresh', 'migrate:refresh', 'db:wipe', 'db:seed']);

it('stops a migration against a server database before any PDO is created', function (): void {
    Config::set('database.default', 'pgsql');

    expect(fn () => $this->artisan('migrate', ['--force' => true])->run())
        ->toThrow(RuntimeException::class, '[S0-T06 test preflight]');

    expect(DB::getConnections())->not->toHaveKey('pgsql')
        ->and(fn () => DB::connection('pgsql'))->toThrow(RuntimeException::class, 'is not authorized');
});

it('allows destructive commands against SQLite :memory:', function (): void {
    $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

    expect(DB::connection()->getDriverName())->toBe('sqlite');
});

it('recognises only an exclusive pgsql group selection for operator mode', function (array $argv, bool $expected): void {
    expect(TestEnvironmentPreflight::argumentsSelectOnlyPgsqlGroup($argv))->toBe($expected);
})->with([
    'equals form' => [['pest', '--group=pgsql'], true],
    'separate form' => [['pest', '--group', 'pgsql'], true],
    'no group' => [['pest'], false],
    'other group' => [['pest', '--group=feature'], false],
    'mixed groups' => [['pest', '--group=pgsql', '--group=feature'], false],
]);

it('accepts operator PostgreSQL mode only for the positively identified target, from configuration alone', function (): void {
    Config::set('database.default', 'pgsql');
    Config::set('database.connections.pgsql.host', '192.0.2.10');
    Config::set('database.connections.pgsql.database', 's0t06_disposable');
    Config::set('database.connections.pgsql.url', null);

    putenv(TestEnvironmentPreflight::OPERATOR_FLAG.'=1');

    try {
        putenv(TestEnvironmentPreflight::OPERATOR_TARGET.'=192.0.2.10/s0t06_disposable');
        expect(TestEnvironmentPreflight::assertEffectiveConfiguration($this->app))->toBe(TestEnvironmentPreflight::MODE_OPERATOR_PGSQL);

        putenv(TestEnvironmentPreflight::OPERATOR_TARGET.'=192.0.2.10/s0t06_other');
        expect(fn () => TestEnvironmentPreflight::assertEffectiveConfiguration($this->app))
            ->toThrow(RuntimeException::class, 'Operator PostgreSQL mode requires '.TestEnvironmentPreflight::OPERATOR_TARGET);
    } finally {
        putenv(TestEnvironmentPreflight::OPERATOR_FLAG);
        putenv(TestEnvironmentPreflight::OPERATOR_TARGET);
    }

    expect(fn () => TestEnvironmentPreflight::assertEffectiveConfiguration($this->app))
        ->toThrow(RuntimeException::class, 'database.default must resolve to the SQLite in-memory connection')
        ->and(DB::getConnections())->not->toHaveKey('pgsql');
});
