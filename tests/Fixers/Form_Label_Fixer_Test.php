<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Form_Label_Fixer;

class Form_Label_Fixer_Test extends TestCase
{
    private Form_Label_Fixer $fixer;

    protected function setUp(): void
    {
        Form_Label_Fixer::reset();
        $this->fixer = new Form_Label_Fixer();
    }

    protected function tearDown(): void
    {
        Form_Label_Fixer::reset();
        parent::tearDown();
    }

    public function testGetKey(): void
    {
        $this->assertSame('form_label', $this->fixer->getKey());
    }

    public function testIsFree(): void
    {
        $this->assertFalse($this->fixer->isFree());
    }

    public function testInjectAriaLabelAddsAriaLabelFromPlaceholder(): void
    {
        $html = $this->wrapHtml('<input type="text" placeholder="Enter your name">');
        $result = Form_Label_Fixer::injectAriaLabels($html);
        $this->assertStringContains('aria-label="Enter your name"', $result);
    }

    public function testInjectAriaLabelSkipsInputsWithExistingAriaLabel(): void
    {
        // Input with existing aria-label should be skipped (no new aria-label added).
        $html = $this->wrapHtml('<input type="text" placeholder="Name" aria-label="Already set">');
        $result = Form_Label_Fixer::injectAriaLabels($html);
        $this->assertStringContains('aria-label="Already set"', $result);
        $this->assertStringNotContains('aria-label="Name"', $result);
    }

    public function testInjectAriaLabelSkipsSubmitButtons(): void
    {
        // Submit buttons should be skipped (no aria-label added).
        $html = $this->wrapHtml('<input type="submit" placeholder="Send">');
        $result = Form_Label_Fixer::injectAriaLabels($html);
        $this->assertStringContains('<input type="submit"', $result);
        $this->assertStringNotContains('aria-label', $result);
    }

    public function testInjectAriaLabelSkipsHiddenInputs(): void
    {
        $html = $this->wrapHtml('<input type="hidden" placeholder="secret">');
        $result = Form_Label_Fixer::injectAriaLabels($html);
        $this->assertStringContains('<input type="hidden"', $result);
    }

    public function testInjectAriaLabelSkipsInputsWithImplicitLabel(): void
    {
        // <input id="x"> followed by <label for="x"> — should NOT add aria-label.
        $html = $this->wrapHtml('<input id="my-field" type="text"><label for="my-field">My Field</label>');
        $result = Form_Label_Fixer::injectAriaLabels($html);
        $this->assertStringNotContains('aria-label', $result);
    }

    public function testInjectAriaLabelHandlesEmptyContent(): void
    {
        $result = Form_Label_Fixer::injectAriaLabels('');
        $this->assertSame('', $result);
    }

    public function testInjectAriaLabelHandlesNoInputContent(): void
    {
        $result = Form_Label_Fixer::injectAriaLabels('<p>No inputs here</p>');
        $this->assertSame('<p>No inputs here</p>', $result);
    }

    public function testInjectAriaLabelStripsHtmlTagsFromPlaceholder(): void
    {
        $html = $this->wrapHtml('<input type="text" placeholder="Enter <script>alert(1)</script>">');
        $result = Form_Label_Fixer::injectAriaLabels($html);
        // wp_strip_all_tags removes HTML tags from placeholder value used as aria-label.
        $this->assertStringContains('aria-label="Enter alert(1)"', $result);
    }

    public function testInjectAriaLabelUsesPreviousSiblingText(): void
    {
        $html = $this->wrapHtml('<p>Username</p><input type="text">');
        $result = Form_Label_Fixer::injectAriaLabels($html);
        $this->assertStringContains('aria-label="Username"', $result);
    }
}
