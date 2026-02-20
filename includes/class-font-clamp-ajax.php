<?php
if (!defined('ABSPATH')) {
    exit;
}

class Devsroom_Font_Clamp_Ajax {

    public function __construct() {
        add_action('wp_ajax_save_font_clamp_settings', [$this, 'save_settings']);
        add_action('wp_ajax_save_font_clamp_sizes', [$this, 'save_sizes']);
        add_action('wp_ajax_reset_font_clamp_defaults', [$this, 'reset_defaults']);
        add_action('wp_ajax_font_clamp_push_to_customizer', [$this, 'push_to_customizer']);
    }

    public function save_settings() {
        check_ajax_referer('font_clamp_nonce', 'nonce');
        
        if (isset($_POST['settings'])) {
            $settings = json_decode(stripslashes($_POST['settings']), true);
            if (json_last_error() === JSON_ERROR_NONE) {
                update_option('font_clamp_settings', $settings);
                wp_send_json_success();
            } else {
                wp_send_json_error('Invalid JSON data');
            }
        } else {
            wp_send_json_error('No settings provided');
        }
    }

    public function save_sizes() {
        check_ajax_referer('font_clamp_nonce', 'nonce');
        
        if (isset($_POST['class_sizes']) && isset($_POST['tag_sizes'])) {
            $class_sizes = json_decode(stripslashes($_POST['class_sizes']), true);
            $tag_sizes = json_decode(stripslashes($_POST['tag_sizes']), true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                update_option('font_clamp_class_sizes', $class_sizes);
                update_option('font_clamp_tag_sizes', $tag_sizes);
                wp_send_json_success();
            } else {
                wp_send_json_error('Invalid JSON data');
            }
        } else {
            wp_send_json_error('No sizes provided');
        }
    }

    public function reset_defaults() {
        check_ajax_referer('font_clamp_nonce', 'nonce');
        $tab = isset($_POST['tab']) ? sanitize_text_field($_POST['tab']) : 'class';
        
        if ($tab === 'class') {
            update_option('font_clamp_class_sizes', [
                ['id' => 1, 'className' => 'xxxlarge', 'min' => 42, 'max' => 52, 'lineHeight' => 1.3],
                ['id' => 2, 'className' => 'xxlarge', 'min' => 36, 'max' => 44, 'lineHeight' => 1.3],
                ['id' => 3, 'className' => 'xlarge', 'min' => 30, 'max' => 36, 'lineHeight' => 1.3],
                ['id' => 4, 'className' => 'large', 'min' => 24, 'max' => 28, 'lineHeight' => 1.3],
                ['id' => 5, 'className' => 'medium', 'min' => 18, 'max' => 20, 'lineHeight' => 1.3],
                ['id' => 6, 'className' => 'normal', 'min' => 16, 'max' => 16, 'lineHeight' => 1.3],
                ['id' => 7, 'className' => 'small', 'min' => 15, 'max' => 15, 'lineHeight' => 1.3],
                ['id' => 8, 'className' => 'xsmall', 'min' => 14, 'max' => 14, 'lineHeight' => 1.3]
            ]);
            $current_settings = get_option('font_clamp_settings', []);
            $current_settings['selectedClassSizeId'] = 6;
            update_option('font_clamp_settings', $current_settings);
        } else if ($tab === 'tag') {
            update_option('font_clamp_tag_sizes', [
                ['id' => 1, 'tagName' => 'h1', 'min' => 36, 'max' => 48, 'lineHeight' => 1.4],
                ['id' => 2, 'tagName' => 'h2', 'min' => 30, 'max' => 40, 'lineHeight' => 1.4],
                ['id' => 3, 'tagName' => 'h3', 'min' => 24, 'max' => 32, 'lineHeight' => 1.4],
                ['id' => 4, 'tagName' => 'h4', 'min' => 20, 'max' => 28, 'lineHeight' => 1.4],
                ['id' => 5, 'tagName' => 'h5', 'min' => 18, 'max' => 24, 'lineHeight' => 1.4],
                ['id' => 6, 'tagName' => 'h6', 'min' => 16, 'max' => 20, 'lineHeight' => 1.4],
                ['id' => 7, 'tagName' => 'p', 'min' => 14, 'max' => 18, 'lineHeight' => 1.4]
            ]);
            $current_settings = get_option('font_clamp_settings', []);
            $current_settings['selectedTagSizeId'] = 1;
            update_option('font_clamp_settings', $current_settings);
        } else if ($tab === 'scale') {
            $current_settings = get_option('font_clamp_settings', []);
            $current_settings['scalePMinFont'] = 16;
            $current_settings['scalePMaxFont'] = 16;
            $current_settings['scaleRatioMin'] = 1.333;
            $current_settings['scaleRatioMax'] = 1.4;
            $current_settings['scalePLineHeight'] = 1.4;
            $current_settings['selectedScaleSizeId'] = 7;
            update_option('font_clamp_settings', $current_settings);
        }
        
        wp_send_json_success();
    }

    public function push_to_customizer() {
        check_ajax_referer('font_clamp_nonce', 'nonce');
        
        if (!current_user_can('edit_theme_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $new_css = stripslashes($_POST['css'] ?? '');
        $existing_css = wp_get_custom_css();
        // Simple append, can be improved to replace existing block if commented properly
        $final_css = $existing_css . "\n\n/* Font Clamp Calculator Output */\n" . $new_css;
        
        $result = wp_update_custom_css_post($final_css);
        
        if ($result instanceof WP_Post) {
            wp_send_json_success();
        } else {
            wp_send_json_error('Failed to update customizer CSS');
        }
    }
}
