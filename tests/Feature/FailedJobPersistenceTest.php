<?php

namespace Tests\Feature;

use App\Jobs\Verification\SyntheticVerificationFailureJob;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\Concerns\AssertsFailedJobStoreConfiguration;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\TestCase;

class FailedJobPersistenceTest extends TestCase
{
    use AssertsFailedJobStoreConfiguration;
    use InteractsWithSafeTestingConfiguration;

    protected function setUp(): void
    {
        parent::setUp();

        SyntheticVerificationFailureJob::$failedHookInvoked = false;
    }

    public function test_failed_job_sync_contract_records_one_database_uuid_row(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();
        $this->assertFailedJobStoreUsesSafeTestingDatabase();

        $job = new SyntheticVerificationFailureJob;
        $this->assertSame(1, $job->tries);
        $this->assertSame(1, $job->backoff);

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

        try {
            dispatch($job);
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Synthetic verification failure (S0-T04).', $exception->getMessage());
        }

        $this->assertTrue(SyntheticVerificationFailureJob::$failedHookInvoked);

        $this->assertSame(1, DB::table('failed_jobs')->count());

        $record = DB::table('failed_jobs')->first();
        $this->assertNotEmpty($record->uuid);
        $this->assertSame('sync', $record->connection);
        $this->assertSame('sync', $record->queue);
        $this->assertStringContainsString('SyntheticVerificationFailureJob', $record->payload);
        $this->assertStringNotContainsString('password', strtolower($record->payload));
        $this->assertStringContainsString('Synthetic verification failure (S0-T04).', $record->exception);
        $this->assertNotEmpty($record->failed_at);
    }
}
