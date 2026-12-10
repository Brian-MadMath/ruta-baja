<?php

/*
| Production-style Redis and queue topology, asserted from configuration only (S0-T06 FR-09, AC-08 automated part).
| Uses the S0-T04 configuration probe in a scrubbed subprocess; nothing connects to Redis. Live separation is a
| manual (Redis) check: docs/development/redis-operator-verification.md §2–§3.
*/

use Symfony\Component\Process\Process;

/**
 * @return array<string, mixed>
 */
function productionStyleSnapshot(string $fixture): array
{
    $scrubbed = array_map(fn (): bool => false, getenv());

    $process = new Process(
        [PHP_BINARY, base_path('tests/bin/redis-configuration-probe.php'), base_path('tests/fixtures/redis-config/'.$fixture)],
        base_path(),
        [...$scrubbed, ...array_filter(['PATH' => getenv('PATH') ?: false, 'HOME' => getenv('HOME') ?: false, 'TMPDIR' => getenv('TMPDIR') ?: false])],
        null,
        30,
    );
    $process->run();

    expect($process->isSuccessful())->toBeTrue($process->getErrorOutput());

    return json_decode($process->getOutput(), true, 512, JSON_THROW_ON_ERROR);
}

it('gives cache, queue, session and permission cache four separate databases and prefixes', function (string $fixture): void {
    $snapshot = productionStyleSnapshot($fixture);

    $pairs = [];

    foreach (['queue' => '0', 'cache' => '1', 'session' => '2', 'permission' => '3'] as $purpose => $database) {
        $connection = $snapshot["database.redis.{$purpose}"];

        expect($connection['database'])->toBe($database, $purpose);

        $pairs[] = $connection['database'].'|'.$connection['prefix'];
    }

    expect(array_unique($pairs))->toHaveCount(4)
        ->and(array_unique(array_map(fn (string $pair): string => explode('|', $pair)[1], $pairs)))->toHaveCount(4)
        ->and($snapshot['routing'])->toMatchArray([
            'queue.connections.redis.connection' => 'queue',
            'cache.stores.redis.connection' => 'cache',
            'cache.stores.permission.connection' => 'permission',
            'session.connection' => 'session',
        ]);
})->with(['valid-local.env', 'valid-staging.env']);

it('configures the five source queues on the queue connection', function (): void {
    $snapshot = productionStyleSnapshot('valid-local.env');

    expect($snapshot['queue.source_queues'])->toBe(['default', 'webhooks', 'media', 'ai', 'maintenance'])
        ->and($snapshot['queue.default'])->toBe('redis')
        ->and($snapshot['queue.connections.redis.queue'])->toBe('default')
        ->and($snapshot['routing']['queue.connections.redis.connection'])->toBe('queue');
});

it('keeps the worker timeout strictly shorter than retry_after', function (): void {
    $snapshot = productionStyleSnapshot('valid-local.env');

    expect($snapshot['queue.worker.timeout_seconds'])->toBeLessThan($snapshot['queue.connections.redis.retry_after'])
        ->and($snapshot['queue.worker.timeout_seconds'])->toBe(60)
        ->and($snapshot['queue.connections.redis.retry_after'])->toBe(90);
});
