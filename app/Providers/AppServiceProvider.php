<?php

namespace App\Providers;

use App\Support\RedisRuntimeConfigurationPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict();

        $this->enforceSkeletonConfigurationRestrictions();
        $this->assertApprovedRuntimeConfiguration();
        $this->registerSyncFailedJobPersistence();
    }

    protected function assertApprovedRuntimeConfiguration(): void
    {
        if ($this->app->environment('testing')) {
            return;
        }

        RedisRuntimeConfigurationPolicy::validate();
    }

    /**
     * Laravel's queue worker already persists JobFailed events via WorkCommand::logFailedJob().
     * Only the sync driver needs application-level persistence on the same contract.
     */
    protected function registerSyncFailedJobPersistence(): void
    {
        Queue::failing(function (JobFailed $event) {
            if ($event->connectionName !== 'sync') {
                return;
            }

            $this->app['queue.failer']->log(
                $event->connectionName,
                $event->job->getQueue(),
                $event->job->getRawBody(),
                $event->exception,
            );
        });
    }

    /**
     * Laravel merges framework defaults (see LoadConfiguration::mergeableOptions()).
     * FR-06 and D21 require Redis-backed cache/queue/session driver selection and only
     * pgsql + sqlite database connections at the effective configuration level.
     */
    protected function enforceSkeletonConfigurationRestrictions(): void
    {
        $cacheStores = config('cache.stores', []);
        unset($cacheStores['database'], $cacheStores['failover']);
        config(['cache.stores' => $cacheStores]);

        $queueConnections = config('queue.connections', []);
        unset($queueConnections['database'], $queueConnections['failover']);
        config(['queue.connections' => $queueConnections]);

        $connections = config('database.connections', []);
        $allowedDatabaseConnections = ['pgsql', 'sqlite'];
        config([
            'database.connections' => array_intersect_key(
                $connections,
                array_flip($allowedDatabaseConnections)
            ),
        ]);

        $redisConnections = config('database.redis', []);
        $allowedRedisConnections = ['queue', 'default', 'cache', 'session', 'permission'];
        $redisConnections = array_intersect_key(
            $redisConnections,
            array_flip(array_merge($allowedRedisConnections, ['client', 'options']))
        );
        config(['database.redis' => $redisConnections]);
    }
}
