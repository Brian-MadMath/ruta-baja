<?php

namespace App\Database;

use RuntimeException;

final class PostgresVersionPolicy
{
    public static function majorVersionFromServerVersionNum(int $serverVersionNum): int
    {
        return intdiv($serverVersionNum, 10000);
    }

    public static function assertTargetMajorVersion(int $serverVersionNum, int $targetMajorVersion): void
    {
        $major = self::majorVersionFromServerVersionNum($serverVersionNum);

        if ($major !== $targetMajorVersion) {
            throw new RuntimeException(sprintf(
                'PostgreSQL major version %d is not the approved application baseline (expected major version %d).',
                $major,
                $targetMajorVersion,
            ));
        }
    }
}
