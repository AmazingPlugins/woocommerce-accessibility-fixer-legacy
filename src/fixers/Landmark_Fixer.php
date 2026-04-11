<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Landmark_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'landmark'; }
    public function isFree(): bool { return false; }

    public function apply(): bool
    {
        add_action('wp_body_open', function () {
            // Ensure <main> exists only once.
            if (defined('WCAF_LANDMARK_APPLIED')) {
                return;
            }
            define('WCAF_LANDMARK_APPLIED', true);
        }, 0);

        add_filter('thematic_structure', function ($html) {
            if (strpos($html, '<main') === false) {
                $html = preg_replace(
                    '/(<div[^>]*id=["\']main["\'][^>]*>)/i',
                    '<main role="main">$1',
                    $html
                );
            }
            return $html;
        });
        return true;
    }

    public function revert(): bool
    {
        return true;
    }
}
