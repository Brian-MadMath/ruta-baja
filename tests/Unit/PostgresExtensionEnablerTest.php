<?php

namespace Tests\Unit;

use App\Database\PostgresExtensionEnabler;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use Mockery;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class PostgresExtensionEnablerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    public function test_enable_extension_reports_missing_extension_visibly(): void
    {
        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('getDriverName')->andReturn('pgsql');
        $connection->shouldReceive('statement')
            ->once()
            ->with('CREATE EXTENSION IF NOT EXISTS vector')
            ->andThrow(new QueryException('pgsql', 'CREATE EXTENSION', [], new \Exception('extension "vector" is not available')));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Failed to enable PostgreSQL extension [vector]');

        (new PostgresExtensionEnabler)->enableExtension($connection, 'vector');
    }

    public function test_sqlite_driver_is_a_no_op(): void
    {
        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('getDriverName')->andReturn('sqlite');
        $connection->shouldNotReceive('statement');

        (new PostgresExtensionEnabler)->enableExtension($connection, 'vector');

        $this->expectNotToPerformAssertions();
    }
}
