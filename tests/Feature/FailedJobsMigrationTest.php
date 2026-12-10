<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\TestCase;

class FailedJobsMigrationTest extends TestCase
{
    use InteractsWithSafeTestingConfiguration;

    public function test_failed_jobs_schema_and_rollback_safeguard(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

        $this->assertTrue(Schema::hasTable('failed_jobs'));
        $this->assertFailedJobsColumnSet();

        DB::table('failed_jobs')->insert([
            'uuid' => '00000000-0000-4000-8000-000000000001',
            'connection' => 'sync',
            'queue' => 'default',
            'payload' => '{"synthetic":"non-sensitive"}',
            'exception' => 'Synthetic rollback safeguard fixture',
            'failed_at' => now(),
        ]);

        $migration = require database_path('migrations/0001_01_01_000001_create_failed_jobs_table.php');

        try {
            $migration->down();
            $this->fail('Expected populated-table rollback safeguard to abort.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Refusing to drop failed_jobs', $exception->getMessage());
        }

        $this->assertTrue(Schema::hasTable('failed_jobs'));
    }

    public function test_failed_jobs_migration_can_roll_back_on_empty_database(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->assertTrue(Schema::hasTable('failed_jobs'));

        $migration = require database_path('migrations/0001_01_01_000001_create_failed_jobs_table.php');
        $migration->down();

        $this->assertFalse(Schema::hasTable('failed_jobs'));
    }

    protected function assertFailedJobsColumnSet(): void
    {
        /** @var Builder $schema */
        $schema = Schema::getConnection()->getSchemaBuilder();

        $this->assertTrue($schema->hasColumns('failed_jobs', [
            'id',
            'uuid',
            'connection',
            'queue',
            'payload',
            'exception',
            'failed_at',
        ]));

        $indexes = collect(DB::select("PRAGMA index_list('failed_jobs')"))->pluck('name');
        $this->assertTrue($indexes->contains(fn ($name) => str_contains((string) $name, 'failed_jobs_uuid_unique')));
    }
}
