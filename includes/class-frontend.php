<?php
/**
 * Frontend class for My Fixed Contacts plugin
 */

class MFC_Frontend {

    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));
        add_action('wp_footer', array($this, 'render_contacts'));
        add_shortcode('my_fixed_contacts', array($this, 'render_contacts_shortcode'));
    }
    
    /**
     * Enqueue frontend scripts and styles
     */
    public function enqueue_frontend_scripts() {
        // Frontend styles (Font Awesome is already loaded by Avada theme)
        wp_enqueue_style('mfc-frontend', MFC_PLUGIN_URL . 'assets/css/frontend.css', array(), MFC_PLUGIN_VERSION);

        // Frontend scripts
        wp_enqueue_script('mfc-frontend', MFC_PLUGIN_URL . 'assets/js/frontend.js', array('jquery'), MFC_PLUGIN_VERSION, true);
    }
    
    /**
     * Render contacts on frontend (automatic via wp_footer)
     */
    public function render_contacts() {
        // Only render if not using shortcode
        if (!get_option('mfc_use_shortcode_only', false)) {
            $this->display_contacts();
        }
    }

    /**
     * Render contacts via shortcode
     */
    public function render_contacts_shortcode($atts) {
        ob_start();
        $this->display_contacts();
        return ob_get_clean();
    }

    /**
     * Display the contacts HTML
     */
    private function display_contacts() {
        $contacts = get_option('mfc_contacts', array());

        // Ensure contacts is an array
        if (is_string($contacts)) {
            $contacts = json_decode($contacts, true);
        }

        if (empty($contacts) || !is_array($contacts)) {
            return;
        }

        $position = get_option('mfc_position', 'right');
        $distance = get_option('mfc_distance', 20);
        $bottom_position = get_option('mfc_bottom_position', 40);
        $bg_color = get_option('mfc_bg_color', '#667eea');
        $icon_color = get_option('mfc_icon_color', '#ffffff');
        $border_color = get_option('mfc_border_color', '#667eea');
        $border_radius = get_option('mfc_border_radius', 50);
        $box_shadow = get_option('mfc_box_shadow', '0 4px 15px rgba(0, 0, 0, 0.2)');
        $icon_size = get_option('mfc_icon_size', 24);
        $hover_bg_color = get_option('mfc_hover_bg_color', '#764ba2');
        $hover_icon_color = get_option('mfc_hover_icon_color', '#ffffff');
        $hover_icon_size = get_option('mfc_hover_icon_size', 24);
        $hover_box_shadow = get_option('mfc_hover_box_shadow', '0 6px 20px rgba(0, 0, 0, 0.3)');

        include MFC_PLUGIN_DIR . 'templates/frontend-contacts.php';
    }
}

