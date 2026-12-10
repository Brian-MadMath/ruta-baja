<?php

/*
| Negative isolation runs (S0-T06 FR-05, FR-07; AC-05).
|
| Each case starts a nested Pest run in a scrubbed subprocess with a forced unsafe target and proves the
| suite bootstrap refuses before any test, migration or database operation. Server targets use the
| non-routable documentation address 192.0.2.10 (RFC 5737) and nothing ever connects to it: the preflight
| reads configuration only. The nested run targets tests/Unit/ExampleTest.php, which would pass if the
| preflight wrongly accepted the configuration.
*/

use Symfony\Component\Process\Process;

const S0T06_UNREACHABLE_HOST = '192.0.2.10';

/**
 * @param  array<string, string>  $environment
 * @param  array<string, string>  $forcedEntries
 * @return array{exitCode: int|null, output: string}
 */
function runNestedSuite(array $environment = [], array $forcedEntries = [], array $extraArguments = []): array
{
    $scratch = sys_get_temp_dir().'/s0t06-nested-'.bin2hex(random_bytes(6));
    mkdir($scratch, 0700, true);

    try {
        $arguments = [PHP_BINARY, base_path('vendor/bin/pest'), '--colors=never', '--do-not-cache-result'];

        if ($forcedEntries !== []) {
            $arguments[] = '--configuration='.writeForcedConfiguration($scratch, $forcedEntries);
        }

        $arguments = [...$arguments, ...$extraArguments, base_path('tests/Unit/ExampleTest.php')];

        // Symfony Process merges the parent environment; remove every inherited variable (false unsets it)
        // so the nested run sees only PATH, HOME, TMPDIR and the case under test.
        $scrubbed = array_map(fn (): bool => false, getenv());

        $inherited = array_filter([
            'PATH' => getenv('PATH') ?: false,
            'HOME' => getenv('HOME') ?: false,
            'TMPDIR' => getenv('TMPDIR') ?: false,
        ]);

        $process = new Process($arguments, base_path(), [...$scrubbed, ...$inherited, ...$environment], null, 60);
        $process->run();

        return ['exitCode' => $process->getExitCode(), 'output' => $process->getOutput()."\n".$process->getErrorOutput()];
    } finally {
        foreach (glob($scratch.'/*') ?: [] as $file) {
            unlink($file);
        }

        rmdir($scratch);
    }
}

/**
 * Writes a temporary PHPUnit configuration equal to phpunit.xml's environment plus forced overrides.
 *
 * @param  array<string, string>  $forcedEntries
 */
function writeForcedConfiguration(string $directory, array $forcedEntries): string
{
    $document = new DOMDocument;
    $document->load(base_path('phpunit.xml'));

    $root = $document->documentElement;
    $root->setAttribute('bootstrap', base_path('tests/bootstrap.php'));
    $root->removeAttribute('xsi:noNamespaceSchemaLocation');

    $php = $document->getElementsByTagName('php')->item(0);

    foreach ($forcedEntries as $name => $value) {
        foreach (iterator_to_array($php->getElementsByTagName('env')) as $env) {
            if ($env->getAttribute('name') === $name) {
                $php->removeChild($env);
            }
        }

        $env = $document->createElement('env');
        $env->setAttribute('name', $name);
        $env->setAttribute('value', $value);
        $env->setAttribute('force', 'true');
        $php->appendChild($env);
    }

    $path = $directory.'/phpunit.forced.xml';
    $document->save($path);

    return $path;
}

function expectRefusedBeforeAnyTest(array $result, string $reason): void
{
    expect($result['exitCode'])->toBe(1)
        ->and($result['output'])->toContain('[S0-T06 test preflight]')
        ->and($result['output'])->toContain($reason)
        ->and($result['output'])->toContain('No test, migration or database operation was run.')
        ->and($result['output'])->not->toContain('Tests:')
        ->and($result['output'])->not->toContain(S0T06_UNREACHABLE_HOST);
}

it('accepts the default safe configuration in a nested run (control)', function (): void {
    $result = runNestedSuite();

    expect($result['exitCode'])->toBe(0)
        ->and($result['output'])->toContain('1 passed');
});

