<?php

namespace Tests\Concerns;

use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Assert;

trait AssertsFailedJobStoreConfiguration
{
    protected function assertFailedJobStoreUsesSafeTestingDatabase(): void
    {
        Assert::assertSame('database-uuids', Config::get('queue.failed.driver'));
        Assert::assertSame('sqlite', Config::get('queue.failed.database'));
        Assert::assertSame('sqlite', Config::get('database.default'));
        Assert::assertSame(':memory:', Config::get('database.connections.sqlite.database'));
    }
}
