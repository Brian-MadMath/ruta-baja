<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\TestCase;

class PostgresProductionConfigurationTest extends TestCase
{
    use InteractsWithSafeTestingConfiguration;

    public function test_postgresql_baseline_configuration_is_declared_without_server_contact(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

        $this->assertSame('pgsql', Config::get('database.connections.pgsql.driver'));
        $this->assertSame(18, Config::get('postgresql.target_major_version'));
        $this->assertSame(['postgis', 'vector', 'unaccent'], Config::get('postgresql.extensions'));
        $this->assertEqualsCanonicalizing(['pgsql', 'sqlite'], array_keys(Config::get('database.connections')));
    }
}
