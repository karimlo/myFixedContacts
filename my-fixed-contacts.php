<?php
/**
 * Plugin Name: My Fixed Contacts
 * Plugin URI: https://example.com/my-fixed-contacts
 * Description: Display fixed icons on the side of the page for social media, email, and phone contact
 * Version: 1.0.6
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: my-fixed-contacts
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('MFC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MFC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MFC_PLUGIN_VERSION', '1.0.6');

// Include required files
require_once MFC_PLUGIN_DIR . 'includes/class-admin.php';
require_once MFC_PLUGIN_DIR . 'includes/class-frontend.php';
require_once MFC_PLUGIN_DIR . 'includes/class-icons.php';

// Initialize plugin
function mfc_init() {
    // Load text domain for translations
    load_plugin_textdomain('my-fixed-contacts', false, dirname(plugin_basename(__FILE__)) . '/languages');
    
    // Initialize admin
    if (is_admin()) {
        new MFC_Admin();
    }
    
    // Initialize frontend
    new MFC_Frontend();
}
add_action('plugins_loaded', 'mfc_init');

// Activation hook
register_activation_hook(__FILE__, 'mfc_activate');
function mfc_activate() {
    // Create default options if they don't exist
    if (!get_option('mfc_contacts')) {
        update_option('mfc_contacts', array());
    }
    if (!get_option('mfc_position')) {
        update_option('mfc_position', 'right');
    }
    if (!get_option('mfc_distance')) {
        update_option('mfc_distance', 20);
    }
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'mfc_deactivate');
function mfc_deactivate() {
    // Clean up if needed
}

