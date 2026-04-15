<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Landmark_Fixer;

class Landmark_Fixer_Test extends TestCase
{
    private Landmark_Fixer $fixer;

    protected function setUp(): void
    {
        $this->fixer = new Landmark_Fixer();
    }

    public function testGetKey(): void
    {
        $this->assertSame('landmark', $this->fixer->getKey());
    }

    public function testIsFree(): void
    {
        $this->assertFalse($this->fixer->isFree());
    }

    public function testApplyReturnsTrue(): void
    {
        $result = $this->fixer->apply();
        $this->assertTrue($result);
    }

    public function testRevertReturnsTrue(): void
    {
        $result = $this->fixer->revert();
        $this->assertTrue($result);
    }
}
