<?php

namespace App\Jobs\Verification;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;

/**
 * Deliberately failing job for non-production verification only.
 */
class SyntheticVerificationFailureJob implements ShouldQueue
{
    use Queueable;

    public static bool $failedHookInvoked = false;

    public int $tries = 1;

    public int $backoff = 1;

    public function handle(): void
    {
        throw new RuntimeException('Synthetic verification failure (S0-T04).');
    }

    public function failed(?\Throwable $exception): void
    {
        self::$failedHookInvoked = true;
    }
}
