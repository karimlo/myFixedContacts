/**
 * Admin JavaScript for My Fixed Contacts
 */

(function($) {
    'use strict';
    
    let currentIconPickerButton = null;
    let contactCounter = 0;
    
    $(document).ready(function() {
        initializeAdmin();
    });
    
    function initializeAdmin() {
        // Add contact button
        $(document).on('click', '#mfc-add-contact', addContact);
        
        // Remove contact button
        $(document).on('click', '.mfc-remove-contact', removeContact);
        
        // Icon picker button
        $(document).on('click', '.mfc-icon-picker-btn', openIconPicker);
        
        // Modal close button
        $(document).on('click', '.mfc-modal-close', closeIconPicker);
        
        // Modal background click
        $(document).on('click', '#mfc-icon-picker-modal', function(e) {
            if (e.target === this) {
                closeIconPicker();
            }
        });
        
        // Icon search
        $(document).on('keyup', '#mfc-icon-search', searchIcons);
        
        // Icon selection
        $(document).on('click', '.mfc-icon-option', selectIcon);
        
        // Update contact title on label change
        $(document).on('change', '.mfc-label', updateContactTitle);
        
        // Initialize form submission
        $(document).on('submit', '#mfc-settings-form', saveContacts);
        
        // Initialize icon grid on page load
        renderIconGrid();
        
        // Set initial contact counter
        contactCounter = $('.mfc-contact-item').length;
    }
    
    function addContact() {
        const template = $('#mfc-contact-template').html();
        const newIndex = contactCounter++;
        const newHtml = template.replace(/__INDEX__/g, newIndex);
        
        $('#mfc-contacts-list').append(newHtml);
    }
    
    function removeContact(e) {
        e.preventDefault();
        $(this).closest('.mfc-contact-item').remove();
    }
    
    function openIconPicker(e) {
        e.preventDefault();
        currentIconPickerButton = $(this);
        $('#mfc-icon-picker-modal').show();
        renderIconGrid();
    }
    
    function closeIconPicker() {
        $('#mfc-icon-picker-modal').hide();
        currentIconPickerButton = null;
    }
    
    function renderIconGrid(filter = '') {
        const grid = $('#mfc-icons-grid');
        grid.empty();
        
        const icons = mfcData.icons;
        let count = 0;
        
        for (const [iconClass, iconName] of Object.entries(icons)) {
            if (filter && !iconName.toLowerCase().includes(filter.toLowerCase()) && 
                !iconClass.toLowerCase().includes(filter.toLowerCase())) {
                continue;
            }
            
            const html = `
                <div class="mfc-icon-option" data-icon="${iconClass}">
                    <i class="${iconClass}"></i>
                    <span>${iconName}</span>
                </div>
            `;
            grid.append(html);
            count++;
        }
        
        if (count === 0) {
            grid.html('<p style="grid-column: 1/-1; text-align: center; padding: 20px;">No icons found</p>');
        }
    }
    
    function searchIcons() {
        const filter = $(this).val();
        renderIconGrid(filter);
    }
    
    function selectIcon(e) {
        e.preventDefault();
        
        if (!currentIconPickerButton) {
            return;
        }
        
        const iconClass = $(this).data('icon');
        const iconName = $(this).find('span').text();
        
        // Update the hidden input
        currentIconPickerButton.closest('.mfc-icon-selector').find('.mfc-icon').val(iconClass);
        
        // Update the preview
        const preview = currentIconPickerButton.closest('.mfc-icon-selector').find('.mfc-icon-preview');
        preview.html(`<i class="${iconClass}"></i>`);
        
        // Update contact title if label is empty
        const contactItem = currentIconPickerButton.closest('.mfc-contact-item');
        const label = contactItem.find('.mfc-label').val();
        if (!label) {
            contactItem.find('.mfc-label').val(iconName);
            updateContactTitle.call(contactItem.find('.mfc-label')[0]);
        }
        
        closeIconPicker();
    }
    
    function updateContactTitle() {
        const label = $(this).val() || 'Contact';
        $(this).closest('.mfc-contact-item').find('.mfc-contact-title').text(label);
    }
    
    function saveContacts(e) {
        // Collect all contacts
        const contacts = [];

        $('.mfc-contact-item').each(function() {
            const label = $(this).find('.mfc-label').val();
            const icon = $(this).find('.mfc-icon').val();
            const type = $(this).find('.mfc-type').val();
            const value = $(this).find('.mfc-value').val();

            if (label && icon && type && value) {
                contacts.push({
                    label: label,
                    icon: icon,
                    type: type,
                    value: value
                });
            }
        });

        // Remove old hidden input if exists
        $('input[name="mfc_contacts"]').remove();

        // Store in hidden input for form submission
        const input = $('<input type="hidden" name="mfc_contacts" />');
        input.val(JSON.stringify(contacts));

        // Add new hidden input to the form
        $('#mfc-settings-form').append(input);

        // Allow form to submit normally
        return true;
    }
    
})(jQuery);

