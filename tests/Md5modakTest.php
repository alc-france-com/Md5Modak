<?php
/**
 * Tests for Md5Modak
 */

use PHPUnit\Framework\TestCase;
use Md5modak\Md5modak;

class Md5modakTest extends TestCase {
    private Md5modak $instance;

    protected function setUp(): void {
        $this->instance = new Md5modak(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Md5modak::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
