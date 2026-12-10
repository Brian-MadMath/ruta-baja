<?php

namespace App\Database;

use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use RuntimeException;

final class PostgresExtensionEnabler
{
    /**
     * @param  list<string>  $extensions
     */
    public function enableRequiredExtensions(Connection $connection, array $extensions, int $targetMajorVersion): void
    {
        if ($connection->getDriverName() !== 'pgsql') {
            return;
        }

        $versionRow = $connection->selectOne('SHOW server_version_num');
        $serverVersionNum = (int) ($versionRow->server_version_num ?? 0);

        PostgresVersionPolicy::assertTargetMajorVersion($serverVersionNum, $targetMajorVersion);

        foreach ($extensions as $extension) {
            $this->enableExtension($connection, $extension);
        }
    }

    public function enableExtension(Connection $connection, string $extension): void
    {
        if ($connection->getDriverName() !== 'pgsql') {
            return;
        }

        if (! preg_match('/^[a-z][a-z0-9_]*$/', $extension)) {
            throw new RuntimeException(sprintf('Unsupported PostgreSQL extension identifier [%s].', $extension));
        }

        try {
            $connection->statement(sprintf('CREATE EXTENSION IF NOT EXISTS %s', $extension));
        } catch (QueryException $exception) {
            throw new RuntimeException(
                sprintf('Failed to enable PostgreSQL extension [%s]: %s', $extension, $exception->getMessage()),
                previous: $exception,
            );
        }
    }
}
