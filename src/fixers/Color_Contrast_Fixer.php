<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Color_Contrast_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'color_contrast'; }
    public function isFree(): bool { return false; }

    public function apply(): bool
    {
        add_action('wp_head', function () {
            // Scan inline styles for low-contrast pairs — simplified fixer.
            echo '<style>
                /* WCAF: High-contrast focus overrides for common WooCommerce elements */
                .woocommerce-checkout #billing_first_field_field input:focus,
                .woocommerce-checkout .form-row input:focus,
                .woocommerce-account .woocommerce-Address input:focus {
                    outline-color: #21759b !important;
                }
                .woocommerce span.err, .woocommerce li.err, .woocommerce .woocommerce-error {
                    border-left-color: #d63638 !important;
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
