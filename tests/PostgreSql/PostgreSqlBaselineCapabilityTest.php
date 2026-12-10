<?php

/*
| PostgreSQL-only baseline checks (S0-T06 FR-06, FR-08; VER-03, VER-13).
| Skipped on SQLite; run only by the operator against an approved disposable
| PostgreSQL verification database after the S0-T03 migrations have run there.
| Never faked on SQLite.
*/

use App\Database\PostgresVersionPolicy;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

it('runs on the approved PostgreSQL major version', function (): void {
    $serverVersionNum = (int) DB::scalar('SHOW server_version_num');

    PostgresVersionPolicy::assertTargetMajorVersion($serverVersionNum, (int) config('postgresql.target_major_version'));

    expect(PostgresVersionPolicy::majorVersionFromServerVersionNum($serverVersionNum))->toBe(18);
});

it('has the PostGIS, vector and unaccent extensions installed', function (): void {
    $installed = collect(DB::select('SELECT extname FROM pg_extension'))->pluck('extname')->all();

    expect($installed)->toContain(...config('postgresql.extensions'));
});

it('evaluates PostGIS, vector and unaccent functions', function (): void {
    expect(DB::scalar("SELECT unaccent('Califórnia Sur')"))->toBe('California Sur')
        ->and((float) DB::scalar("SELECT '[1,2,3]'::vector <-> '[1,2,3]'::vector"))->toBe(0.0)
        ->and((bool) DB::scalar("SELECT ST_DWithin('SRID=4326;POINT(-110.31 24.14)'::geography, 'SRID=4326;POINT(-110.31 24.14)'::geography, 1)"))->toBeTrue();
});

it('rejects a second row with the same null-bearing bucket under NULLS NOT DISTINCT', function (): void {
    DB::beginTransaction();

    try {
        DB::statement('CREATE TEMPORARY TABLE s0t06_nulls_not_distinct_probe (region text NULL, category text NULL, '
            .'CONSTRAINT s0t06_nulls_not_distinct_probe_bucket UNIQUE NULLS NOT DISTINCT (region, category)) ON COMMIT DROP');

        DB::table('s0t06_nulls_not_distinct_probe')->insert(['region' => 'bcs', 'category' => null]);

        $sqlState = null;

        try {
            DB::table('s0t06_nulls_not_distinct_probe')->insert(['region' => 'bcs', 'category' => null]);
        } catch (QueryException $exception) {
            $sqlState = $exception->getCode();
        }

        expect($sqlState)->toBe('23505');
    } finally {
        DB::rollBack();
    }
});
