<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\ConfigurationUrlParser;
use Illuminate\Support\Str;

final class RedisConnectionDefinitions
{
    /**
     * @return array<string, mixed>
     */
    public static function configure(): array
    {
        $environmentPrefix = Str::slug((string) env('APP_NAME', 'laravel'))
            .'-'
            .Str::slug((string) env('APP_ENV', 'production'))
            .'-';

        $queue = self::purposeConnection('queue', 'REDIS_QUEUE_DB', '0', 'REDIS_QUEUE_PREFIX', $environmentPrefix);

        return [
            'client' => env('REDIS_CLIENT', 'phpredis'),

            'options' => [
                'cluster' => filter_var(env('REDIS_CLUSTER', false), FILTER_VALIDATE_BOOLEAN),
                'prefix' => self::resolveOptionalEnv('REDIS_PREFIX', ''),
                'persistent' => env('REDIS_PERSISTENT', false),
            ],

            'queue' => $queue,
            'default' => $queue,
            'cache' => self::purposeConnection('cache', 'REDIS_CACHE_DB', '1', 'REDIS_CACHE_PREFIX', $environmentPrefix),
            'session' => self::purposeConnection('session', 'REDIS_SESSION_DB', '2', 'REDIS_SESSION_PREFIX', $environmentPrefix),
            'permission' => self::purposeConnection('permission', 'REDIS_PERMISSION_DB', '3', 'REDIS_PERMISSION_PREFIX', $environmentPrefix),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function purposeConnection(
        string $purpose,
        string $databaseEnv,
        string $databaseDefault,
        string $prefixEnv,
        string $environmentPrefix
    ): array {
        $defaultPrefix = $environmentPrefix.$purpose.'-';

        return array_merge(self::sharedEndpointConfiguration(), [
            'database' => (string) env($databaseEnv, $databaseDefault),
            'prefix' => self::resolveOptionalEnv($prefixEnv, $defaultPrefix),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ]);
    }

    /**
     * Endpoint settings shared across purposes. Purpose logical database numbers are never taken from REDIS_URL.
     *
     * @return array<string, mixed>
     */
    public static function sharedEndpointConfiguration(): array
    {
        $endpoint = [
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
        ];

        $url = env('REDIS_URL');

        if (! is_string($url) || $url === '') {
            return $endpoint;
        }

        $parsed = (new ConfigurationUrlParser)->parseConfiguration(['url' => $url]);

        unset($parsed['database'], $parsed['driver']);

        return array_merge(
            $endpoint,
            Arr::only($parsed, ['host', 'port', 'username', 'password', 'scheme'])
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function normalizeForConnector(array $connection): array
    {
        $parsed = (new ConfigurationUrlParser)->parseConfiguration($connection);

        unset($parsed['driver']);

        if (isset($connection['database'])) {
            $parsed['database'] = $connection['database'];
        }

        if (isset($connection['prefix'])) {
            $parsed['prefix'] = $connection['prefix'];
        }

        return $parsed;
    }

    private static function resolveOptionalEnv(string $key, string $default): string
    {
        if (! array_key_exists($key, $_ENV) && ! array_key_exists($key, $_SERVER)) {
            $value = env($key);
        } else {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? env($key);
        }

        if ($value === null || $value === '') {
            return $default;
        }

        return (string) $value;
    }
}
