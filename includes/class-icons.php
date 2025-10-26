<?php
/**
 * Icons class for My Fixed Contacts plugin
 */

class MFC_Icons {
    
    /**
     * Get all available Font Awesome icons
     */
    public static function get_all_icons() {
        return array(
            // Social Media
            'fab fa-facebook' => 'Facebook',
            'fab fa-twitter' => 'Twitter',
            'fab fa-instagram' => 'Instagram',
            'fab fa-linkedin' => 'LinkedIn',
            'fab fa-youtube' => 'YouTube',
            'fab fa-tiktok' => 'TikTok',
            'fab fa-pinterest' => 'Pinterest',
            'fab fa-snapchat' => 'Snapchat',
            'fab fa-whatsapp' => 'WhatsApp',
            'fab fa-telegram' => 'Telegram',
            'fab fa-viber' => 'Viber',
            'fab fa-reddit' => 'Reddit',
            'fab fa-github' => 'GitHub',
            'fab fa-gitlab' => 'GitLab',
            'fab fa-discord' => 'Discord',
            'fab fa-slack' => 'Slack',
            'fab fa-skype' => 'Skype',
            'fab fa-twitch' => 'Twitch',
            
            // Contact
            'fas fa-envelope' => 'Email',
            'fas fa-phone' => 'Phone',
            'fas fa-mobile-alt' => 'Mobile',
            'fas fa-phone-alt' => 'Phone Alt',
            'fas fa-sms' => 'SMS',
            
            // General
            'fas fa-link' => 'Link',
            'fas fa-globe' => 'Globe',
            'fas fa-home' => 'Home',
            'fas fa-user' => 'User',
            'fas fa-heart' => 'Heart',
            'fas fa-star' => 'Star',
            'fas fa-bell' => 'Bell',
            'fas fa-calendar' => 'Calendar',
            'fas fa-clock' => 'Clock',
            'fas fa-map-marker-alt' => 'Location',
            'fas fa-search' => 'Search',
            'fas fa-shopping-cart' => 'Shopping Cart',
            'fas fa-download' => 'Download',
            'fas fa-upload' => 'Upload',
            'fas fa-share-alt' => 'Share',
            'fas fa-print' => 'Print',
            'fas fa-cog' => 'Settings',
            'fas fa-info-circle' => 'Info',
            'fas fa-question-circle' => 'Question',
            'fas fa-exclamation-circle' => 'Warning',
            'fas fa-check-circle' => 'Check',
            'fas fa-times-circle' => 'Close',
            'fas fa-arrow-up' => 'Arrow Up',
            'fas fa-arrow-down' => 'Arrow Down',
            'fas fa-arrow-left' => 'Arrow Left',
            'fas fa-arrow-right' => 'Arrow Right',
        );
    }
    
    /**
     * Get icon HTML
     */
    public static function get_icon_html($icon_class) {
        return '<i class="' . esc_attr($icon_class) . '"></i>';
    }
}