it('refuses a forced server database before any test runs', function (array $forced, string $reason): void {
    expectRefusedBeforeAnyTest(runNestedSuite(forcedEntries: $forced), $reason);
})->with([
    'pgsql' => [['DB_CONNECTION' => 'pgsql', 'DB_HOST' => S0T06_UNREACHABLE_HOST, 'DB_DATABASE' => 's0t06_never'], 'database.default must resolve to the SQLite in-memory connection'],
    'mysql' => [['DB_CONNECTION' => 'mysql', 'DB_HOST' => S0T06_UNREACHABLE_HOST], 'database.default must resolve to the SQLite in-memory connection'],
    'sqlite file' => [['DB_DATABASE' => '/tmp/s0t06-never-created.sqlite'], 'database.default must resolve to SQLite with database ":memory:"'],
    'sqlite url' => [['DB_URL' => 'sqlite:///tmp/s0t06-never-created.sqlite'], 'database.default must resolve to SQLite with database ":memory:"'],
    'failed-job store' => [['QUEUE_FAILED_DATABASE' => 'pgsql'], 'queue.failed.database must resolve to SQLite'],
]);

it('refuses a forced Redis store or another non in-process driver before any test runs', function (array $forced, string $reason): void {
    expectRefusedBeforeAnyTest(runNestedSuite(forcedEntries: $forced), $reason);
})->with([
    'redis cache' => [['CACHE_STORE' => 'redis', 'REDIS_HOST' => S0T06_UNREACHABLE_HOST], 'cache.default must resolve to the in-process "array" store'],
    'redis session' => [['SESSION_DRIVER' => 'redis', 'REDIS_HOST' => S0T06_UNREACHABLE_HOST], 'session.driver must resolve to "array"'],
    'redis queue' => [['QUEUE_CONNECTION' => 'redis', 'REDIS_HOST' => S0T06_UNREACHABLE_HOST], 'queue.default must resolve to the in-process "sync" connection'],
    'database queue' => [['QUEUE_CONNECTION' => 'database'], 'queue.default must resolve to the in-process "sync" connection'],
    'smtp mail' => [['MAIL_MAILER' => 'smtp', 'MAIL_HOST' => S0T06_UNREACHABLE_HOST], 'mail.default must resolve to the in-process "array" mailer'],
    'log broadcaster' => [['BROADCAST_CONNECTION' => 'log'], 'broadcasting.default must resolve to the null broadcaster'],
]);

it('refuses an unsafe target inherited from the process environment', function (): void {
    expectRefusedBeforeAnyTest(
        runNestedSuite(['DB_CONNECTION' => 'pgsql', 'DB_HOST' => S0T06_UNREACHABLE_HOST]),
        'database.default must resolve to the SQLite in-memory connection',
    );
});

it('refuses to run with cached configuration present', function (): void {
    $cache = sys_get_temp_dir().'/s0t06-config-cache-'.bin2hex(random_bytes(6)).'.php';
    file_put_contents($cache, '<?php return [];');

    try {
        expectRefusedBeforeAnyTest(runNestedSuite(['APP_CONFIG_CACHE' => $cache]), 'Cached application configuration is present');
    } finally {
        unlink($cache);
    }
});

it('refuses operator PostgreSQL mode without an exclusive pgsql group selection', function (): void {
    expectRefusedBeforeAnyTest(
        runNestedSuite(['RUTABAJA_OPERATOR_PGSQL_VERIFICATION' => '1']),
        'Operator PostgreSQL verification runs only the "pgsql" group',
    );
});

it('refuses operator PostgreSQL mode when the target is not positively identified', function (?string $target): void {
    $environment = [
        'RUTABAJA_OPERATOR_PGSQL_VERIFICATION' => '1',
        'DB_CONNECTION' => 'pgsql',
        'DB_HOST' => S0T06_UNREACHABLE_HOST,
        'DB_DATABASE' => 's0t06_disposable',
    ];

    if ($target !== null) {
        $environment['RUTABAJA_OPERATOR_PGSQL_TARGET'] = $target;
    }

    expectRefusedBeforeAnyTest(
        runNestedSuite($environment, extraArguments: ['--group=pgsql']),
        'Operator PostgreSQL mode requires RUTABAJA_OPERATOR_PGSQL_TARGET',
    );
})->with([
    'missing target' => [null],
    'other database' => [S0T06_UNREACHABLE_HOST.'/s0t06_other'],
    'database only' => ['s0t06_disposable'],
]);

it('keeps the in-process drivers mandatory in operator PostgreSQL mode', function (): void {
    expectRefusedBeforeAnyTest(
        runNestedSuite([
            'RUTABAJA_OPERATOR_PGSQL_VERIFICATION' => '1',
            'RUTABAJA_OPERATOR_PGSQL_TARGET' => S0T06_UNREACHABLE_HOST.'/s0t06_disposable',
            'DB_CONNECTION' => 'pgsql',
            'DB_HOST' => S0T06_UNREACHABLE_HOST,
            'DB_DATABASE' => 's0t06_disposable',
            'CACHE_STORE' => 'redis',
        ], extraArguments: ['--group=pgsql']),
        'cache.default must resolve to the in-process "array" store',
    );
});
