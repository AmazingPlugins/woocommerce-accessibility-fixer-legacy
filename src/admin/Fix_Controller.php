<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Admin;

use AmazingPlugins\WCAF\Core\Config;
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
    private static array $fixerMap = [
        'skip_link'        => Skip_Link_Fixer::class,
        'focus_indicator'  => Focus_Indicator_Fixer::class,
        'keyboard_trap'    => Keyboard_Trap_Fixer::class,
        'alt_text_product' => Alt_Text_Fixer::class,
        'form_label'       => Form_Label_Fixer::class,
        'error_message'   => Error_Message_Fixer::class,
        'color_contrast'  => Color_Contrast_Fixer::class,
        'heading_hierarchy'=> Heading_Hierarchy_Fixer::class,
        'landmark'         => Landmark_Fixer::class,
    ];

    public static function applyFix(): void
    {
        check_ajax_referer('wcaf_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Unauthorized']);
        }

        $fix_key = sanitize_key($_POST['fix_key'] ?? '');

        if (empty($fix_key) || !isset(self::$fixerMap[$fix_key])) {
            wp_send_json_error(['message' => 'Invalid fix key']);
        }

        $is_pro = defined('WCAF_IS_PRO') && WCAF_IS_PRO;
        $is_free = in_array($fix_key, Config::FREE_FIXES, true);

        if (!$is_pro && !$is_free) {
            wp_send_json_error(['message' => 'Pro plan required for this fix']);
        }

        $fixer = new self::$fixerMap[$fix_key]();
        $applied = $fixer->apply();

        if ($applied) {
            // Log the fix.
            global $wpdb;
            $table = $wpdb->prefix . Config::FIX_LOG_TABLE;
            $wpdb->insert($table, [
                'fix_key'   => $fix_key,
                'fix_data'  => wp_json_encode(['applied_by' => get_current_user_id(), 'at' => current_time('mysql')]),
                'applied_at'=> current_time('mysql'),
            ]);

            wp_send_json_success(['message' => 'Fix applied successfully']);
        }

        wp_send_json_error(['message' => 'Failed to apply fix']);
    }
}
