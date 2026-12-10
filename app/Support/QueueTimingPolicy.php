<?php

namespace App\Support;

use InvalidArgumentException;

final class QueueTimingPolicy
{
    public static function assertValid(int $workerTimeoutSeconds, int $retryAfterSeconds): void
    {
        if ($workerTimeoutSeconds <= 0) {
            throw new InvalidArgumentException(
                'QUEUE_WORKER_TIMEOUT must be a positive number of seconds.'
            );
        }

        if ($retryAfterSeconds <= 0) {
            throw new InvalidArgumentException(
                'REDIS_QUEUE_RETRY_AFTER must be a positive number of seconds.'
            );
        }

        if ($workerTimeoutSeconds >= $retryAfterSeconds) {
            throw new InvalidArgumentException(
                'QUEUE_WORKER_TIMEOUT must be strictly shorter than REDIS_QUEUE_RETRY_AFTER.'
            );
        }
    }
}
