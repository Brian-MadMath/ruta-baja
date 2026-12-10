<?php

namespace Tests\Feature;

use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\TestCase;

class TestingEnvironmentConfigurationTest extends TestCase
{
    use InteractsWithSafeTestingConfiguration;

    public function test_effective_safe_testing_configuration_before_database_operations(): void
    {
        $this->assertSafeTestingConfigurationBeforeDatabaseOperations();
    }
}
