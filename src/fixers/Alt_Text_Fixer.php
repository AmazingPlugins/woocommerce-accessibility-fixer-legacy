<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Alt_Text_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'alt_text_product'; }
    public function isFree(): bool { return true; }

    public function apply(): bool
    {
        // Hook into WooCommerce product image output to inject alt from title.
        add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment) {
            if (empty($attr['alt'])) {
                $attr['alt'] = get_the_title($attachment->ID);
            }
            return $attr;
        }, 10, 2);

        // Fallback: filter post thumbnails.
        add_filter('post_thumbnail_size', function ($size, $post_id) {
            $alt = get_post_meta($post_id, '_wp_attachment_image_alt', true);
            if (empty($alt)) {
                $post = get_post($post_id);
                update_post_meta($post_id, '_wp_attachment_image_alt', $post ? $post->post_title : '');
            }
            return $size;
        }, 10, 2);

        return true;
    }

    public function revert(): bool
    {
        return true;
    }
}
