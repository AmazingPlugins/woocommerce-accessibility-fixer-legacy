<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Admin;

use AmazingPlugins\WCAF\Core\Config;
use AmazingPlugins\WCAF\Middleware\EnforceFixerQuota;

class Admin
{
    public const NONCE_ACTION_SCAN  = 'wcaf_run_scan';
    public const NONCE_ACTION_APPLY = 'wcaf_apply_fix';

    public static function init(): void
    {
        add_action('admin_menu', [__CLASS__, 'addMenuPage']);
        add_action('admin_menu', [__CLASS__, 'addReportSubmenuPage']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueueAssets']);
        add_action('admin_post_wcaf_generate_pdf', [ReportController::class, 'generatePdf']);
        add_action('wp_ajax_' . self::NONCE_ACTION_SCAN,  [Scan_Controller::class, 'runScan']);
        add_action('wp_ajax_' . self::NONCE_ACTION_APPLY, [Fix_Controller::class, 'applyFix']);

        // Enforce free-tier quota on AJAX fixer endpoints.
        EnforceFixerQuota::init();
    }

    public static function addMenuPage(): void
    {
        add_menu_page(
            esc_html__('WooCommerce Accessibility', 'woocommerce-accessibility-fixer'),
            esc_html__('WCAG Auto-Fix', 'woocommerce-accessibility-fixer'),
            'manage_options',
            Config::MENU_SLUG,
            [Dashboard::class, 'render'],
            'dashicons-yes-alt',
            80
        );
    }

    public static function addReportSubmenuPage(): void
    {
        add_submenu_page(
            Config::MENU_SLUG,
            esc_html__('Compliance Report', 'woocommerce-accessibility-fixer'),
            esc_html__('View Report', 'woocommerce-accessibility-fixer'),
            'manage_options',
            'wcaf-report',
            [ReportController::class, 'renderView']
        );
    }

    public static function enqueueAssets(string $hook): void
    {
        // Only load on our plugin's admin pages.
        $is_our_page = 'toplevel_page_' . Config::MENU_SLUG === $hook
                       || 'wcaf_page_wcaf-report' === $hook;
        if (! $is_our_page) {
            return;
        }

        wp_enqueue_style('wcaf-admin', WCAF_PLUGIN_URL . 'assets/css/admin.css', [], WCAF_VERSION);
        wp_enqueue_script('wcaf-admin', WCAF_PLUGIN_URL . 'assets/js/admin.js', ['jquery'], WCAF_VERSION, true);

        wp_localize_script(
            'wcaf-admin',
            'wcaf',
            [
                'ajaxUrl'   => admin_url('admin-ajax.php'),
                'scanNonce'  => wp_create_nonce(self::NONCE_ACTION_SCAN),
                'applyNonce' => wp_create_nonce(self::NONCE_ACTION_APPLY),
                'i18n'      => [
                    'scanning' => esc_html__('Scanning…', 'woocommerce-accessibility-fixer'),
                    'rescan'   => esc_html__('Rescan', 'woocommerce-accessibility-fixer'),
                    'runScan'  => esc_html__('Run Scan Now', 'woocommerce-accessibility-fixer'),
                    'applying' => esc_html__('Applying…', 'woocommerce-accessibility-fixer'),
                    'applied'  => esc_html__('Applied', 'woocommerce-accessibility-fixer'),
                    'autoFix'  => esc_html__('Auto-Fix', 'woocommerce-accessibility-fixer'),
                ],
            ]
        );
    }
}
