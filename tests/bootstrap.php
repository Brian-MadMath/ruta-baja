<?php

/*
|--------------------------------------------------------------------------
| Automated test bootstrap (S0-T06)
|--------------------------------------------------------------------------
|
| Runs once per test process, before any test, migration or database
| operation. It fails closed — the whole run stops with exit status 1 —
| unless PHP 8.3, pdo_sqlite, no cached configuration and an effective
| configuration of SQLite :memory: plus Laravel's in-process drivers are
| proven. The guards are installed before the probe application bootstraps;
| Tests\TestCase installs them the same way for every test application.
|
*/

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use Tests\Support\TestEnvironmentPreflight;

require __DIR__.'/../vendor/autoload.php';

$basePath = dirname(__DIR__);

try {
    TestEnvironmentPreflight::assertProcessPreconditions($basePath, array_values(array_map('strval', $_SERVER['argv'] ?? [])));

    $previousErrorHandler = get_error_handler();
    $previousExceptionHandler = get_exception_handler();

    /** @var Application $app */
    $app = require $basePath.'/bootstrap/app.php';

    // Same non-secret fixture bootstrap as Tests\TestCase::createApplication().
    $app->useEnvironmentPath($_ENV['S0T02_TEST_ENV_DIRECTORY'] ?? __DIR__.'/fixtures');
    $app->loadEnvironmentFrom('testing.env');
    TestEnvironmentPreflight::protect($app);
    $app->make(Kernel::class)->bootstrap();

    TestEnvironmentPreflight::assertEffectiveConfiguration($app);

    // Leave no global state behind: restore the handlers that existed before this probe application booted.
    while (get_error_handler() !== $previousErrorHandler && get_error_handler() !== null) {
        restore_error_handler();
    }

    while (get_exception_handler() !== $previousExceptionHandler && get_exception_handler() !== null) {
        restore_exception_handler();
    }

    $app->flush();
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication(null);
    unset($app);
} catch (Throwable $exception) {
    fwrite(STDERR, PHP_EOL.$exception->getMessage().PHP_EOL.'No test, migration or database operation was run.'.PHP_EOL);

    exit(1);
}
