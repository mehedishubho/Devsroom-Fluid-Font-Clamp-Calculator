<?php
if (!defined('ABSPATH')) {
    exit;
}

class Devsroom_Font_Clamp_Calculator {

    public function __construct() {
        add_action('admin_menu', [$this, 'register_menu_page']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        add_shortcode('font_clamp_calculator', [$this, 'render_shortcode']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
    }

    public function register_menu_page() {
        add_menu_page(
            'Font Clamp Calculator',
            'Font Clamp',
            'manage_options',
            'font-clamp-calculator',
            [$this, 'render_admin_page'],
            'dashicons-editor-textcolor',
            80
        );
    }

    public function enqueue_admin_assets($hook) {
        if ($hook !== 'toplevel_page_font-clamp-calculator') {
            return;
        }

        // Enqueue Tailwind (CDN for now as per requirement)
        wp_enqueue_style('font-clamp-tailwind', 'https://cdn.tailwindcss.com', [], null);
        
        // Enqueue Custom Admin CSS
        wp_enqueue_style('font-clamp-admin-style', DEVSROOM_FONT_CLAMP_URL . 'assets/css/admin-style.css', [], DEVSROOM_FONT_CLAMP_VERSION);

        // Enqueue Admin JS
        wp_enqueue_script('font-clamp-admin-script', DEVSROOM_FONT_CLAMP_URL . 'assets/js/admin-script.js', [], DEVSROOM_FONT_CLAMP_VERSION, true);

        // Localize Script
        wp_localize_script('font-clamp-admin-script', 'fontClampData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('font_clamp_nonce'),
            'settings' => get_option('font_clamp_settings', [
                'rootSize' => 16,
                'minViewport' => 375,
                'maxViewport' => 1100,
                'unitType' => 'px',
                'selectedClassSizeId' => 6,
                'selectedTagSizeId' => 1,
                'selectedScaleSizeId' => 7,
                'activeTab' => 'class',
                'scalePMinFont' => 16,
                'scalePMaxFont' => 16,
                'scaleRatioMin' => 1.333,
                'scaleRatioMax' => 1.4,
                'scalePLineHeight' => 1.4,
                'previewFontUrl' => '',
                'previewFontUrlP' => ''
            ]),
            'classSizes' => get_option('font_clamp_class_sizes', [
                ['id' => 1, 'className' => 'xxxlarge', 'min' => 42, 'max' => 52, 'lineHeight' => 1.3],
                ['id' => 2, 'className' => 'xxlarge', 'min' => 36, 'max' => 44, 'lineHeight' => 1.3],
                ['id' => 3, 'className' => 'xlarge', 'min' => 30, 'max' => 36, 'lineHeight' => 1.3],
                ['id' => 4, 'className' => 'large', 'min' => 24, 'max' => 28, 'lineHeight' => 1.3],
                ['id' => 5, 'className' => 'medium', 'min' => 18, 'max' => 20, 'lineHeight' => 1.3],
                ['id' => 6, 'className' => 'normal', 'min' => 16, 'max' => 16, 'lineHeight' => 1.3],
                ['id' => 7, 'className' => 'small', 'min' => 15, 'max' => 15, 'lineHeight' => 1.3],
                ['id' => 8, 'className' => 'xsmall', 'min' => 14, 'max' => 14, 'lineHeight' => 1.3]
            ]),
            'tagSizes' => get_option('font_clamp_tag_sizes', [
                ['id' => 1, 'tagName' => 'h1', 'min' => 36, 'max' => 48, 'lineHeight' => 1.4],
                ['id' => 2, 'tagName' => 'h2', 'min' => 30, 'max' => 40, 'lineHeight' => 1.4],
                ['id' => 3, 'tagName' => 'h3', 'min' => 24, 'max' => 32, 'lineHeight' => 1.4],
                ['id' => 4, 'tagName' => 'h4', 'min' => 20, 'max' => 28, 'lineHeight' => 1.4],
                ['id' => 5, 'tagName' => 'h5', 'min' => 18, 'max' => 24, 'lineHeight' => 1.4],
                ['id' => 6, 'tagName' => 'h6', 'min' => 16, 'max' => 20, 'lineHeight' => 1.4],
                ['id' => 7, 'tagName' => 'p', 'min' => 14, 'max' => 18, 'lineHeight' => 1.4]
            ]),
            'siteUrl' => home_url()
        ]);
    }

    public function render_admin_page() {
        require_once DEVSROOM_FONT_CLAMP_PATH . 'templates/admin-dashboard.php';
    }

    public function enqueue_frontend_assets() {
        if (is_singular()) {
            global $post;
            if (has_shortcode($post->post_content, 'font_clamp_calculator')) {
                wp_enqueue_script('font-clamp-tailwind', 'https://cdn.tailwindcss.com', [], null, true);
            }
        }
    }

    public function render_shortcode() {
        ob_start();
        $this->render_admin_page();
        return ob_get_clean();
    }
}
