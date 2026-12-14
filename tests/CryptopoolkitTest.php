<?php
/**
 * Tests for CryptoPoolKit
 */

use PHPUnit\Framework\TestCase;
use Cryptopoolkit\Cryptopoolkit;

class CryptopoolkitTest extends TestCase {
    private Cryptopoolkit $instance;

    protected function setUp(): void {
        $this->instance = new Cryptopoolkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptopoolkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
