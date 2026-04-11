<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Error_Message_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'error_message'; }
    public function isFree(): bool { return false; }

    public function apply(): bool
    {
        // Hook into WooCommerce checkout error output.
        add_action('woocommerce_checkout_after_customer_details', function () {
            echo '<script>
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll(".woocommerce-error").forEach(function(err) {
                    var firstInput = err.previousElementSibling && err.previousElementSibling.querySelector("input, select, textarea");
                    if (firstInput && !firstInput.hasAttribute("aria-describedby")) {
                        var id = "wcaf_error_" + Math.random().toString(36).substr(2, 9);
                        err.id = id;
                        firstInput.setAttribute("aria-describedby", id);
                    }
                });
            });
            </script>';
        });
        return true;
    }

    public function revert(): bool
    {
        return true;
    }
}
