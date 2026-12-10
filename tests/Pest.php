<?php

/*
|--------------------------------------------------------------------------
| Pest configuration (S0-T06)
|--------------------------------------------------------------------------
|
| Class-based PHPUnit tests keep their explicit base classes. Pest closure
| tests in tests/Feature use Tests\TestCase (fixture bootstrap + preflight).
| Tests in tests/PostgreSql belong to the "pgsql" group and are skipped
| unless the effective database driver is pgsql: on SQLite they are reported
| as skipped and remain manual (PostgreSQL) checks for the operator.
|
*/

use Illuminate\Support\Facades\Config;
use Tests\Support\TestEnvironmentPreflight;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');

pest()->extend(TestCase::class)
    ->group(TestEnvironmentPreflight::PGSQL_GROUP)
    ->beforeEach(function (): void {
        skipUnlessPostgreSql();
    })
    ->in('PostgreSql');

/**
 * Skips the current test unless the default connection's driver is pgsql. Reads configuration only;
 * no connection is resolved or opened.
 */
function skipUnlessPostgreSql(): void
{
    $driver = Config::get('database.connections.'.Config::get('database.default').'.driver');

    if ($driver !== 'pgsql') {
        test()->markTestSkipped('PostgreSQL-specific test skipped on driver ['.$driver.']; manual (PostgreSQL) check — see docs/development/testing-and-quality-gates.md §5.5.');
    }
}
