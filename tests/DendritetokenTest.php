<?php
/**
 * Tests for DendriteToken
 */

use PHPUnit\Framework\TestCase;
use Dendritetoken\Dendritetoken;

class DendritetokenTest extends TestCase {
    private Dendritetoken $instance;

    protected function setUp(): void {
        $this->instance = new Dendritetoken(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Dendritetoken::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
