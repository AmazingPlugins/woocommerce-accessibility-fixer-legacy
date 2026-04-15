<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Color_Contrast_Fixer;

class Color_Contrast_Fixer_Test extends TestCase
{
    private Color_Contrast_Fixer $fixer;

    protected function setUp(): void
    {
        $this->fixer = new Color_Contrast_Fixer();
    }

    public function testGetKey(): void
    {
        $this->assertSame('color_contrast', $this->fixer->getKey());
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
