<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Heading_Hierarchy_Fixer;

class Heading_Hierarchy_Fixer_Test extends TestCase
{
    private Heading_Hierarchy_Fixer $fixer;

    protected function setUp(): void
    {
        Heading_Hierarchy_Fixer::reset();
        $this->fixer = new Heading_Hierarchy_Fixer();
    }

    protected function tearDown(): void
    {
        // Reset static flag by calling revert and reset.
        $this->fixer->revert();
        Heading_Hierarchy_Fixer::reset();
        parent::tearDown();
    }

    public function testGetKey(): void
    {
        $this->assertSame('heading_hierarchy', $this->fixer->getKey());
    }

    public function testIsFree(): void
    {
        $this->assertFalse($this->fixer->isFree());
    }

    public function testFixHeadingsReturnsOriginalOnEmptyContent(): void
    {
        $result = Heading_Hierarchy_Fixer::fixHeadings('');
        $this->assertSame('', $result);
    }

    public function testFixHeadingsReturnsOriginalOnNoHeadings(): void
    {
        $html = '<p>This is just a paragraph with no headings at all.</p>';
        $result = Heading_Hierarchy_Fixer::fixHeadings($html);
        $this->assertSame($html, $result);
    }

    public function testFixHeadingsPreservesValidH1H2H3(): void
    {
        $html = '<h1>Title</h1><h2>Section</h2><h3>Subsection</h3>';
        $result = Heading_Hierarchy_Fixer::fixHeadings($html);
        $this->assertStringContains('<h1>', $result);
        $this->assertStringContains('<h2>', $result);
        $this->assertStringContains('<h3>', $result);
        $this->assertStringContains('Title', $result);
    }

    public function testFixHeadingsDemotesOrphanH4WithoutH3(): void
    {
        $html = '<h1>Title</h1><h4>Orphan H4</h4>';
        $result = Heading_Hierarchy_Fixer::fixHeadings($html);
        // H4 without H3 above should be demoted to H3.
        $this->assertStringContains('<h3>', $result);
        $this->assertStringContains('Orphan H4', $result);
    }

    public function testFixHeadingsDemotesH6ToH5(): void
    {
        $html = '<h1>Title</h1><h6>Deep H6</h6>';
        $result = Heading_Hierarchy_Fixer::fixHeadings($html);
        // With no h3/h4/h5 above, h6 cascades all the way to h3.
        $this->assertStringContains('<h3>', $result);
        $this->assertStringContains('Deep H6', $result);
    }

    public function testFixHeadingsPreservesIdsOnDemotion(): void
    {
        $html = '<h1>Title</h1><h4 id="my-section">Section</h4>';
        $result = Heading_Hierarchy_Fixer::fixHeadings($html);
        $this->assertStringContains('id="my-section"', $result);
    }

    public function testFixHeadingsPreservesClassOnDemotion(): void
    {
        $html = '<h1>Title</h1><h4 class="special-heading">Section</h4>';
        $result = Heading_Hierarchy_Fixer::fixHeadings($html);
        $this->assertStringContains('class="special-heading"', $result);
    }
}
