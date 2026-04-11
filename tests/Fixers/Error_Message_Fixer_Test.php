<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Error_Message_Fixer;

class Error_Message_Fixer_Test extends TestCase
{
    private Error_Message_Fixer $fixer;

    protected function setUp(): void
    {
        $this->fixer = new Error_Message_Fixer();
    }

    public function testGetKey(): void
    {
        $this->assertSame('error_message', $this->fixer->getKey());
    }

    public function testIsFree(): void
    {
        $this->assertFalse($this->fixer->isFree());
    }

    public function testApplyReturnsTrue(): void
    {
        // Cannot fully test apply() without WordPress, but we verify the method exists.
        $result = $this->fixer->apply();
        $this->assertTrue($result);
    }

    public function testRevertReturnsTrue(): void
    {
        $result = $this->fixer->revert();
        $this->assertTrue($result);
    }
}
