<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\API;

use AmazingPlugins\WCAF\Scanner\Store_Scanner;
use AmazingPlugins\WCAF\Reports\Report_Generator;
use WP_REST_Controller;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

class REST_Controller extends WP_REST_Controller
{
    protected string $namespace = 'wcaf/v1';

    public static function register_routes(): void
    {
        $controller = new self();
        $controller->register_routes();
    }

    public function register_routes(): void
    {
        register_rest_route($this->namespace, '/scan', [
            'methods'  => WP_REST_Server::CREATABLE,
            'callback' => [$this, 'triggerScan'],
            'permission_callback' => ['AmazingPlugins\WCAF\API\REST_Controller', 'permissionCheck'],
        ]);

        register_rest_route($this->namespace, '/report', [
            'methods'  => WP_REST_Server::READABLE,
            'callback' => [$this, 'getReport'],
            'permission_callback' => ['AmazingPlugins\WCAF\API\REST_Controller', 'permissionCheck'],
        ]);

        register_rest_route($this->namespace, '/fixes', [
            'methods'  => WP_REST_Server::READABLE,
            'callback' => [$this, 'listFixes'],
            'permission_callback' => ['AmazingPlugins\WCAF\API\REST_Controller', 'permissionCheck'],
        ]);
    }

    public static function permissionCheck(): bool
    {
        return current_user_can('manage_options');
    }

    public function triggerScan(WP_REST_Request $request): WP_REST_Response
    {
        // For agency bulk scan support — placeholder for MVP.
        return new WP_REST_Response(['message' => 'Scan endpoint — agency bulk scan coming in Phase 3'], 200);
    }

    public function getReport(WP_REST_Request $request): WP_REST_Response
    {
        $results = Store_Scanner::getStoredResults();
        if (!$results) {
            return new WP_REST_Response(['message' => 'No scan results found. Run a scan first.'], 404);
        }
        $format = $request->get_param('format') ?? 'json';
        if ($format === 'html') {
            return new WP_REST_Response(Report_Generator::generateHTMLReport($results), 200);
        }
        return new WP_REST_Response($results, 200);
    }

    public function listFixes(): WP_REST_Response
    {
        $fixes = \AmazingPlugins\WCAF\Core\Config::ALL_FIXES;
        $labels = [];
        foreach ($fixes as $fix) {
            $labels[$fix] = [
                'label'   => \AmazingPlugins\WCAF\Core\Config::getFixLabel($fix),
                'wcag'    => \AmazingPlugins\WCAF\Core\Config::WCAG_CRITERIA[$fix] ?? '?',
                'is_free' => in_array($fix, \AmazingPlugins\WCAF\Core\Config::FREE_FIXES, true),
            ];
        }
        return new WP_REST_Response($labels, 200);
    }
}
