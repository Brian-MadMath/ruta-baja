<?php

namespace App\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;

final class RedisRuntimeConfigurationPolicy
{
    /**
     * @var array<string, string>
     */
    private const LOGICAL_DATABASES = [
        'queue' => '0',
        'cache' => '1',
        'session' => '2',
        'permission' => '3',
    ];

    /**
     * @var list<string>
     */
    private const SOURCE_QUEUES = ['default', 'webhooks', 'media', 'ai', 'maintenance'];

    public static function validate(): void
    {
        self::assertApprovedClient();
        self::assertNonClustered();
        self::assertLogicalDatabaseSeparation();
        self::assertPurposeRouting();
        self::assertProductionDriverSelection();
        self::assertDatabaseConnectionRestrictions();
        self::assertFailedJobPersistenceContract();
        self::assertSourceQueueMap();
        self::assertApprovedDefaultQueueName();
        self::assertQueueTimingConfiguration();
    }

    private static function assertApprovedClient(): void
    {
        if (config('database.redis.client') !== 'phpredis') {
            throw new InvalidArgumentException(
                'REDIS_CLIENT must be phpredis (D27). Predis and other clients are not supported.'
            );
        }
    }

    private static function assertNonClustered(): void
    {
        $cluster = config('database.redis.options.cluster');

        if (in_array($cluster, [true, 1, '1', 'redis', 'cluster'], true)) {
            throw new InvalidArgumentException(
                'REDIS_CLUSTER must remain disabled for approved logical-database separation (D27).'
            );
        }
    }

    private static function assertLogicalDatabaseSeparation(): void
    {
        $namespace = self::environmentNamespace();
        $seenDatabases = [];
        $seenPrefixes = [];

        foreach (self::LOGICAL_DATABASES as $purpose => $expectedDatabase) {
            $connection = config("database.redis.{$purpose}");

            if (! is_array($connection)) {
                throw new InvalidArgumentException("Redis connection [{$purpose}] is not configured.");
            }

            $normalized = RedisConnectionDefinitions::normalizeForConnector($connection);
            $database = (string) ($normalized['database'] ?? '');

            if ($database !== $expectedDatabase) {
                throw new InvalidArgumentException(
                    "Redis purpose [{$purpose}] must use logical database [{$expectedDatabase}]; effective value [{$database}] is not permitted."
                );
            }

            if (in_array($database, $seenDatabases, true)) {
                throw new InvalidArgumentException(
                    'Conflicting Redis logical database allocation: two purposes cannot share the same database number.'
                );
            }

            $seenDatabases[] = $database;

            $prefix = (string) ($normalized['prefix'] ?? '');
            self::assertQualifiedPrefix($prefix, $namespace, $purpose);

            if (in_array($prefix, $seenPrefixes, true)) {
                throw new InvalidArgumentException(
                    'Redis purpose prefixes must be distinct across queue, cache, session and permission; duplicate prefix values are not permitted.'
                );
            }

            $seenPrefixes[] = $prefix;
        }
    }

    private static function assertQualifiedPrefix(string $prefix, string $namespace, string $purpose): void
    {
        if ($prefix === '') {
            throw new InvalidArgumentException(
                "Redis purpose [{$purpose}] requires a non-empty environment- and purpose-qualified prefix."
            );
        }

        if (! str_contains($prefix, $namespace)) {
            throw new InvalidArgumentException(
                "Redis purpose [{$purpose}] prefix must retain the environment namespace [{$namespace}]."
            );
        }

        if (! str_contains($prefix, "-{$purpose}-")) {
            throw new InvalidArgumentException(
                "Redis purpose [{$purpose}] prefix must include the purpose token [-{$purpose}-]."
            );
        }
    }

    private static function assertPurposeRouting(): void
    {
        $expectations = [
            'queue.connections.redis.connection' => 'queue',
            'cache.stores.redis.connection' => 'cache',
            'cache.stores.redis.lock_connection' => 'cache',
            'cache.stores.permission.connection' => 'permission',
            'cache.stores.permission.lock_connection' => 'permission',
            'session.connection' => 'session',
        ];

        foreach ($expectations as $key => $expected) {
            $actual = config($key);

            if ($actual !== $expected) {
                throw new InvalidArgumentException(
                    "Configuration [{$key}] must be [{$expected}]; effective value [".var_export($actual, true).'] is not permitted.'
                );
            }
        }
    }

