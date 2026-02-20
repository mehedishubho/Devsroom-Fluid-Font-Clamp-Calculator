<?php
/**
 * Plugin Name: Devsroom Font Clamp Calculator
 * Description: Adds a Font Clamp Calculator to the WordPress admin dashboard with Class, Tag, and Scale tabs for generating responsive font sizes with persistent data.
 * Version: 1.0.0
 * Author: Mehedi Hassan Shubho
 * Author URI: https://wpmhs.com
 * Plugin URI: https://devsroom.com/devsroom-font-clamp-calculator
 * Text Domain: devsroom-font-clamp
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define Plugin Constants
define('DEVSROOM_FONT_CLAMP_VERSION', '1.0.0');
define('DEVSROOM_FONT_CLAMP_PATH', plugin_dir_path(__FILE__));
define('DEVSROOM_FONT_CLAMP_URL', plugin_dir_url(__FILE__));

// Includes
require_once DEVSROOM_FONT_CLAMP_PATH . 'includes/class-font-clamp-calculator.php';
require_once DEVSROOM_FONT_CLAMP_PATH . 'includes/class-font-clamp-ajax.php';

// Initialize the plugin
function devsroom_font_clamp_init() {
    new Devsroom_Font_Clamp_Calculator();
    new Devsroom_Font_Clamp_Ajax();
}
add_action('plugins_loaded', 'devsroom_font_clamp_init');
