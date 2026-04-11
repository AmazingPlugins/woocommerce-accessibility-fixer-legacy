<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Frontend;

class Frontend_Hooks
{
    public static function init(): void
    {
        // Register active fixer hooks based on saved preferences.
        $applied = get_option('wcaf_active_fixes', []);
        if (!is_array($applied)) {
            $applied = [];
        }

        $fixers = [
            'skip_link'         => \AmazingPlugins\WCAF\Fixers\Skip_Link_Fixer::class,
            'focus_indicator'  => \AmazingPlugins\WCAF\Fixers\Focus_Indicator_Fixer::class,
            'keyboard_trap'    => \AmazingPlugins\WCAF\Fixers\Keyboard_Trap_Fixer::class,
            'alt_text_product' => \AmazingPlugins\WCAF\Fixers\Alt_Text_Fixer::class,
            'form_label'       => \AmazingPlugins\WCAF\Fixers\Form_Label_Fixer::class,
            'error_message'   => \AmazingPlugins\WCAF\Fixers\Error_Message_Fixer::class,
            'color_contrast'  => \AmazingPlugins\WCAF\Fixers\Color_Contrast_Fixer::class,
            'heading_hierarchy'=> \AmazingPlugins\WCAF\Fixers\Heading_Hierarchy_Fixer::class,
            'landmark'         => \AmazingPlugins\WCAF\Fixers\Landmark_Fixer::class,
        ];

        foreach ($applied as $fix_key) {
            if (isset($fixers[$fix_key])) {
                $fixer = new $fixers[$fix_key]();
                $fixer->apply();
            }
        }
    }
}
