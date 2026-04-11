<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Admin;

use AmazingPlugins\WCAF\Core\Config;
use AmazingPlugins\WCAF\Core\Logger;
use AmazingPlugins\WCAF\Scanner\Store_Scanner;
use AmazingPlugins\WCAF\Scanner\Page_Scanner;

class Scan_Controller
{
    public static function runScan(): void
    {
        check_ajax_referer('wcaf_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Unauthorized']);
        }

        $pages = self::getStorePages();
        $scanner = new Store_Scanner([]);

        foreach ($pages as $url => $html) {
            $scanner->addPage($url, $html);
        }

        $results = $scanner->scan();
        $scanner->saveResults($results);

        wp_send_json_success([
            'message' => 'Scan complete',
            'pages_scanned' => count($pages),
            'total_violations' => array_sum($results['summary']),
        ]);
    }

    private static function getStorePages(): array
    {
        $pages = [];

        // Scan key WooCommerce pages.
        $wc_pages = ['shop', 'cart', 'checkout', 'myaccount', 'thankyou'];
        foreach ($wc_pages as $page) {
            $url = get_permalink(wc_get_page_id($page));
            if ($url) {
                $html = self::fetchPage($url);
                if ($html) {
                    $pages[$url] = $html;
                }
            }
        }

        // Sample a few product pages.
        $products = wc_get_products(['limit' => 3, 'status' => 'publish']);
        foreach ($products as $product) {
            $url = $product->get_permalink();
            $html = self::fetchPage($url);
            if ($html) {
                $pages[$url] = $html;
            }
        }

        // Front page if not same as shop.
        $front_url = get_option('page_on_front');
        if ($front_url) {
            $url = get_permalink($front_url);
            $html = self::fetchPage($url);
            if ($html && !isset($pages[$url])) {
                $pages[$url] = $html;
            }
        }

        return $pages;
    }

    private static function fetchPage(string $url): string
    {
        $response = wp_remote_get($url, [
            'timeout' => 15,
            'user-agent' => 'WCAF-Scanner/1.0',
        ]);

        if (is_wp_error($response)) {
            Logger::error('Scan fetch failed', ['url' => $url, 'error' => $response->get_error_message()]);
            return '';
        }

        $body = wp_remote_retrieve_body($response);
        return $body ?: '';
    }
}
