<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\TestCase;

class SkeletonMigrationSchemaTest extends TestCase
{
    use InteractsWithSafeTestingConfiguration;

    public function test_initial_migrations_create_only_authorized_tables(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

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
