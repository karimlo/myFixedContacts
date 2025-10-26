<?php
/**
 * Frontend contacts template
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="mfc-contacts-container" data-position="<?php echo esc_attr($position); ?>" data-distance="<?php echo esc_attr($distance); ?>" style="--mfc-distance: <?php echo esc_attr($distance); ?>px; --mfc-bottom-position: <?php echo esc_attr($bottom_position); ?>%; --mfc-bg-color: <?php echo esc_attr($bg_color); ?>; --mfc-icon-color: <?php echo esc_attr($icon_color); ?>; --mfc-border-color: <?php echo esc_attr($border_color); ?>; --mfc-border-radius: <?php echo esc_attr($border_radius); ?>px; --mfc-box-shadow: <?php echo esc_attr($box_shadow); ?>; --mfc-icon-size: <?php echo esc_attr($icon_size); ?>px; --mfc-hover-bg-color: <?php echo esc_attr($hover_bg_color); ?>; --mfc-hover-icon-color: <?php echo esc_attr($hover_icon_color); ?>; --mfc-hover-icon-size: <?php echo esc_attr($hover_icon_size); ?>px; --mfc-hover-box-shadow: <?php echo esc_attr($hover_box_shadow); ?>;">
    <?php foreach ($contacts as $contact): ?>
        <?php
        $href = '';
        $target = '_self';
        
        switch ($contact['type'] ?? '') {
            case 'email':
                $href = 'mailto:' . esc_attr($contact['value']);
                break;
            case 'phone':
                $href = 'tel:' . esc_attr($contact['value']);
                break;
            case 'url':
            default:
                $href = esc_url($contact['value']);
                $target = '_blank';
                break;
        }
        ?>
        
        <a href="<?php echo $href; ?>" 
           class="mfc-contact-link" 
           title="<?php echo esc_attr($contact['label'] ?? ''); ?>"
           target="<?php echo esc_attr($target); ?>"
           rel="noopener noreferrer">
            <i class="<?php echo esc_attr($contact['icon'] ?? ''); ?>"></i>
        </a>
    <?php endforeach; ?>
</div>

