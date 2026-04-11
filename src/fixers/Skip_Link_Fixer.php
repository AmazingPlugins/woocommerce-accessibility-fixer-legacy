<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Skip_Link_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'skip_link'; }
    public function isFree(): bool { return true; }

    public function apply(): bool
    {
        add_action('wp_body_open', function () {
            echo '<a class="wcaf-skip-link" href="#main-content" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;z-index:999999;">Skip to main content</a>';
        });

        add_action('wp_head', function () {
            echo '<style>.wcaf-skip-link:focus{position:static;width:auto;height:auto;overflow:visible;padding:8px 16px;background:#21759b;color:#fff;text-decoration:none;border-radius:0 0 4px 4px;}</style>';
        });

        return true;
    }

    public function revert(): bool
    {
        remove_action('wp_body_open', function () {
            echo '<a class="wcaf-skip-link" href="#main-content" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;z-index:999999;">Skip to main content</a>';
        });
        return true;
    }
}
