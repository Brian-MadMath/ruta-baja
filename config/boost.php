<?php

use Laravel\Boost\Mcp\Tools\DatabaseQuery;
use Laravel\Boost\Mcp\Tools\DatabaseSchema;
use Laravel\Boost\Mcp\Tools\Tinker;

/*
|--------------------------------------------------------------------------
| Laravel Boost (development tool, S0-T07)
|--------------------------------------------------------------------------
|
| Only the keys below differ from the defaults shipped in
| vendor/laravel/boost/config/boost.php; Boost merges this file over them.
| Boost is a require-dev package and runs only outside the testing
| environment. See docs/development/local-environment.md §6.1.
|
*/

return [

    // Agents never use the tinker, database-query or database-schema tools
    // (TPL C14, P-D49): they are removed from the MCP server and refused by
    // Boost's tool executor. The schema is read from the migrations.
    'mcp' => [
        'tools' => [
            'exclude' => [
                Tinker::class,
                DatabaseQuery::class,
                DatabaseSchema::class,
            ],
        ],
    ],

    // No agent writes repository rules through Boost: this removes the
    // record-rule tool and the generated .ai/rules instructions.
    'rules' => [
        'enabled' => false,
        'scoped_guidelines' => false,
    ],

    // Hosting is an open decision (OQ-27): no generated deployment advice.
    'guidelines' => [
        'exclude' => ['deployments'],
    ],

    // The infer-conventions skill records repository rules, which are off.
    'skills' => [
        'exclude' => ['infer-conventions'],
    ],

    // Keeps the generated guidelines independent of the local test run.
    'enforce_tests' => true,

    // Boost's browser logger injects a script into every "web" response and
    // writes browser.log; it stays off unless a developer opts in locally.
    'browser_logs_watcher' => (bool) env('BOOST_BROWSER_LOGS_WATCHER', false),

];