    private static function assertProductionDriverSelection(): void
    {
        foreach ([
            'cache.default' => 'redis',
            'session.driver' => 'redis',
            'queue.default' => 'redis',
        ] as $key => $expected) {
            if (config($key) !== $expected) {
                throw new InvalidArgumentException(
                    "Configuration [{$key}] must be [{$expected}] in non-testing runtime environments."
                );
            }
        }
    }

    private static function assertDatabaseConnectionRestrictions(): void
    {
        if (config('database.default') !== 'pgsql') {
            throw new InvalidArgumentException('DB_CONNECTION must be pgsql for production runtime environments.');
        }

        $connections = array_keys(config('database.connections', []));

        if (array_diff($connections, ['pgsql', 'sqlite']) !== [] || count(array_intersect($connections, ['pgsql', 'sqlite'])) !== count($connections)) {
            throw new InvalidArgumentException('Only pgsql and sqlite database connections are permitted.');
        }
    }

    private static function assertFailedJobPersistenceContract(): void
    {
        if (config('queue.failed.driver') !== 'database-uuids') {
            throw new InvalidArgumentException(
                'QUEUE_FAILED_DRIVER must be database-uuids (D28).'
            );
        }

        if (config('queue.failed.database') !== 'pgsql') {
            throw new InvalidArgumentException(
                'QUEUE_FAILED_DATABASE must be pgsql in production runtime environments.'
            );
        }

        if (config('queue.failed.table') !== 'failed_jobs') {
            throw new InvalidArgumentException('Failed-job table must remain failed_jobs.');
        }
    }

    private static function assertApprovedDefaultQueueName(): void
    {
        if (config('queue.connections.redis.queue') !== 'default') {
            throw new InvalidArgumentException(
                'REDIS_QUEUE must resolve to the approved default queue [default]; other source queue names cannot become the default.'
            );
        }
    }

    private static function assertSourceQueueMap(): void
    {
        $queues = config('queue.source_queues', []);

        if (! is_array($queues)) {
            throw new InvalidArgumentException('queue.source_queues must be configured.');
        }

        sort($queues);
        $expected = self::SOURCE_QUEUES;
        sort($expected);

        if ($queues !== $expected) {
            throw new InvalidArgumentException(
                'queue.source_queues must list exactly default, webhooks, media, ai and maintenance.'
            );
        }
    }

    private static function assertQueueTimingConfiguration(): void
    {
        QueueTimingPolicy::assertValid(
            (int) config('queue.worker.timeout_seconds'),
            (int) config('queue.connections.redis.retry_after'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function redactedEffectiveSnapshot(): array
    {
        $snapshot = [
            'app.env' => config('app.env'),
            'database.default' => config('database.default'),
            'database.connections' => array_keys(config('database.connections', [])),
            'database.redis.client' => config('database.redis.client'),
            'database.redis.options.cluster' => config('database.redis.options.cluster'),
            'cache.default' => config('cache.default'),
            'session.driver' => config('session.driver'),
            'queue.default' => config('queue.default'),
            'queue.source_queues' => config('queue.source_queues'),
            'queue.failed.driver' => config('queue.failed.driver'),
            'queue.failed.database' => config('queue.failed.database'),
            'queue.worker.timeout_seconds' => config('queue.worker.timeout_seconds'),
            'queue.connections.redis.retry_after' => config('queue.connections.redis.retry_after'),
            'queue.connections.redis.queue' => config('queue.connections.redis.queue'),
        ];

        foreach (self::LOGICAL_DATABASES as $purpose => $database) {
            $normalized = RedisConnectionDefinitions::normalizeForConnector(
                config("database.redis.{$purpose}")
            );
            $snapshot["database.redis.{$purpose}"] = [
                'database' => (string) ($normalized['database'] ?? ''),
                'prefix' => (string) ($normalized['prefix'] ?? ''),
            ];
        }

        $snapshot['routing'] = [
            'queue.connections.redis.connection' => config('queue.connections.redis.connection'),
            'cache.stores.redis.connection' => config('cache.stores.redis.connection'),
            'cache.stores.redis.lock_connection' => config('cache.stores.redis.lock_connection'),
            'cache.stores.permission.connection' => config('cache.stores.permission.connection'),
            'cache.stores.permission.lock_connection' => config('cache.stores.permission.lock_connection'),
            'session.connection' => config('session.connection'),
        ];

        return $snapshot;
    }

    private static function environmentNamespace(): string
    {
        return Str::slug((string) config('app.name', env('APP_NAME', 'laravel')))
            .'-'
            .Str::slug((string) config('app.env'))
            .'-';
    }
}
