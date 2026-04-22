<?php

declare(strict_types=1);

// PHPUnit bootstrap — sets up the PSR-4 autoloader for the plugin.

if (! defined('WCAF_VERSION')) {
    define('WCAF_VERSION', '1.0.0');
}
if (! defined('WCAF_PLUGIN_DIR')) {
    define('WCAF_PLUGIN_DIR', __DIR__ . '/../');
}
if (! defined('WCAF_PLUGIN_URL')) {
    define('WCAF_PLUGIN_URL', '');
}

// Stub WordPress functions used by fixers (not all are needed for unit tests, but some are).
if (! function_exists('wp_json_encode')) {
    function wp_json_encode($data, $options = 0, $depth = 512) { return json_encode($data, $options, $depth); }
}
if (! function_exists('esc_html__')) {
    function esc_html__($text, $domain = 'default') { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
}
if (! function_exists('esc_attr')) {
    function esc_attr($text) { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }
}
if (! function_exists('wp_add_inline_style')) {
    function wp_add_inline_style($handle, $data) { return true; }
}
if (! function_exists('wp_register_style')) {
    function wp_register_style($handle, $src = false, $deps = [], $ver = false, $media = 'all') { return true; }
}
if (! function_exists('wp_enqueue_style')) {
    function wp_enqueue_style($handle) { return true; }
}
if (! function_exists('wp_dequeue_style')) {
    function wp_dequeue_style($handle) { return true; }
}
if (! function_exists('wp_register_script')) {
    function wp_register_script($handle, $src = '', $deps = [], $ver = false, $in_footer = false) { return true; }
}
if (! function_exists('wp_enqueue_script')) {
    function wp_enqueue_script($handle) { return true; }
}
if (! function_exists('wp_add_inline_script')) {
    function wp_add_inline_script($handle, $data, $position = 'after') { return true; }
}
if (! function_exists('wp_dequeue_script')) {
    function wp_dequeue_script($handle) { return true; }
}
if (! function_exists('wp_strip_all_tags')) {
    function wp_strip_all_tags(string $string): string {
        $string = strip_tags($string);
        // strip_tags only removes tags; trim any leftover whitespace.
        return trim($string);
    }
}
if (! function_exists('add_filter')) {
    function add_filter($tag, $callback, $priority = 10, $accepted_args = 1) { return true; }
}
if (! function_exists('remove_filter')) {
    function remove_filter($tag, $callback, $priority = 10) { return true; }
}
if (! function_exists('remove_action')) {
    function remove_action($tag, $callback, $priority = 10) { return true; }
}

require_once __DIR__ . '/../vendor/autoload.php';

// Load the test base class (outside PSR-4 namespace mapping).
require_once __DIR__ . '/TestCase.php';

// Stub WooCommerce classes used in fixer type hints.
if (! class_exists('WC_Product')) {
    class WC_Product {
        public function get_name(): string { return 'Test Product'; }
    }
}
if (! class_exists('WP_Post')) {
    class WP_Post { public $ID = 1; }
}
