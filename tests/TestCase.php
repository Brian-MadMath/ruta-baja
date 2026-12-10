<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Creates the application using an isolated, non-secret testing-environment fixture.
     */
    public function createApplication()
    {
        $app = require Application::inferBasePath().'/bootstrap/app.php';

        $environmentDirectory = $_ENV['S0T02_TEST_ENV_DIRECTORY'] ?? __DIR__.'/fixtures';

        $app->useEnvironmentPath($environmentDirectory);
        $app->loadEnvironmentFrom('testing.env');

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}