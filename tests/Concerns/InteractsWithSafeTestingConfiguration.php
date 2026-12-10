<?php

namespace Tests\Concerns;

use Illuminate\Support\Facades\Config;

trait InteractsWithSafeTestingConfiguration
{
    protected function assertSafeTestingConfigurationBeforeDatabaseOperations(): void
    {
        $this->assertFalse($this->app->configurationIsCached(), 'Configuration cache must not be active during skeleton tests.');

        $this->assertSame('testing', Config::get('app.env'));
        $this->assertSame('sqlite', Config::get('database.default'));
        $this->assertSame(':memory:', Config::get('database.connections.sqlite.database'));
        $this->assertSame('', (string) Config::get('database.connections.sqlite.url'));
        $this->assertSame('array', Config::get('cache.default'));
        $this->assertSame('array', Config::get('session.driver'));
        $this->assertSame('sync', Config::get('queue.default'));
        $this->assertSame('array', Config::get('mail.default'));
        $this->assertNull(Config::get('broadcasting.default'));

        $this->assertNotContains(
            Config::get('database.default'),
            ['pgsql', 'mysql', 'mariadb', 'sqlsrv'],
            'Unsafe database default detected before migrations.'
        );
    }
}
