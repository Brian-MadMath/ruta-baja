<?php

namespace Tests\Feature;

use Illuminate\Contracts\Queue\Job as JobContract;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Failed\FailedJobProviderInterface;
use Mockery;
use RuntimeException;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\TestCase;

class FailedJobPersistenceRegressionTest extends TestCase
{
    use InteractsWithSafeTestingConfiguration;

    public function test_global_failing_listener_does_not_persist_worker_managed_connections(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

        $failer = Mockery::mock(FailedJobProviderInterface::class);
        $failer->shouldNotReceive('log');
        $this->app->instance('queue.failer', $failer);

        $job = Mockery::mock(JobContract::class);
        $job->shouldReceive('getQueue')->andReturn('default');
        $job->shouldReceive('getRawBody')->andReturn('{"synthetic":true}');

        event(new JobFailed('redis', $job, new RuntimeException('Synthetic worker-managed failure.')));
    }
}
