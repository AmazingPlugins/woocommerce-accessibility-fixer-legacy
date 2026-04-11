<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Middleware;

use AmazingPlugins\WCAF\Core\Config;
use AmazingPlugins\WCAF\Core\Logger;

/**
 * EnforceFixerQuota.
 *
 * Server-side rate limiting for the free tier.
 * Hooks into WordPress AJAX pre-hook to block fixer AJAX requests
 * before they execute if the free-tier quota (10 fixes/month) is exceeded.
 *
 * Quota is tracked per-site in wp_options as a monthly counter.
 */
class EnforceFixerQuota
{
    private const OPTION_QUOTA       = 'wcaf_free_quota';
    private const OPTION_SUBSCRIPTION = 'wcaf_subscription_tier';
    private const TIER_FREE  = 'free';
    private const TIER_PRO   = 'pro';
    private const TIER_AGENCY = 'agency';

    /**
     * Register pre-AJAX hooks for all fixer AJAX actions.
     * Priority 5 ensures we run before nonce verification (which happens at default priority 10).
     */
    public static function init(): void
    {
        $fixer_actions = [
            'wcaf_apply_fix',
        ];

        foreach ($fixer_actions as $action) {
            add_action(
                'wp_ajax_pre_wp_ajax_' . $action,
                [self::class, 'enforceQuota'],
                5
            );
        }

        // Also check on init for REST API fixer calls via REST middleware.
        add_action('rest_api_init', [self::class, 'registerRestMiddleware'], 5);
    }

    /**
     * AJAX pre-hook callback — blocks if free quota exceeded.
     */
    public static function enforceQuota(): void
    {
        // Only apply to non-pro tiers.
        if (self::isPro()) {
            return;
        }

        if (! self::quotaAvailable()) {
            Logger::warn('Free tier quota exceeded', [
                'user_id' => get_current_user_id(),
                'action'   => current_action(),
            ]);

            wp_send_json_error(
                [
                    'message'          => __(
                        'Free tier limit reached. You have applied all 10 free fixes for this month.',
                        'woocommerce-accessibility-fixer'
                    ),
                    'upgrade_url'      => '#upgrade',
                    'upgrade_label'   => __('Upgrade to Pro', 'woocommerce-accessibility-fixer'),
                    'quota_exceeded'   => true,
                ],
                429
            );
        }

        // Consume one fix from the monthly quota.
        self::incrementQuotaCount();
    }

    /**
     * REST API middleware — blocks fixer endpoints if free quota exceeded.
     */
    public static function registerRestMiddleware(): void
    {
        add_filter(
            'rest_pre_dispatch',
            [self::class, 'restEnforceQuota'],
            5,
            3
        );
    }

    /**
     * @param mixed           $result
     * @param WP_REST_Server  $server
     * @param WP_REST_Request $request
     * @return mixed
     */
    public static function restEnforceQuota($result, $server, $request)
    {
        if (! in_array($request->get_route(), ['/wcaf/v1/scan', '/wcaf/v1/fixes'], true)) {
            return $result;
        }

        if (self::isPro()) {
            return $result;
        }

        if (! self::quotaAvailable()) {
            return new \WP_REST_Response(
                [
                    'message'        => __('Free tier monthly limit reached.', 'woocommerce-accessibility-fixer'),
                    'upgrade_url'   => '#upgrade',
                    'quota_exceeded' => true,
                ],
                429
            );
        }

        return $result;
    }

    /**
     * Check whether the current site is on a paid tier.
     */
    public static function isPro(): bool
    {
        if (defined('WCAF_IS_PRO') && WCAF_IS_PRO) {
            return true;
        }

        $tier = get_option(self::OPTION_SUBSCRIPTION, self::TIER_FREE);
        return in_array($tier, [self::TIER_PRO, self::TIER_AGENCY], true);
    }

    /**
     * Whether free-quota slots remain this month.
     */
    public static function quotaAvailable(): bool
    {
        $month_key = self::getMonthKey();
        $stored = get_option(self::OPTION_QUOTA, []);

        if (! is_array($stored)) {
            $stored = [];
        }

        // Reset if we're in a new month.
        if (! isset($stored['month']) || $stored['month'] !== $month_key) {
            $stored = [
                'month' => $month_key,
                'count' => 0,
            ];
            update_option(self::OPTION_QUOTA, $stored, false);
        }

        return (int) ($stored['count'] ?? 0) < self::getMonthlyLimit();
    }

    /**
     * Increment the free-tier fix counter.
     */
    public static function incrementQuotaCount(): void
    {
        $month_key = self::getMonthKey();
        $stored = get_option(self::OPTION_QUOTA, []);

        if (! is_array($stored)) {
            $stored = [];
        }

        // Reset if new month.
        if (! isset($stored['month']) || $stored['month'] !== $month_key) {
            $stored = [
                'month' => $month_key,
                'count' => 0,
            ];
        }

        $stored['count'] = (int) ($stored['count'] ?? 0) + 1;
        update_option(self::OPTION_QUOTA, $stored, false);
    }

    /**
     * Get monthly free-tier limit.
     */
    public static function getMonthlyLimit(): int
    {
        return 10;
    }

    /**
     * Get remaining free fixes this month.
     */
    public static function getRemainingQuota(): int
    {
        $month_key = self::getMonthKey();
        $stored = get_option(self::OPTION_QUOTA, []);

        if (! is_array($stored) || ! isset($stored['month']) || $stored['month'] !== $month_key) {
            return self::getMonthlyLimit();
        }

        return max(0, self::getMonthlyLimit() - (int) ($stored['count'] ?? 0));
    }

    /**
     * Format: YYYY-MM
     */
    private static function getMonthKey(): string
    {
        return gmdate('Y-m');
    }
}
