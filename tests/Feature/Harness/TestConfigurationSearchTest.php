<?php

/*
| Configuration search (S0-T06 FR-04, AC-04): the committed test configuration names no server and
| selects SQLite :memory: with the in-process drivers; SQLite appears in no production, staging or
| development configuration template.
*/

/**
 * @return array<string, string>
 */
function parseEnvironmentFile(string $path): array
{
    $values = [];

    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $values[trim($key)] = trim($value, " \"'");
    }

    return $values;
}

/**
 * @return array<string, array{value: string, force: bool}>
 */
function phpunitEnvironmentEntries(): array
{
    $document = new DOMDocument;
    $document->load(base_path('phpunit.xml'));

    $entries = [];

    foreach ($document->getElementsByTagName('env') as $env) {
        $entries[$env->getAttribute('name')] = [
            'value' => $env->getAttribute('value'),
            'force' => $env->getAttribute('force') === 'true',
        ];
    }

    return $entries;
}

const S0T06_REQUIRED_TEST_VALUES = [
    'APP_ENV' => 'testing',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'MAIL_MAILER' => 'array',
    'BROADCAST_CONNECTION' => 'null',
];

const S0T06_SERVER_KEYS = ['DB_HOST', 'DB_PORT', 'DB_USERNAME', 'DB_PASSWORD', 'DB_SOCKET', 'REDIS_URL', 'REDIS_HOST', 'REDIS_PORT', 'REDIS_PASSWORD', 'MAIL_HOST'];

it('selects SQLite :memory: and the in-process drivers in phpunit.xml without forcing any entry', function (): void {
    $entries = phpunitEnvironmentEntries();

    foreach (S0T06_REQUIRED_TEST_VALUES as $key => $value) {
        expect($entries)->toHaveKey($key)
            ->and($entries[$key]['value'])->toBe($value, "phpunit.xml {$key}");
    }

    expect($entries['QUEUE_FAILED_DATABASE']['value'] ?? null)->toBe('sqlite')
        ->and(array_filter($entries, fn (array $entry): bool => $entry['force']))->toBe([])
        ->and(array_intersect(array_keys($entries), S0T06_SERVER_KEYS))->toBe([])
        ->and($entries)->not->toHaveKey('RUTABAJA_OPERATOR_PGSQL_VERIFICATION')
        ->and($entries)->not->toHaveKey('RUTABAJA_OPERATOR_PGSQL_TARGET');
});

it('selects SQLite :memory: and the in-process drivers in the testing fixture without naming a server', function (): void {
    $fixture = parseEnvironmentFile(base_path('tests/fixtures/testing.env'));

    foreach (S0T06_REQUIRED_TEST_VALUES as $key => $value) {
        expect($fixture[$key] ?? null)->toBe($value, "tests/fixtures/testing.env {$key}");
    }

    expect(array_intersect(array_keys($fixture), S0T06_SERVER_KEYS))->toBe([])
        ->and($fixture)->not->toHaveKey('RUTABAJA_OPERATOR_PGSQL_VERIFICATION');
});

it('keeps SQLite out of every production, staging and development configuration', function (): void {
    expect(parseEnvironmentFile(base_path('.env.example'))['DB_CONNECTION'] ?? null)->toBe('pgsql');

    $productionStyleFixtures = [base_path('tests/fixtures/production-redis.env'), ...glob(base_path('tests/fixtures/redis-config/*.env'))];

    expect($productionStyleFixtures)->not->toBeEmpty();

    foreach ($productionStyleFixtures as $fixture) {
        $values = parseEnvironmentFile($fixture);

        expect($values['APP_ENV'] ?? null)->not->toBe('testing', $fixture)
            ->and($values['DB_CONNECTION'] ?? null)->toBe('pgsql', $fixture)
            ->and(strtolower(implode(' ', $values)))->not->toContain('sqlite');
    }

    $databaseConfig = file_get_contents(base_path('config/database.php'));
    $queueConfig = file_get_contents(base_path('config/queue.php'));

    expect($databaseConfig)->toContain("'default' => env('DB_CONNECTION', 'pgsql')")
        ->and($queueConfig)->toContain("env('QUEUE_FAILED_DATABASE', env('DB_CONNECTION', 'pgsql'))");
});

it('commits no real environment file and ignores them', function (): void {
    exec('git -C '.escapeshellarg(base_path()).' ls-files', $tracked, $status);

    expect($status)->toBe(0);

    $environmentFiles = array_values(array_filter($tracked, fn (string $path): bool => (bool) preg_match('#(^|/)\.env(\..+)?$#', $path)));

    expect($environmentFiles)->toBe(['.env.example']);

    foreach (['.env', '.env.testing'] as $file) {
        exec('git -C '.escapeshellarg(base_path()).' check-ignore -q '.escapeshellarg($file), $ignored, $ignoreStatus);
        expect($ignoreStatus)->toBe(0, "{$file} must be ignored by Git");
    }
});
