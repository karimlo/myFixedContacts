/**
 * Frontend JavaScript for My Fixed Contacts
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        initializeFrontend();
    });

    function initializeFrontend() {
        const container = $('.mfc-contacts-container');

        if (container.length === 0) {
            return;
        }

        const position = container.data('position');
        const distance = container.data('distance');

        // Set CSS custom property for distance
        container.css('--mfc-distance', distance + 'px');

        // Icons are positioned at 40% from bottom via CSS
        // No need to override with JavaScript
    }

})(jQuery);

