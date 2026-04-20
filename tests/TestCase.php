<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create a minimal HTML document wrapper for DOMDocument testing.
     */
    protected function wrapHtml(string $html): string
    {
        return '<div xmlns="http://www.w3.org/1999/xhtml">' . $html . '</div>';
    }

    /**
     * Assert two strings are equal, with optional debug output.
     */
    protected function assertStringContains(string $needle, string $haystack, string $message = ''): void
    {
        $this->assertTrue(
            str_contains($haystack, $needle),
            $message ?: "Expected '{$needle}' to be contained in string"
        );
    }

    protected function assertStringNotContains(string $needle, string $haystack, string $message = ''): void
    {
        $this->assertFalse(
            str_contains($haystack, $needle),
            $message ?: "Expected '{$needle}' NOT to be contained in string"
        );
    }
}
