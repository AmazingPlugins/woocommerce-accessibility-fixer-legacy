<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Admin;

use AmazingPlugins\WCAF\Core\Config;

class Admin
{
    public static function init(): void
    {
        add_action('admin_menu', [__CLASS__, 'addMenuPage']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueueAssets']);
        add_action('wp_ajax_wcaf_run_scan', [Scan_Controller::class, 'runScan']);
        add_action('wp_ajax_wcaf_apply_fix', [Fix_Controller::class, 'applyFix']);
    }

    public static function addMenuPage(): void
    {
        add_menu_page(
            'WooCommerce Accessibility',
            'WCAG Auto-Fix',
            'manage_options',
            Config::MENU_SLUG,
            [Dashboard::class, 'render'],
            'dashicons-yes-alt',
            80
        );
    }

    public static function enqueueAssets(): void
    {
        wp_enqueue_style('wcaf-admin', WCAF_PLUGIN_URL . 'assets/css/admin.css', [], WCAF_VERSION);
        wp_enqueue_script('wcaf-admin', WCAF_PLUGIN_URL . 'assets/js/admin.js', ['jquery'], WCAF_VERSION, true);
        wp_localize_script('wcaf-admin', 'wcaf', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('wcaf_nonce'),
        ]);
    }
}
