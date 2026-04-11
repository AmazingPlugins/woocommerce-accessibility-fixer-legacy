<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Focus_Indicator_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'focus_indicator'; }
    public function isFree(): bool { return true; }

    public function apply(): bool
    {
        add_action('wp_head', function () {
            echo '<style>
                :focus-visible {
                    outline: 3px solid #2271b1 !important;
                    outline-offset: 2px !important;
                }
                :focus:not(:focus-visible) {
                    outline: none !important;
                }
            </style>';
        });
        return true;
    }

    public function revert(): bool
    {
        return true;
    }
}
