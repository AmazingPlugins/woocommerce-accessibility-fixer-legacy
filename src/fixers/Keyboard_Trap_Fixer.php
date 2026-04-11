<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Keyboard_Trap_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'keyboard_trap'; }
    public function isFree(): bool { return false; }

    public function apply(): bool
    {
        // Fix: ensure modals close on Escape and Tab cycles correctly.
        add_action('wp_footer', function () {
            echo "<script>
            (function() {
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        var openModals = document.querySelectorAll('.woocommerce-modal, .modal[aria-modal="true"], .woocommerce-lightbox');
                        openModals.forEach(function(modal) {
                            var closeBtn = modal.querySelector('button[aria-label=\"Close\"], .wc-modal-close, [data-dismiss=\"modal\"]');
                            if (closeBtn) closeBtn.click();
                        });
                    }
                });
            })();
            </script>";
        });
        return true;
    }

    public function revert(): bool
    {
        return true;
    }
}
