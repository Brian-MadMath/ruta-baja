#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Support\RedisRuntimeConfigurationPolicy;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

$fixturePath = $argv[1] ?? null;

if (! is_string($fixturePath) || ! is_file($fixturePath)) {
    fwrite(STDERR, "Usage: redis-configuration-probe.php <env-file>\n");
    exit(2);
}

$fixturePath = realpath($fixturePath);

if ($fixturePath === false) {
    fwrite(STDERR, "Fixture path could not be resolved.\n");
    exit(2);
}

static $preservedServerKeys = ['argv', 'argc', 'PATH', 'HOME', 'TMPDIR', 'PHP_SELF', 'SCRIPT_NAME', 'SCRIPT_FILENAME'];

foreach (array_keys($_ENV) as $key) {
    putenv($key);
}

foreach (array_keys($_SERVER) as $key) {
    if (! in_array($key, $preservedServerKeys, true)) {
        unset($_SERVER[$key]);
    }
}

$_ENV = [];

foreach ($_SERVER as $key => $value) {
    if (in_array($key, $preservedServerKeys, true) && is_string($value)) {
        putenv("{$key}={$value}");
    }
}

require __DIR__.'/../../vendor/autoload.php';

/** @var Application $app */
$app = require __DIR__.'/../../bootstrap/app.php';

$app->useEnvironmentPath(dirname($fixturePath));
$app->loadEnvironmentFrom(basename($fixturePath));

try {
    $app->make(Kernel::class)->bootstrap();
    RedisRuntimeConfigurationPolicy::validate();
} catch (Throwable $exception) {
    fwrite(STDERR, $exception->getMessage().PHP_EOL);
    exit(1);
}

fwrite(STDOUT, json_encode(
    RedisRuntimeConfigurationPolicy::redactedEffectiveSnapshot(),
    JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR
));

exit(0);
