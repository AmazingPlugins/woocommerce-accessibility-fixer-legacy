<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Admin;

use AmazingPlugins\WCAF\Core\Config;
use AmazingPlugins\WCAF\Core\Logger;
use AmazingPlugins\WCAF\Fixers\Skip_Link_Fixer;
use AmazingPlugins\WCAF\Fixers\Focus_Indicator_Fixer;
use AmazingPlugins\WCAF\Fixers\Keyboard_Trap_Fixer;
use AmazingPlugins\WCAF\Fixers\Alt_Text_Fixer;
use AmazingPlugins\WCAF\Fixers\Form_Label_Fixer;
use AmazingPlugins\WCAF\Fixers\Error_Message_Fixer;
use AmazingPlugins\WCAF\Fixers\Color_Contrast_Fixer;
use AmazingPlugins\WCAF\Fixers\Heading_Hierarchy_Fixer;
use AmazingPlugins\WCAF\Fixers\Landmark_Fixer;

class Fix_Controller
{
    private const FIXER_MAP = [
        'skip_link'         => Skip_Link_Fixer::class,
        'focus_indicator'  => Focus_Indicator_Fixer::class,
        'keyboard_trap'    => Keyboard_Trap_Fixer::class,
        'alt_text_product' => Alt_Text_Fixer::class,
        'form_label'       => Form_Label_Fixer::class,
        'error_message'    => Error_Message_Fixer::class,
        'color_contrast'   => Color_Contrast_Fixer::class,
        'heading_hierarchy'=> Heading_Hierarchy_Fixer::class,
        'landmark'         => Landmark_Fixer::class,
    ];

    public static function applyFix(): void
    {
        // Verify nonce first.
        check_ajax_referer(Admin::NONCE_ACTION_APPLY, 'nonce');

        // Verify capability.
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Unauthorized action.', 'woocommerce-accessibility-fixer')], 403);
        }

        // Sanitize and validate fix key.
        $raw_fix_key = isset($_POST['fix_key']) ? wp_unslash($_POST['fix_key']) : '';
        $fix_key = sanitize_key($raw_fix_key);

        if (empty($fix_key) || !array_key_exists($fix_key, self::FIXER_MAP)) {
            wp_send_json_error(['message' => __('Invalid fix key.', 'woocommerce-accessibility-fixer')], 400);
        }

        // Check free/pro eligibility.
        $is_pro = defined('WCAF_IS_PRO') && WCAF_IS_PRO;
        $is_free = in_array($fix_key, Config::FREE_FIXES, true);

        if (!$is_pro && !$is_free) {
            wp_send_json_error(['message' => __('Pro plan required for this fix.', 'woocommerce-accessibility-fixer')], 403);
        }

        // Dynamic instantiation is safe here because we validate the key exists in FIXER_MAP.
        $fixer_class = self::FIXER_MAP[$fix_key];
        $fixer = new $fixer_class();

        $applied = $fixer->apply();

        if ($applied) {
            // Log to custom table using $wpdb->prepare() for safety.
            global $wpdb;
            $table = $wpdb->prefix . Config::FIX_LOG_TABLE;

            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $table is safe (prefix from WP), columns are constant.
            $wpdb->insert(
                $table,
                [
                    'fix_key'   => $fix_key,
                    'fix_data'  => wp_json_encode(
                        [
                            'applied_by' => get_current_user_id(),
                            'applied_at' => current_time('mysql'),
                        ]
                    ),
                    'applied_at' => current_time('mysql'),
                ],
                ['%s', '%s', '%s']
            );

            // Persist the applied fix to options so Frontend_Hooks knows to activate it.
            $active_fixes = get_option('wcaf_active_fixes', []);
            if (!is_array($active_fixes)) {
                $active_fixes = [];
            }
            if (!in_array($fix_key, $active_fixes, true)) {
                $active_fixes[] = $fix_key;
                update_option('wcaf_active_fixes', array_unique($active_fixes), false);
            }

            wp_send_json_success(
                ['message' => __('Fix applied successfully.', 'woocommerce-accessibility-fixer')]
            );
        }

        Logger::error('Fix apply returned false', ['fix_key' => $fix_key]);
        wp_send_json_error(['message' => __('Failed to apply fix.', 'woocommerce-accessibility-fixer')], 500);
    }
}
