/**
 * Centralized Toggle Utilities
 * Manages Advanced Filters toggle button across different pages
 */

window.ToggleUtils = (function() {
    'use strict';

    let initialized = false;
    let toggleButton = null;
    let advancedFilters = null;

    function init() {
        if (initialized) {
            return;
        }

        toggleButton = document.getElementById('toggle-advanced-filters');
        advancedFilters = document.getElementById('advanced-filters');

        if (!toggleButton || !advancedFilters) {
            return;
        }

        // Remove any existing event listeners by cloning the button
        const newButton = toggleButton.cloneNode(true);
        toggleButton.parentNode.replaceChild(newButton, toggleButton);
        toggleButton = newButton;

        // Add single event listener
        toggleButton.addEventListener('click', function() {
            const isShowing = advancedFilters.classList.contains('show');

            if (isShowing) {
                advancedFilters.classList.remove('show');
                updateButton(false);
            } else {
                advancedFilters.classList.add('show');
                updateButton(true);
            }
        });

        // Check initial state
        checkInitialState();

        initialized = true;
    }

    function checkInitialState() {
        // Check if any advanced filters are already selected
        const selects = advancedFilters.querySelectorAll('select');
        let hasActiveFilters = false;

        for (let select of selects) {
            if (select.value && select.value !== '') {
                hasActiveFilters = true;
                break;
            }
        }

        if (hasActiveFilters) {
            advancedFilters.classList.add('show');
            updateButton(true);
        } else {
            updateButton(false);
        }
    }

    function updateButton(isExpanded) {
        if (!toggleButton) {
            return;
        }

        // Clear button content completely to prevent duplication
        toggleButton.innerHTML = '';

        // Create icon element
        const icon = document.createElement('i');
        icon.className = isExpanded ? 'fas fa-times me-1' : 'fas fa-filter me-1';

        // Create text node
        const text = document.createTextNode(isExpanded ? ' Hide Filters' : ' Advanced Filters');

        // Append elements
        toggleButton.appendChild(icon);
        toggleButton.appendChild(text);

        // Update button classes
        if (isExpanded) {
            toggleButton.classList.remove('btn-outline-info');
            toggleButton.classList.add('btn-outline-danger');
        } else {
            toggleButton.classList.remove('btn-outline-danger');
            toggleButton.classList.add('btn-outline-info');
        }
    }

    function isInitialized() {
        return initialized;
    }

    function reset() {
        initialized = false;
        toggleButton = null;
        advancedFilters = null;
    }

    // Public API
    return {
        init: init,
        updateButton: updateButton,
        isInitialized: isInitialized,
        reset: reset
    };
})();

// Auto-initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Small delay to ensure all other scripts have loaded
    setTimeout(function() {
        if (!window.ToggleUtils.isInitialized()) {
            window.ToggleUtils.init();
        }
    }, 100);
});
