<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class RedisConfigurationProbeTest extends TestCase
{
    private string $phpBinary;

    private string $probeScript;

    protected function setUp(): void
    {
        parent::setUp();

        $this->phpBinary = PHP_BINARY;
        $this->probeScript = base_path('tests/bin/redis-configuration-probe.php');
    }

    public function test_valid_local_configuration_probe(): void
    {
        $snapshot = $this->runProbeExpectingSuccess('valid-local.env');

        $this->assertSame('pgsql', $snapshot['database.default']);
        $connections = $snapshot['database.connections'];
        sort($connections);
        $this->assertSame(['pgsql', 'sqlite'], $connections);
        $this->assertSame('phpredis', $snapshot['database.redis.client']);
        $this->assertSame('redis', $snapshot['cache.default']);
        $this->assertSame('redis', $snapshot['session.driver']);
        $this->assertSame('redis', $snapshot['queue.default']);
        $this->assertSame('0', $snapshot['database.redis.queue']['database']);
        $this->assertSame('1', $snapshot['database.redis.cache']['database']);
        $this->assertSame('2', $snapshot['database.redis.session']['database']);
        $this->assertSame('3', $snapshot['database.redis.permission']['database']);

        $prefixes = [
            $snapshot['database.redis.queue']['prefix'],
            $snapshot['database.redis.cache']['prefix'],
            $snapshot['database.redis.session']['prefix'],
            $snapshot['database.redis.permission']['prefix'],
        ];
        $this->assertCount(4, array_unique($prefixes));

        $this->assertStringContainsString('-local-queue-', $snapshot['database.redis.queue']['prefix']);
        $this->assertSame('default', $snapshot['queue.connections.redis.queue']);
        $this->assertSame('database-uuids', $snapshot['queue.failed.driver']);
        $this->assertSame('pgsql', $snapshot['queue.failed.database']);
        $this->assertSame('queue', $snapshot['routing']['queue.connections.redis.connection']);
        $this->assertSame('cache', $snapshot['routing']['cache.stores.redis.connection']);
        $this->assertSame('cache', $snapshot['routing']['cache.stores.redis.lock_connection']);
        $this->assertSame('permission', $snapshot['routing']['cache.stores.permission.connection']);
        $this->assertSame('permission', $snapshot['routing']['cache.stores.permission.lock_connection']);
        $this->assertSame('session', $snapshot['routing']['session.connection']);
        $this->assertSame(60, $snapshot['queue.worker.timeout_seconds']);
        $this->assertSame(90, $snapshot['queue.connections.redis.retry_after']);
    }

    public function test_distinct_environment_prefix_between_local_and_staging(): void
    {
        $local = $this->runProbeExpectingSuccess('valid-local.env');
        $staging = $this->runProbeExpectingSuccess('valid-staging.env');

        $this->assertNotSame(
            $local['database.redis.queue']['prefix'],
            $staging['database.redis.queue']['prefix']
        );
        $this->assertStringContainsString('-staging-', $staging['database.redis.cache']['prefix']);
    }

    public function test_shared_redis_url_retains_purpose_database_allocations(): void
    {
        $snapshot = $this->runProbeExpectingSuccess('valid-local.env');

        $this->assertSame('1', $snapshot['database.redis.cache']['database']);
    }

    #[DataProvider('invalidConfigurationFixtures')]
    public function test_invalid_configuration_is_rejected_at_bootstrap(string $fixture, string $needle): void
    {
        $result = $this->runProbeExpectingFailure($fixture);

        $this->assertStringContainsString($needle, $result['combined']);
    }

    public static function invalidConfigurationFixtures(): array
    {
        return [
            'colliding logical database' => ['invalid-queue-database.env', 'logical database'],
            'cache lock routing' => ['invalid-cache-lock.env', 'cache.stores.redis.lock_connection'],
            'session connection routing' => ['invalid-session-connection.env', 'session.connection'],
            'unqualified prefix' => ['invalid-prefix.env', 'environment namespace'],
            'unsupported client' => ['invalid-client.env', 'phpredis'],
            'cluster enabled' => ['invalid-cluster.env', 'REDIS_CLUSTER'],
            'failed driver' => ['invalid-failed-driver.env', 'database-uuids'],
            'invalid timing' => ['invalid-timing.env', 'strictly shorter'],
            'unapproved default queue name' => ['invalid-redis-queue.env', 'default queue'],
            'identical purpose prefixes' => ['invalid-identical-prefixes.env', 'distinct'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function runProbeExpectingSuccess(string $fixture): array
    {
        $process = $this->startProbe($fixture);
        $process->run();

        $this->assertTrue(
            $process->isSuccessful(),
            $process->getErrorOutput()."\n".$process->getOutput()
        );

        return json_decode($process->getOutput(), true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @return array{combined: string, exitCode: int}
     */
    private function runProbeExpectingFailure(string $fixture): array
    {
        $process = $this->startProbe($fixture);
        $process->run();

        $this->assertFalse($process->isSuccessful());

        return [
            'combined' => $process->getErrorOutput()."\n".$process->getOutput(),
            'exitCode' => $process->getExitCode() ?? 1,
        ];
    }

    private function startProbe(string $fixture): Process
    {
        $inherited = array_filter([
            'PATH' => getenv('PATH') ?: false,
            'HOME' => getenv('HOME') ?: false,
            'TMPDIR' => getenv('TMPDIR') ?: false,
        ]);

        return new Process([
            $this->phpBinary,
            $this->probeScript,
            base_path('tests/fixtures/redis-config/'.$fixture),
        ], base_path(), $inherited, null, 30);
    }
}
