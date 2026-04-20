<?php

declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Focus_Indicator_Fixer;

class Focus_Indicator_Fixer_Test extends TestCase
{
    private Focus_Indicator_Fixer $fixer;

    protected function setUp(): void
    {
        $this->fixer = new Focus_Indicator_Fixer();
    }

    public function testGetKey(): void
    {
        $this->assertSame('focus_indicator', $this->fixer->getKey());
    }

    public function testIsFree(): void
    {
        $this->assertTrue($this->fixer->isFree());
    }

    public function testApplyReturnsTrue(): void
    {
        $this->assertTrue($this->fixer->apply());
    }

    public function testRevertReturnsTrue(): void
    {
        $this->assertTrue($this->fixer->revert());
    }

    public function testApplyIsIdempotent(): void
    {
        $this->assertTrue($this->fixer->apply());
        $this->assertTrue($this->fixer->apply());
    }
}
