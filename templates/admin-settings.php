<?php
/**
 * Admin settings template
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap mfc-admin-wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <form method="post" action="options.php" id="mfc-settings-form">
        <?php settings_fields('mfc_settings_group'); ?>
        
        <div class="mfc-settings-container">
            <!-- Position and Distance Settings -->
            <div class="mfc-settings-section">
                <h2><?php esc_html_e('Display Settings', 'my-fixed-contacts'); ?></h2>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="mfc_position"><?php esc_html_e('Position', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <select name="mfc_position" id="mfc_position">
                                <option value="right" <?php selected($position, 'right'); ?>>
                                    <?php esc_html_e('Right', 'my-fixed-contacts'); ?>
                                </option>
                                <option value="left" <?php selected($position, 'left'); ?>>
                                    <?php esc_html_e('Left', 'my-fixed-contacts'); ?>
                                </option>
                            </select>
                            <p class="description">
                                <?php esc_html_e('Choose whether icons appear on the left or right side of the page.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_distance"><?php esc_html_e('Distance from Edge (px)', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="number" name="mfc_distance" id="mfc_distance" value="<?php echo esc_attr($distance); ?>" min="0" />
                            <p class="description">
                                <?php esc_html_e('Enter the number of pixels from the edge of the page.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_use_shortcode_only"><?php esc_html_e('Display Mode', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" name="mfc_use_shortcode_only" id="mfc_use_shortcode_only" value="1" <?php checked(get_option('mfc_use_shortcode_only'), 1); ?> />
                                <?php esc_html_e('Use shortcode only (do not auto-display)', 'my-fixed-contacts'); ?>
                            </label>
                            <p class="description">
                                <?php esc_html_e('If checked, icons will only display where you place the [my_fixed_contacts] shortcode. If unchecked, icons will display automatically on all pages.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_bottom_position"><?php esc_html_e('Position from Bottom (%)', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="number" name="mfc_bottom_position" id="mfc_bottom_position" value="<?php echo esc_attr(get_option('mfc_bottom_position', 40)); ?>" min="0" max="100" step="1" />
                            <p class="description">
                                <?php esc_html_e('Enter the percentage from the bottom of the browser window (0-100).', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Styling Settings -->
            <div class="mfc-settings-section">
                <h2><?php esc_html_e('Icon Styling', 'my-fixed-contacts'); ?></h2>

                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="mfc_bg_color"><?php esc_html_e('Background Color', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="color" name="mfc_bg_color" id="mfc_bg_color" value="<?php echo esc_attr(get_option('mfc_bg_color', '#667eea')); ?>" />
                            <p class="description">
                                <?php esc_html_e('Choose the background color for the icon wrapper.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_icon_color"><?php esc_html_e('Icon Color', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="color" name="mfc_icon_color" id="mfc_icon_color" value="<?php echo esc_attr(get_option('mfc_icon_color', '#ffffff')); ?>" />
                            <p class="description">
                                <?php esc_html_e('Choose the color for the icons.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_border_color"><?php esc_html_e('Border Color', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="color" name="mfc_border_color" id="mfc_border_color" value="<?php echo esc_attr(get_option('mfc_border_color', '#667eea')); ?>" />
                            <p class="description">
                                <?php esc_html_e('Choose the border color for the icon wrapper.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_border_radius"><?php esc_html_e('Border Radius (px)', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="number" name="mfc_border_radius" id="mfc_border_radius" value="<?php echo esc_attr(get_option('mfc_border_radius', 50)); ?>" min="0" />
                            <p class="description">
                                <?php esc_html_e('Enter the border radius in pixels (50 = circle, 0 = square).', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_box_shadow"><?php esc_html_e('Box Shadow', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="text" name="mfc_box_shadow" id="mfc_box_shadow" value="<?php echo esc_attr(get_option('mfc_box_shadow', '0 4px 15px rgba(0, 0, 0, 0.2)')); ?>" />
                            <p class="description">
                                <?php esc_html_e('Enter CSS box-shadow value (e.g., "0 4px 15px rgba(0, 0, 0, 0.2)").', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_icon_size"><?php esc_html_e('Icon Size (px)', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="number" name="mfc_icon_size" id="mfc_icon_size" value="<?php echo esc_attr(get_option('mfc_icon_size', 24)); ?>" min="10" />
                            <p class="description">
                                <?php esc_html_e('Enter the icon size in pixels.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Hover State Styling -->
            <div class="mfc-settings-section">
                <h2><?php esc_html_e('Hover State Styling', 'my-fixed-contacts'); ?></h2>

                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="mfc_hover_bg_color"><?php esc_html_e('Hover Background Color', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="color" name="mfc_hover_bg_color" id="mfc_hover_bg_color" value="<?php echo esc_attr(get_option('mfc_hover_bg_color', '#764ba2')); ?>" />
                            <p class="description">
                                <?php esc_html_e('Choose the background color when hovering over an icon.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_hover_icon_color"><?php esc_html_e('Hover Icon Color', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="color" name="mfc_hover_icon_color" id="mfc_hover_icon_color" value="<?php echo esc_attr(get_option('mfc_hover_icon_color', '#ffffff')); ?>" />
                            <p class="description">
                                <?php esc_html_e('Choose the icon color when hovering over an icon.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_hover_icon_size"><?php esc_html_e('Hover Icon Size (px)', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="number" name="mfc_hover_icon_size" id="mfc_hover_icon_size" value="<?php echo esc_attr(get_option('mfc_hover_icon_size', 24)); ?>" min="10" />
                            <p class="description">
                                <?php esc_html_e('Enter the icon size in pixels when hovering.', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="mfc_hover_box_shadow"><?php esc_html_e('Hover Box Shadow', 'my-fixed-contacts'); ?></label>
                        </th>
                        <td>
                            <input type="text" name="mfc_hover_box_shadow" id="mfc_hover_box_shadow" value="<?php echo esc_attr(get_option('mfc_hover_box_shadow', '0 6px 20px rgba(0, 0, 0, 0.3)')); ?>" />
                            <p class="description">
                                <?php esc_html_e('Enter CSS box-shadow value for hover state (e.g., "0 6px 20px rgba(0, 0, 0, 0.3)").', 'my-fixed-contacts'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <!-- Contacts Section -->
            <div class="mfc-settings-section">
                <h2><?php esc_html_e('Contact Links', 'my-fixed-contacts'); ?></h2>
                
                <div id="mfc-contacts-list">
                    <?php if (!empty($contacts)): ?>
                        <?php foreach ($contacts as $index => $contact): ?>
                            <div class="mfc-contact-item" data-index="<?php echo esc_attr($index); ?>">
                                <div class="mfc-contact-header">
                                    <span class="mfc-contact-title">
                                        <?php echo esc_html($contact['label'] ?? 'Contact'); ?>
                                    </span>
                                    <button type="button" class="button button-small mfc-remove-contact">
                                        <?php esc_html_e('Remove', 'my-fixed-contacts'); ?>
                                    </button>
                                </div>
                                
                                <div class="mfc-contact-fields">
                                    <div class="mfc-field">
                                        <label><?php esc_html_e('Label', 'my-fixed-contacts'); ?></label>
                                        <input type="text" class="mfc-label" value="<?php echo esc_attr($contact['label'] ?? ''); ?>" />
                                    </div>
                                    
                                    <div class="mfc-field">
                                        <label><?php esc_html_e('Icon', 'my-fixed-contacts'); ?></label>
                                        <div class="mfc-icon-selector">
                                            <input type="hidden" class="mfc-icon" value="<?php echo esc_attr($contact['icon'] ?? ''); ?>" />
                                            <button type="button" class="button mfc-icon-picker-btn">
                                                <?php esc_html_e('Select Icon', 'my-fixed-contacts'); ?>
                                            </button>
                                            <span class="mfc-icon-preview">
                                                <?php if (!empty($contact['icon'])): ?>
                                                    <i class="<?php echo esc_attr($contact['icon']); ?>"></i>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="mfc-field">
                                        <label><?php esc_html_e('Type', 'my-fixed-contacts'); ?></label>
                                        <select class="mfc-type">
                                            <option value="url" <?php selected($contact['type'] ?? '', 'url'); ?>>
                                                <?php esc_html_e('URL', 'my-fixed-contacts'); ?>
                                            </option>
                                            <option value="email" <?php selected($contact['type'] ?? '', 'email'); ?>>
                                                <?php esc_html_e('Email', 'my-fixed-contacts'); ?>
                                            </option>
                                            <option value="phone" <?php selected($contact['type'] ?? '', 'phone'); ?>>
                                                <?php esc_html_e('Phone', 'my-fixed-contacts'); ?>
                                            </option>
                                        </select>
                                    </div>
                                    
                                    <div class="mfc-field">
                                        <label><?php esc_html_e('Value', 'my-fixed-contacts'); ?></label>
                                        <input type="text" class="mfc-value" value="<?php echo esc_attr($contact['value'] ?? ''); ?>" />
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <button type="button" class="button button-primary" id="mfc-add-contact">
                    <?php esc_html_e('Add Contact Link', 'my-fixed-contacts'); ?>
                </button>
            </div>
            
            <!-- Hidden template for new contacts -->
            <div id="mfc-contact-template" style="display: none;">
                <div class="mfc-contact-item" data-index="__INDEX__">
                    <div class="mfc-contact-header">
                        <span class="mfc-contact-title"><?php esc_html_e('New Contact', 'my-fixed-contacts'); ?></span>
                        <button type="button" class="button button-small mfc-remove-contact">
                            <?php esc_html_e('Remove', 'my-fixed-contacts'); ?>
                        </button>
                    </div>
                    
                    <div class="mfc-contact-fields">
                        <div class="mfc-field">
                            <label><?php esc_html_e('Label', 'my-fixed-contacts'); ?></label>
                            <input type="text" class="mfc-label" value="" />
                        </div>
                        
                        <div class="mfc-field">
                            <label><?php esc_html_e('Icon', 'my-fixed-contacts'); ?></label>
                            <div class="mfc-icon-selector">
                                <input type="hidden" class="mfc-icon" value="" />
                                <button type="button" class="button mfc-icon-picker-btn">
                                    <?php esc_html_e('Select Icon', 'my-fixed-contacts'); ?>
                                </button>
                                <span class="mfc-icon-preview"></span>
                            </div>
                        </div>
                        
                        <div class="mfc-field">
                            <label><?php esc_html_e('Type', 'my-fixed-contacts'); ?></label>
                            <select class="mfc-type">
                                <option value="url"><?php esc_html_e('URL', 'my-fixed-contacts'); ?></option>
                                <option value="email"><?php esc_html_e('Email', 'my-fixed-contacts'); ?></option>
                                <option value="phone"><?php esc_html_e('Phone', 'my-fixed-contacts'); ?></option>
                            </select>
                        </div>
                        
                        <div class="mfc-field">
                            <label><?php esc_html_e('Value', 'my-fixed-contacts'); ?></label>
                            <input type="text" class="mfc-value" value="" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php submit_button(); ?>
    </form>
</div>

<!-- Icon Picker Modal -->
<div id="mfc-icon-picker-modal" class="mfc-modal" style="display: none;">
    <div class="mfc-modal-content">
        <div class="mfc-modal-header">
            <h2><?php esc_html_e('Select an Icon', 'my-fixed-contacts'); ?></h2>
            <button type="button" class="mfc-modal-close">&times;</button>
        </div>
        <div class="mfc-modal-body">
            <input type="text" id="mfc-icon-search" placeholder="<?php esc_attr_e('Search icons...', 'my-fixed-contacts'); ?>" />
            <div id="mfc-icons-grid"></div>
        </div>
    </div>
</div>

