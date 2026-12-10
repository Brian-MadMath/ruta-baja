<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Tests\Support\TestEnvironmentPreflight;

abstract class TestCase extends BaseTestCase
{
    /**
     * Creates the application using an isolated, non-secret testing-environment fixture.
     *
     * The S0-T06 guards are installed before the kernel bootstraps: the effective configuration (SQLite
     * :memory: and the in-process drivers) is proven as soon as it loads, before any service provider
     * registers or boots, and unauthorized database and Redis connections are refused from then on.
     */
    public function createApplication()
    {
        $app = require Application::inferBasePath().'/bootstrap/app.php';

        $environmentDirectory = $_ENV['S0T02_TEST_ENV_DIRECTORY'] ?? __DIR__.'/fixtures';

        $app->useEnvironmentPath($environmentDirectory);
        $app->loadEnvironmentFrom('testing.env');

        TestEnvironmentPreflight::protect($app);

        $app->make(Kernel::class)->bootstrap();

        TestEnvironmentPreflight::assertEffectiveConfiguration($app);

        return $app;
    }
}
