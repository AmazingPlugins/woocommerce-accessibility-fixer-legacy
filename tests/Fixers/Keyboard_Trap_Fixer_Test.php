<?php

declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Keyboard_Trap_Fixer;

class Keyboard_Trap_Fixer_Test extends TestCase
{
    private Keyboard_Trap_Fixer $fixer;

    protected function setUp(): void
    {
        $this->fixer = new Keyboard_Trap_Fixer();
    }

    public function testGetKey(): void
    {
        $this->assertSame('keyboard_trap', $this->fixer->getKey());
    }

    public function testIsNotFree(): void
    {
        $this->assertFalse($this->fixer->isFree());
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
