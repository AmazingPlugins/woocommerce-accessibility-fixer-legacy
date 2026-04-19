<?php

declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Skip_Link_Fixer;

class Skip_Link_Fixer_Test extends TestCase
{
    private Skip_Link_Fixer $fixer;

    protected function setUp(): void
    {
        $this->fixer = new Skip_Link_Fixer();
    }

    public function testGetKey(): void
    {
        $this->assertSame('skip_link', $this->fixer->getKey());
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
        // Applying twice should not throw or cause issues.
        $this->assertTrue($this->fixer->apply());
        $this->assertTrue($this->fixer->apply());
    }
}
