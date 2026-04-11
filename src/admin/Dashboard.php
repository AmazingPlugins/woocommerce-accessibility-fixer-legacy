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
        ?>
        <div class="wrap wcaf-wrap">
            <h1>WooCommerce Accessibility Auto-Fixer</h1>
            <p class="subtitle">WCAG 2.1 AA compliance made simple</p>

            <div class="wcaf-cards">
                <div class="wcaf-card">
                    <h2>Scan</h2>
                    <p>Run a full-page scan to discover accessibility violations across your store.</p>
                    <button id="wcaf-run-scan" class="button button-primary" data-nonce="<?php echo esc_attr(wp_create_nonce('wcaf_nonce')); ?>">
                        Run Scan Now
                    </button>
                    <div id="wcaf-scan-progress" style="display:none;">
                        <p>Scanning... <span id="wcaf-pages-scanned">0</span> pages checked.</p>
                        <div class="wcaf-progress-bar"><div id="wcaf-progress-fill"></div></div>
                    </div>
                </div>

                <?php if ($results): ?>
                <div class="wcaf-card">
                    <h2>Results Summary</h2>
                    <p><?php echo esc_html(count($results['pages'])); ?> pages scanned</p>
                    <ul class="wcaf-violations">
                        <?php foreach ($results['summary'] as $fixKey => $count): ?>
                            <?php if ($count > 0): ?>
                                <?php
                                $is_free = in_array($fixKey, $free_fixes, true);
                                $can_apply = $is_pro || $is_free;
                                ?>
                                <li class="wcaf-violation-item">
                                    <span class="wcaf-fix-label"><?php echo esc_html(Config::getFixLabel($fixKey)); ?></span>
                                    <span class="wcaf-fix-count"><?php echo esc_html($count); ?> issue(s)</span>
                                    <span class="wcaf-wcag">WCAG <?php echo esc_html(Config::WCAG_CRITERIA[$fixKey] ?? '?'); ?></span>
                                    <?php if ($can_apply): ?>
                                        <button class="button wcaf-apply-fix button-secondary" data-fix="<?php echo esc_attr($fixKey); ?>">Auto-Fix</button>
                                    <?php else: ?>
                                        <span class="wcaf-pro-badge">PRO</span>
                                    <?php endif; ?>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                    <p><a href="<?php echo esc_url(admin_url('admin.php?page=wcaf&report=1')); ?>" class="button">View Full Report</a></p>
                </div>
                <?php endif; ?>

                <div class="wcaf-card wcaf-pro-card">
                    <h2><?php echo $is_pro ? 'Pro Active' : 'Upgrade to Pro'; ?></h2>
                    <?php if ($is_pro): ?>
                        <p>All 10 auto-fixes are active. Your store is on the path to WCAG 2.1 AA compliance.</p>
                    <?php else: ?>
                        <p>Unlocks all 10 auto-fixes + PDF compliance reports + priority support.</p>
                        <p><strong>$49/year — up to 5 sites</strong></p>
                        <a href="#" class="button button-primary">Upgrade Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
