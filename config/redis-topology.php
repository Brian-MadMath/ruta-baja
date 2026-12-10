<?php

/**
 * Redis separation and queue topology contract (S0-T04).
 *
 * @see docs/issues/stage-0/S0-T04-redis-separation-and-queue-topology.md
 */

return [

    'target_server_version' => '8.2',

    'logical_databases' => [
        'queue' => 0,
        'cache' => 1,
        'session' => 2,
        'permission' => 3,
    ],

    'source_queues' => [
        'default' => 'General application work not routed to a dedicated queue.',
        'webhooks' => 'Outgoing webhook deliveries (S6-T05).',
        'media' => 'Media processing and related asynchronous work (for example S3-T08).',
        'ai' => 'AI and embedding workloads (for example S5-T05).',
        'maintenance' => 'Housekeeping and low-priority maintenance jobs.',
    ],

    'worker' => [
        'timeout_seconds' => (int) env('QUEUE_WORKER_TIMEOUT', 60),
        'invariant' => 'Worker timeout must remain strictly shorter than the Redis queue connection retry_after. '
            .'Supervised workers (S6-T03) must pass this value to Laravel using `php artisan queue:work redis --timeout=<seconds>` '
            .'(the `queue.worker.timeout_seconds` configuration key does not change queue:work automatically). '
            .'Shorter timeouts reduce duplicate concurrent execution risk but do not guarantee exactly-once delivery; '
            .'every job must remain idempotent.',
    ],

    'retry_after_seconds' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),

];
