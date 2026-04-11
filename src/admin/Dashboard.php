<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Admin;

use AmazingPlugins\WCAF\Core\Config;
use AmazingPlugins\WCAF\Scanner\Store_Scanner;

class Dashboard
{
    public static function render(): void
    {
        $results = Store_Scanner::getStoredResults();
        $is_pro = defined('WCAF_IS_PRO') && WCAF_IS_PRO;
        $free_fixes = Config::FREE_FIXES;
        $all_fixes = Config::ALL_FIXES;

        // Generate nonces for all actionable operations.
        $scan_nonce = wp_create_nonce('wcaf_run_scan_nonce');
        $report_nonce = wp_create_nonce('wcaf_report_nonce');
        ?>
        <div class=\"wrap wcaf-wrap\">
            <h1><?php esc_html_e('WooCommerce Accessibility Auto-Fixer', 'woocommerce-accessibility-fixer'); ?></h1>
            <p class=\"subtitle\"><?php esc_html_e('WCAG 2.1 AA compliance made simple', 'woocommerce-accessibility-fixer'); ?></p>

            <div class=\"wcaf-cards\">
                <div class=\"wcaf-card\">
                    <h2><?php esc_html_e('Scan', 'woocommerce-accessibility-fixer'); ?></h2>
                    <p><?php esc_html_e('Run a full-page scan to discover accessibility violations across your store.', 'woocommerce-accessibility-fixer'); ?></p>
                    <button id=\"wcaf-run-scan\" class=\"button button-primary\" data-nonce=\"<?php echo esc_attr($scan_nonce); ?>\">
                        <?php esc_html_e('Run Scan Now', 'woocommerce-accessibility-fixer'); ?>
                    </button>
                    <div id=\"wcaf-scan-progress\" style=\"display:none;\">
                        <p><?php esc_html_e('Scanning...', 'woocommerce-accessibility-fixer'); ?> <span id=\"wcaf-pages-scanned\">0</span> <?php esc_html_e('pages checked.', 'woocommerce-accessibility-fixer'); ?></p>
                        <div class=\"wcaf-progress-bar\"><div id=\"wcaf-progress-fill\"></div></div>
                    </div>
                </div>

                <?php if ($results): ?>
                <div class=\"wcaf-card\">
                    <h2><?php esc_html_e('Results Summary', 'woocommerce-accessibility-fixer'); ?></h2>
                    <p>
                    <?php
                    printf(
                        /* translators: %d = number of pages scanned */
                        esc_html(_n('%d page scanned', '%d pages scanned', count($results['pages']), 'woocommerce-accessibility-fixer')),
                        (int) count($results['pages'])
                    );
                    ?>
                    </p>
                    <ul class=\"wcaf-violations\">
                        <?php foreach ($results['summary'] as $fixKey => $count): ?>
                            <?php if ($count > 0): ?>
                                <?php
                                $is_free = in_array($fixKey, $free_fixes, true, true);
                                $can_apply = $is_pro || $is_free;
                                $fix_label = Config::getFixLabel($fixKey);
                                $wcag_ref = isset(Config::WCAG_CRITERIA[$fixKey]) ? Config::WCAG_CRITERIA[$fixKey] : '?';
                                ?>
                                <li class=\"wcaf-violation-item\">
                                    <span class=\"wcaf-fix-label\"><?php echo esc_html($fix_label); ?></span>
                                    <span class=\"wcaf-fix-count\"><?php echo esc_html((string) $count); ?> issue(s)</span>
                                    <span class=\"wcaf-wcag\">WCAG <?php echo esc_html($wcag_ref); ?></span>
                                    <?php if ($can_apply): ?>
                                        <button class=\"button wcaf-apply-fix button-secondary\" data-fix=\"<?php echo esc_attr($fixKey); ?>\" data-nonce=\"<?php echo esc_attr(wp_create_nonce('wcaf_apply_fix_nonce')); ?>\">
                                            <?php esc_html_e('Auto-Fix', 'woocommerce-accessibility-fixer'); ?>
                                        </button>
                                    <?php else: ?>
                                        <span class=\"wcaf-pro-badge\"><?php esc_html_e('PRO', 'woocommerce-accessibility-fixer'); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                    <p>
                        <a href=\"<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=wcaf&report=1'), 'wcaf_report_nonce', '_wcaf_nonce')); ?>\" class=\"button\">
                            <?php esc_html_e('View Full Report', 'woocommerce-accessibility-fixer'); ?>
                        </a>
                    </p>
                </div>
                <?php endif; ?>

                <div class=\"wcaf-card wcaf-pro-card\">
                    <h2><?php $is_pro ? esc_html_e('Pro Active', 'woocommerce-accessibility-fixer') : esc_html_e('Upgrade to Pro', 'woocommerce-accessibility-fixer'); ?></h2>
                    <?php if ($is_pro): ?>
                        <p><?php esc_html_e('All 10 auto-fixes are active. Your store is on the path to WCAG 2.1 AA compliance.', 'woocommerce-accessibility-fixer'); ?></p>
                    <?php else: ?>
                        <p><?php esc_html_e('Unlocks all 10 auto-fixes + PDF compliance reports + priority support.', 'woocommerce-accessibility-fixer'); ?></p>
                        <p><strong><?php esc_html_e('$49/year — up to 5 sites', 'woocommerce-accessibility-fixer'); ?></strong></p>
                        <a href=\"#\" class=\"button button-primary\"><?php esc_html_e('Upgrade Now', 'woocommerce-accessibility-fixer'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
