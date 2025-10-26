<?php
/**
 * Admin class for My Fixed Contacts plugin
 */

class MFC_Admin {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Fixed Contacts', 'my-fixed-contacts'),
            __('Fixed Contacts', 'my-fixed-contacts'),
            'manage_options',
            'mfc-settings',
            array($this, 'render_settings_page'),
            'dashicons-phone',
            99
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('mfc_settings_group', 'mfc_contacts', array(
            'sanitize_callback' => array($this, 'sanitize_contacts')
        ));
        register_setting('mfc_settings_group', 'mfc_position', array(
            'sanitize_callback' => array($this, 'sanitize_position')
        ));
        register_setting('mfc_settings_group', 'mfc_distance', array(
            'sanitize_callback' => array($this, 'sanitize_distance')
        ));
        register_setting('mfc_settings_group', 'mfc_use_shortcode_only', array(
            'sanitize_callback' => array($this, 'sanitize_checkbox')
        ));
        register_setting('mfc_settings_group', 'mfc_bottom_position', array(
            'sanitize_callback' => array($this, 'sanitize_percentage')
        ));
        register_setting('mfc_settings_group', 'mfc_bg_color', array(
            'sanitize_callback' => array($this, 'sanitize_color')
        ));
        register_setting('mfc_settings_group', 'mfc_icon_color', array(
            'sanitize_callback' => array($this, 'sanitize_color')
        ));
        register_setting('mfc_settings_group', 'mfc_border_color', array(
            'sanitize_callback' => array($this, 'sanitize_color')
        ));
        register_setting('mfc_settings_group', 'mfc_border_radius', array(
            'sanitize_callback' => array($this, 'sanitize_distance')
        ));
        register_setting('mfc_settings_group', 'mfc_box_shadow', array(
            'sanitize_callback' => 'sanitize_text_field'
        ));
        register_setting('mfc_settings_group', 'mfc_icon_size', array(
            'sanitize_callback' => array($this, 'sanitize_distance')
        ));
        register_setting('mfc_settings_group', 'mfc_hover_bg_color', array(
            'sanitize_callback' => array($this, 'sanitize_color')
        ));
        register_setting('mfc_settings_group', 'mfc_hover_icon_color', array(
            'sanitize_callback' => array($this, 'sanitize_color')
        ));
        register_setting('mfc_settings_group', 'mfc_hover_icon_size', array(
            'sanitize_callback' => array($this, 'sanitize_distance')
        ));
        register_setting('mfc_settings_group', 'mfc_hover_box_shadow', array(
            'sanitize_callback' => 'sanitize_text_field'
        ));
    }

    /**
     * Sanitize contacts
     */
    public function sanitize_contacts($value) {
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        if (!is_array($value)) {
            return array();
        }

        $sanitized = array();
        foreach ($value as $contact) {
            if (isset($contact['label'], $contact['icon'], $contact['type'], $contact['value'])) {
                $sanitized[] = array(
                    'label' => sanitize_text_field($contact['label']),
                    'icon' => sanitize_text_field($contact['icon']),
                    'type' => sanitize_text_field($contact['type']),
                    'value' => sanitize_text_field($contact['value'])
                );
            }
        }

        return $sanitized;
    }

    /**
     * Sanitize position
     */
    public function sanitize_position($value) {
        return in_array($value, array('left', 'right')) ? $value : 'right';
    }

    /**
     * Sanitize distance
     */
    public function sanitize_distance($value) {
        return absint($value);
    }

    /**
     * Sanitize checkbox
     */
    public function sanitize_checkbox($value) {
        return $value ? 1 : 0;
    }

    /**
     * Sanitize percentage
     */
    public function sanitize_percentage($value) {
        $value = absint($value);
        return min(max($value, 0), 100);
    }

    /**
     * Sanitize color
     */
    public function sanitize_color($value) {
        if (preg_match('/^#[0-9A-F]{6}$/i', $value)) {
            return $value;
        }
        return '#000000';
    }

    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_scripts($hook) {
        if ($hook !== 'toplevel_page_mfc-settings') {
            return;
        }
        
        // Font Awesome
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
        
        // Admin styles
        wp_enqueue_style('mfc-admin', MFC_PLUGIN_URL . 'assets/css/admin.css', array(), MFC_PLUGIN_VERSION);
        
        // Admin scripts
        wp_enqueue_script('mfc-admin', MFC_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), MFC_PLUGIN_VERSION, true);
        
        // Localize script
        wp_localize_script('mfc-admin', 'mfcData', array(
            'icons' => MFC_Icons::get_all_icons(),
            'nonce' => wp_create_nonce('mfc_nonce')
        ));
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'my-fixed-contacts'));
        }
        
        $contacts = get_option('mfc_contacts', array());
        $position = get_option('mfc_position', 'right');
        $distance = get_option('mfc_distance', 20);
        
        include MFC_PLUGIN_DIR . 'templates/admin-settings.php';
    }
}

