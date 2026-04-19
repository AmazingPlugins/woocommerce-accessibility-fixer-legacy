<?php

declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests\Fixers;

use AmazingPlugins\WCAF\Tests\TestCase;
use AmazingPlugins\WCAF\Fixers\Alt_Text_Fixer;

class Alt_Text_Fixer_Test extends TestCase
{
    private Alt_Text_Fixer $fixer;

    protected function setUp(): void
    {
        $this->fixer = new Alt_Text_Fixer();
    }

    public function testGetKey(): void
    {
        $this->assertSame('alt_text_product', $this->fixer->getKey());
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

    public function testInjectMissingAltSkipsWhenAltAlreadySet(): void
    {
        $attr = ['alt' => 'Already has alt'];
        $attachment = (object) ['ID' => 1];

        $result = Alt_Text_Fixer::injectMissingAlt($attr, $attachment);

        $this->assertSame('Already has alt', $result['alt']);
    }

    public function testInjectMissingAltSkipsNonWpPostAttachment(): void
    {
        $attr = ['alt' => ''];
        $attachment = 'not a WP_Post';

        $result = Alt_Text_Fixer::injectMissingAlt($attr, $attachment);

        $this->assertSame('', $result['alt']);
    }

    public function testInjectGalleryAltSkipsNonWcProduct(): void
    {
        $image = '<img src="test.jpg">';
        $result = Alt_Text_Fixer::injectGalleryAlt($image, new \stdClass());
        $this->assertSame($image, $result);
    }

    public function testInjectGalleryAltAddsAltFromProductName(): void
    {
        $image = '<img src="test.jpg">';

        $product = $this->createMock(\WC_Product::class);
        $product->method('get_name')->willReturn('Blue Widget');

        $result = Alt_Text_Fixer::injectGalleryAlt($image, $product);

        // DOMDocument re-encodes attribute quotes as HTML entities.
        $this->assertStringContainsString('Blue Widget', $result);
        $this->assertStringContainsString('data-wcaf-alt-fixed', $result);
    }

    public function testInjectGalleryAltSkipsWhenAlreadyFixed(): void
    {
        $image = '<img src="test.jpg" data-wcaf-alt-fixed="1" alt="Original">';

        $product = $this->createMock(\WC_Product::class);
        $product->method('get_name')->willReturn('Should Not Appear');

        $result = Alt_Text_Fixer::injectGalleryAlt($image, $product);

        // Should not add a second alt attribute.
        $this->assertStringContains('data-wcaf-alt-fixed="1"', $result);
        $this->assertStringContains('alt="Original"', $result);
        $this->assertStringNotContainsString('Should Not Appear', $result);
    }

    public function testInjectGalleryAltHandlesEmptyString(): void
    {
        $product = $this->createMock(\WC_Product::class);
        $product->method('get_name')->willReturn('');

        $result = Alt_Text_Fixer::injectGalleryAlt('', $product);

        $this->assertSame('', $result);
    }
}
