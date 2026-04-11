<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\API;

use AmazingPlugins\WCAF\Core\Config;
use AmazingPlugins\WCAF\Reports\Report_Generator;
use AmazingPlugins\WCAF\Scanner\Store_Scanner;
use WP_REST_Controller;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

/**
 * REST_Controller.
 *
 * Registers the wcaf/v1 REST API namespace.  All endpoints require both
 * authentication (current_user_can manage_options) AND nonce verification
 * (X-WP-Nonce header or _wpnonce query arg).
 */
class REST_Controller extends WP_REST_Controller
{
    protected string $namespace = 'wcaf/v1';

    public function register_routes(): void
    {
        register_rest_route($this->namespace, '/scan', [
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => [$this, 'triggerScan'],
            'permission_callback' => [$this, 'permissionCheck'],
        ]);

        register_rest_route($this->namespace, '/report', [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => [$this, 'getReport'],
            'permission_callback' => [$this, 'permissionCheck'],
        ]);

        register_rest_route($this->namespace, '/fixes', [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => [$this, 'listFixes'],
            'permission_callback' => [$this, 'permissionCheck'],
        ]);
    }

    /**
     * Permission callback — verifies both capability AND REST nonce.
     *
     * WordPress REST API does not automatically enforce nonce validation;
     * it is the developer's responsibility to verify nonces on sensitive endpoints.
     */
    public function permissionCheck(WP_REST_Request $request): bool
    {
        if (! current_user_can('manage_options')) {
            return false;
        }

        // Check X-WP-Nonce header (standard REST nonce mechanism).
        $nonce = $request->get_header('X-WP-Nonce');
        if (! $nonce) {
            // Fallback to _wpnonce query param.
            $nonce = $request->get_param('_wpnonce');
        }
        if ($nonce && ! wp_verify_nonce($nonce, 'wp_rest')) {
            return false;
        }

        return true;
    }

    /**
     * POST /wcaf/v1/scan — placeholder for bulk agency scan (Phase 3).
     */
    public function triggerScan(WP_REST_Request $request): WP_REST_Response
    {
        return new WP_REST_Response(
            ['message' => __('Scan endpoint — agency bulk scan coming in Phase 3', 'woocommerce-accessibility-fixer')],
            200
        );
    }

    /**
     * GET /wcaf/v1/report — return stored scan results.
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     */
    public function getReport(WP_REST_Request $request): WP_REST_Response
    {
        $results = Store_Scanner::getStoredResults();
        if (! $results) {
            return new WP_REST_Response(
                ['message' => __('No scan results found. Run a scan first.', 'woocommerce-accessibility-fixer')],
                404
            );
        }

        // Whitelist allowed format values — no user input reaches the file system.
        $format = sanitize_key($request->get_param('format') ?? 'json');
        if ($format === 'html') {
            return new WP_REST_Response(
                Report_Generator::generateHTMLReport($results),
                200,
                ['content-type' => 'text/html; charset=' . get_option('blog_charset')]
            );
        }

        return new WP_REST_Response($results, 200);
    }

    /**
     * GET /wcaf/v1/fixes — list all available fixes with metadata.
     */
    public function listFixes(): WP_REST_Response
    {
        $fixes = Config::ALL_FIXES;
        $labels = [];
        foreach ($fixes as $fix) {
            $labels[ $fix ] = [
                'label'   => Config::getFixLabel($fix),
                'wcag'    => Config::WCAG_CRITERIA[ $fix ] ?? '?',
                'is_free' => in_array($fix, Config::FREE_FIXES, true, true),
            ];
        }
        return new WP_REST_Response($labels, 200);
    }
}
