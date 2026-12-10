<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
    }
}
