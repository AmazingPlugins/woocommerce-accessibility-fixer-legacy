<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Admin;

use AmazingPlugins\WCAF\Core\Config;
use AmazingPlugins\WCAF\Middleware\EnforceFixerQuota;
use AmazingPlugins\WCAF\Scanner\Store_Scanner;

class Dashboard
{
    public static function render(): void
    {
        $results = Store_Scanner::getStoredResults();
        $is_pro = defined('WCAF_IS_PRO') && WCAF_IS_PRO;
        $free_fixes = Config::FREE_FIXES;
        $all_fixes = Config::ALL_FIXES;
        $remaining_quota = EnforceFixerQuota::getRemainingQuota();
        $monthly_limit = EnforceFixerQuota::getMonthlyLimit();

        // Generate nonces for all actionable operations.
        $scan_nonce = wp_create_nonce('wcaf_run_scan_nonce');
        $report_nonce = wp_create_nonce('wcaf_report_nonce');

        // Load scan history from transient.
        $history = get_transient('wcaf_scan_history') ?: [];
        ?>
        <div class="wrap wcaf-wrap">
            <h1><?php esc_html_e('WooCommerce Accessibility Auto-Fixer', 'woocommerce-accessibility-fixer'); ?></h1>
            <p class="subtitle"><?php esc_html_e('WCAG 2.1 AA compliance made simple', 'woocommerce-accessibility-fixer'); ?></p>

            <?php
            // Upgrade banner — shown when free tier limit reached (non-pro only).
            if (! $is_pro && $remaining_quota <= 0):
            ?>
                <div class="wcaf-upgrade-banner">
                    <div>
                        <h2><?php esc_html_e('Free Tier Limit Reached', 'woocommerce-accessibility-fixer'); ?></h2>
                        <p><?php esc_html_e('You have used all 10 free fixes for this month. Upgrade to Pro to continue fixing accessibility violations.', 'woocommerce-accessibility-fixer'); ?></p>
                    </div>
                    <a href="#upgrade" class="button button-primary">
                        <?php esc_html_e('Upgrade to Pro — $49/year', 'woocommerce-accessibility-fixer'); ?>
                    </a>
                </div>
            <?php endif; ?>

            <div class="wcaf-cards">
                <div class="wcaf-card">
                    <h2><?php esc_html_e('Scan', 'woocommerce-accessibility-fixer'); ?></h2>
                    <p><?php esc_html_e('Run a full-page scan to discover accessibility violations across your store.', 'woocommerce-accessibility-fixer'); ?></p>
                    <button id="wcaf-run-scan" class="button button-primary" data-nonce="<?php echo esc_attr($scan_nonce); ?>">
                        <?php esc_html_e('Run Scan Now', 'woocommerce-accessibility-fixer'); ?>
                    </button>
                    <div id="wcaf-scan-progress" style="display:none;">
                        <p><?php esc_html_e('Scanning...', 'woocommerce-accessibility-fixer'); ?> <span id="wcaf-pages-scanned">0</span> <?php esc_html_e('pages checked.', 'woocommerce-accessibility-fixer'); ?></p>
                        <div class="wcaf-progress-bar"><div id="wcaf-progress-fill"></div></div>
                    </div>
                </div>

                <?php if ($results): ?>
                <div class="wcaf-card">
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
                    <ul class="wcaf-violations">
                        <?php foreach ($results['summary'] as $fixKey => $count): ?>
                            <?php if ($count > 0): ?>
                                <?php
                                $is_free = in_array($fixKey, $free_fixes, true, true);
                                $can_apply = $is_pro || $is_free;
                                $fix_label = Config::getFixLabel($fixKey);
                                $wcag_ref = isset(Config::WCAG_CRITERIA[$fixKey]) ? Config::WCAG_CRITERIA[$fixKey] : '?';
                                ?>
                                <li class="wcaf-violation-item">
                                    <span class="wcaf-fix-label"><?php echo esc_html($fix_label); ?></span>
                                    <span class="wcaf-fix-count"><?php echo esc_html((string) $count); ?> issue(s)</span>
                                    <span class="wcaf-wcag">WCAG <?php echo esc_html($wcag_ref); ?></span>
                                    <?php if ($can_apply): ?>
                                        <button class="button wcaf-apply-fix button-secondary" data-fix="<?php echo esc_attr($fixKey); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wcaf_apply_fix_nonce')); ?>">
                                            <?php esc_html_e('Auto-Fix', 'woocommerce-accessibility-fixer'); ?>
                                        </button>
                                    <?php else: ?>
                                        <span class="wcaf-pro-badge"><?php esc_html_e('PRO', 'woocommerce-accessibility-fixer'); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                    <p>
                        <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=wcaf&report=1'), 'wcaf_report_nonce', '_wcaf_nonce')); ?>" class="button">
                            <?php esc_html_e('View Full Report', 'woocommerce-accessibility-fixer'); ?>
                        </a>
                    </p>
                </div>
                <?php endif; ?>

                <div class="wcaf-card wcaf-pro-card">
                    <h2><?php $is_pro ? esc_html_e('Pro Active', 'woocommerce-accessibility-fixer') : esc_html_e('Upgrade to Pro', 'woocommerce-accessibility-fixer'); ?></h2>
                    <?php if ($is_pro): ?>
                        <p><?php esc_html_e('All 10 auto-fixes are active. Your store is on the path to WCAG 2.1 AA compliance.', 'woocommerce-accessibility-fixer'); ?></p>
                        <?php if ($remaining_quota < $monthly_limit): ?>
                            <p><?php printf(
                                esc_html__('You have applied %1$d of %2$d free-tier fixes this month.', 'woocommerce-accessibility-fixer'),
                                (int) ($monthly_limit - $remaining_quota),
                                (int) $monthly_limit
                            ); ?></p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p><?php esc_html_e('Unlocks all 10 auto-fixes + PDF compliance reports + priority support.', 'woocommerce-accessibility-fixer'); ?></p>
                        <p><strong><?php esc_html_e('$49/year — up to 5 sites', 'woocommerce-accessibility-fixer'); ?></strong></p>
                        <?php if ($remaining_quota > 0): ?>
                            <p style="font-size:13px;color:#646970;">
                                <?php printf(
                                    esc_html__('You have %1$d free fix(es) remaining this month.', 'woocommerce-accessibility-fixer'),
                                    (int) $remaining_quota
                                ); ?>
                            </p>
                        <?php endif; ?>
                        <a href="#upgrade" class="button button-primary"><?php esc_html_e('Upgrade Now', 'woocommerce-accessibility-fixer'); ?></a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (! empty($history)): ?>
            <h2 class="wcaf-section-title"><?php esc_html_e('Scan History', 'woocommerce-accessibility-fixer'); ?></h2>
            <table class="widefat striped wcaf-history-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Timestamp', 'woocommerce-accessibility-fixer'); ?></th>
                        <th><?php esc_html_e('URL', 'woocommerce-accessibility-fixer'); ?></th>
                        <th><?php esc_html_e('Violations', 'woocommerce-accessibility-fixer'); ?></th>
                        <th><?php esc_html_e('Fixes Applied', 'woocommerce-accessibility-fixer'); ?></th>
                        <th><?php esc_html_e('Actions', 'woocommerce-accessibility-fixer'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice(array_reverse($history), 0, 10) as $entry): ?>
                        <tr>
                            <td><?php echo esc_html($entry['timestamp'] ?? ''); ?></td>
                            <td class="column-url"><code><?php echo esc_url($entry['url'] ?? ''); ?></code></td>
                            <td><?php echo esc_html((string) ($entry['violations'] ?? 0)); ?></td>
                            <td><?php echo esc_html((string) ($entry['fixes_applied'] ?? 0)); ?></td>
                            <td>
                                <?php if (! empty($entry['url'])): ?>
                                    <a href="<?php echo esc_url($entry['url']); ?>" target="_blank" class="button button-small">
                                        <?php esc_html_e('View', 'woocommerce-accessibility-fixer'); ?>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>

            <h2 class="wcaf-section-title"><?php esc_html_e('Accessibility Fixer Settings', 'woocommerce-accessibility-fixer'); ?></h2>
            <div class="wcaf-card">
                <form method="post" action="options.php" id="wcaf-settings-form">
                    <?php settings_fields(Config::SLUG); ?>
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php esc_html_e('API Key', 'woocommerce-accessibility-fixer'); ?></th>
                            <td>
                                <input type="text" name="wcaf_api_key" value="<?php echo esc_attr(get_option('wcaf_api_key', '')); ?>" class="regular-text" placeholder="<?php esc_attr_e('sk_live_...', 'woocommerce-accessibility-fixer'); ?>">
                                <p class="description"><?php esc_html_e('Your license API key for Pro features.', 'woocommerce-accessibility-fixer'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e('Site URL', 'woocommerce-accessibility-fixer'); ?></th>
                            <td>
                                <input type="url" name="wcaf_site_url" value="<?php echo esc_attr(get_option('wcaf_site_url', get_site_url())); ?>" class="regular-text">
                                <p class="description"><?php esc_html_e('The public URL of your store for API calls.', 'woocommerce-accessibility-fixer'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e('Email Notifications', 'woocommerce-accessibility-fixer'); ?></th>
                            <td>
                                <label for="wcaf_notify_email">
                                    <input type="checkbox" id="wcaf_notify_email" name="wcaf_notify_email" value="1" <?php checked(get_option('wcaf_notify_email', '0'), '1'); ?>>
                                    <?php esc_html_e('Send email when new violations are found after a scan', 'woocommerce-accessibility-fixer'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e('Slack Notifications', 'woocommerce-accessibility-fixer'); ?></th>
                            <td>
                                <input type="url" name="wcaf_slack_webhook" value="<?php echo esc_attr(get_option('wcaf_slack_webhook', '')); ?>" class="regular-text" placeholder="https://hooks.slack.com/services/...">
                                <p class="description"><?php esc_html_e('Optional: receive scan summaries in Slack.', 'woocommerce-accessibility-fixer'); ?></p>
                            </td>
                        </tr>
                    </table>
                    <?php submit_button(__('Save Settings', 'woocommerce-accessibility-fixer')); ?>
                </form>
            </div>

            <?php if ($results): ?>
            <h2 class="wcaf-section-title"><?php esc_html_e('All 10 Auto-Fixers', 'woocommerce-accessibility-fixer'); ?></h2>
            <div class="wcaf-fixer-panels">
                <?php foreach ($all_fixes as $fixKey): ?>
                    <?php
                    $is_free = in_array($fixKey, $free_fixes, true, true);
                    $can_apply = $is_pro || $is_free;
                    $fix_label = Config::getFixLabel($fixKey);
                    $wcag_ref = isset(Config::WCAG_CRITERIA[$fixKey]) ? Config::WCAG_CRITERIA[$fixKey] : '?';
                    $count = isset($results['summary'][$fixKey]) ? (int) $results['summary'][$fixKey] : 0;
                    $is_active = in_array($fixKey, get_option('wcaf_active_fixes', []), true);
                    ?>
                    <div class="wcaf-fixer-panel<?php echo $is_active ? ' open' : ''; ?>">
                        <div class="wcaf-fixer-panel-header" onclick="jQuery(this).closest('.wcaf-fixer-panel').toggleClass('open');">
                            <h3>
                                <?php echo esc_html($fix_label); ?>
                                <?php if (! $can_apply): ?>
                                    <span class="wcaf-pro-badge">PRO</span>
                                <?php endif; ?>
                            </h3>
                            <span class="wcaf-wcag">WCAG <?php echo esc_html($wcag_ref); ?></span>
                        </div>
                        <div class="wcaf-fixer-panel-body">
                            <div class="wcaf-fixer-row">
                                <span class="wcaf-fix-count"><?php echo esc_html((string) $count); ?> violation(s) found</span>
                                <span class="wcaf-fixer-status <?php echo $is_active ? 'active' : 'inactive'; ?>">
                                    <?php echo $is_active ? esc_html__('Active', 'woocommerce-accessibility-fixer') : esc_html__('Inactive', 'woocommerce-accessibility-fixer'); ?>
                                </span>
                            </div>
                            <?php if ($can_apply): ?>
                                <button class="button wcaf-apply-fix button-secondary" data-fix="<?php echo esc_attr($fixKey); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wcaf_apply_fix_nonce')); ?>">
                                    <?php echo $is_active ? esc_html__('Applied', 'woocommerce-accessibility-fixer') : esc_html__('Apply Fix', 'woocommerce-accessibility-fixer'); ?>
                                </button>
                            <?php else: ?>
                                <a href="#upgrade" class="button button-primary">
                                    <?php esc_html_e('Unlock with Pro', 'woocommerce-accessibility-fixer'); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
