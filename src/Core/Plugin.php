<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Core;

use AmazingPlugins\WCAF\Admin\Admin;
use AmazingPlugins\WCAF\Frontend\Frontend_Hooks;
use AmazingPlugins\WCAF\Scanner\Store_Scanner;
use AmazingPlugins\WCAF\Reports\Report_Generator;

class Plugin
{
    public static function init(): void
    {
        load_plugin_textdomain(
            Config::SLUG,
            false,
            dirname(WCAF_PLUGIN_BASENAME) . '/languages'
        );

        // Admin.
        if (is_admin()) {
            Admin::init();
        }

        // Frontend fix hooks.
        Frontend_Hooks::init();

        // Register REST API.
        add_action('rest_api_init', [__CLASS__, 'register_rest_routes']);

        // Activation hook.
        register_activation_hook(__FILE__, [__CLASS__, 'activate']);
        register_deactivation_hook(__FILE__, [__CLASS__, 'deactivate']);
    }

    public static function activate(): void
    {
        self::create_tables();
        flush_rewrite_rules();
    }

    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }

    private static function create_tables(): void
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}" . Config::FIX_LOG_TABLE . " (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            fix_key varchar(64) NOT NULL,
            fix_data longtext NOT NULL,
            applied_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) $charset_collate;

        CREATE TABLE IF NOT EXISTS {$wpdb->prefix}" . Config::SCAN_RESULTS_TABLE . " (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            page_url varchar(2048) NOT NULL,
            violations longtext NOT NULL,
            scanned_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY scanned_at (scanned_at)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    public static function register_rest_routes(): void
    {
        require_once WCAF_PLUGIN_DIR . 'src/API/REST_Controller.php';
        REST_Controller::register_routes();
    }
}
