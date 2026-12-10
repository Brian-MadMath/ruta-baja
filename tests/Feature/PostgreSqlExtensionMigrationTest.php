<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\TestCase;

class PostgreSqlExtensionMigrationTest extends TestCase
{
    use InteractsWithSafeTestingConfiguration;

    public function test_extension_migration_is_sqlite_safe_and_idempotent(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

        $tables = collect(DB::select(
            "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
        ))->pluck('name')->all();

        $this->assertSame(
            ['failed_jobs', 'migrations', 'password_reset_tokens', 'users'],
            $tables
        );
    }
}
