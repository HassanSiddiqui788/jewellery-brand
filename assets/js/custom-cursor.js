/**
 * Native Browser Cursor Safeguard
 * Custom cursor disabled to ensure the system mouse cursor always stays visible.
 */
(function() {
    'use strict';

    function restoreNativeCursor() {
        if (document.body) {
            document.body.classList.remove('has-custom-cursor');
        }
        document.querySelectorAll('.custom-cursor-dot, .custom-cursor-ring').forEach(function(el) {
            el.remove();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', restoreNativeCursor);
    } else {
        restoreNativeCursor();
    }
})();
