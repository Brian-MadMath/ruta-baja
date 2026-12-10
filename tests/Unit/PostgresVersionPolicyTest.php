<?php

namespace Tests\Unit;

use App\Database\PostgresVersionPolicy;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class PostgresVersionPolicyTest extends TestCase
{
    public function test_major_version_from_server_version_num(): void
    {
        $this->assertSame(18, PostgresVersionPolicy::majorVersionFromServerVersionNum(180002));
        $this->assertSame(15, PostgresVersionPolicy::majorVersionFromServerVersionNum(150010));
    }

    public function test_assert_target_major_version_accepts_approved_baseline(): void
    {
        PostgresVersionPolicy::assertTargetMajorVersion(180006, 18);

        $this->expectNotToPerformAssertions();
    }

    public function test_assert_target_major_version_rejects_non_baseline_major(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('expected major version 18');

        PostgresVersionPolicy::assertTargetMajorVersion(170006, 18);
    }
}
