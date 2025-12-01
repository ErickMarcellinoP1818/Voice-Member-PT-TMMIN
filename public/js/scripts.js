   /*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
//
// Scripts
//

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

    // Function to toggle password visibility
    window.togglePasswordVisibility = function(inputId) {
        const passwordInput = document.getElementById(inputId);
        const icon = inputId === 'password' ?
            document.getElementById('password-toggle-icon') :
            document.getElementById('confirm-toggle-icon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Check if URL contains password error parameters and show modal
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('password_error') || urlParams.has('password_success')) {
        const passwordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
        passwordModal.show();
    }
});

/**
 * Check if jQuery is available and provide a simple wrapper
 * for safely using jQuery or falling back to vanilla JS
 */
function jQueryAvailable() {
    return typeof jQuery !== 'undefined';
}

// Define a safe jQuery function that won't throw errors if jQuery isn't loaded
const $safe = function(selector) {
    if (jQueryAvailable()) {
        return jQuery(selector);
    } else {
        // Return a basic object with limited jQuery-like functionality
        const elements = document.querySelectorAll(selector);
        return {
            each: function(callback) {
                elements.forEach(callback);
                return this;
            },
            on: function(event, handler) {
                elements.forEach(el => el.addEventListener(event, handler));
                return this;
            },
            // Add more methods as needed
            elements: elements,
            length: elements.length
        };
    }
};

/**
 * Safely initialize a Chart.js chart
 * @param {string} canvasId - The ID of the canvas element
 * @param {string} chartType - The type of chart (line, bar, pie, doughnut, etc.)
 * @param {Object} data - The chart data
 * @param {Object} options - The chart options
 * @returns {Chart|null} - The Chart instance or null if the canvas doesn't exist
 */
function initializeChart(canvasId, chartType, data, options) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) {
        return null;
    }

    try {
        const ctx = canvas.getContext('2d');
        return new Chart(ctx, {
            type: chartType,
            data: data,
            options: options || {}
        });
    } catch (error) {
        return null;
    }
}

/**
 * Bootstrap Modal Safety Initializer
 * Safely initializes modals with error handling and options
 */
function initializeBootstrapModals() {
    // Get all elements with data-bs-toggle="modal" attribute
    const modalTriggers = document.querySelectorAll('[data-bs-toggle="modal"]');

    // Check if the bootstrap object exists
    if (typeof bootstrap === 'undefined') {
        return;
    }

    // Process each modal trigger
    modalTriggers.forEach(trigger => {
        const targetSelector = trigger.getAttribute('data-bs-target');
        if (!targetSelector) {
            return;
        }

        const modalElement = document.querySelector(targetSelector);
        if (!modalElement) {
            return;
        }

        // Check if the modal is already initialized
        if (!modalElement.classList.contains('modal')) {
            return;
        }

        // Make sure we don't initialize the same modal multiple times
        if (!modalElement._bsModal) {
            try {
                // Initialize with default options
                const modalOptions = {
                    backdrop: true, // 'static' to prevent closing when clicking outside
                    keyboard: true, // Allow escape key to close
                    focus: true     // Focus on modal when opened
                };

                // Create the modal instance
                const modalInstance = new bootstrap.Modal(modalElement, modalOptions);

                // Store the instance on the element to prevent duplicate initialization
                modalElement._bsModal = modalInstance;
            } catch (error) {
                // Silent error handling - modal initialization failed
            }
        }
    });
}

// When DOM is fully loaded, initialize modals
document.addEventListener('DOMContentLoaded', function() {
    // Initialize any global site functionality here

    // Example usage:
    // const myChart = initializeChart('myChartCanvas', 'bar', chartData, chartOptions);

    // Safely initialize DataTables if both jQuery and DataTable are available
    if (jQueryAvailable() && typeof $.fn.DataTable !== 'undefined') {
        $safe('.datatable').each(function() {
            $(this).DataTable({
                responsive: true
            });
        });
    }

    // Initialize all Bootstrap components that need JavaScript

    // Initialize tooltips if needed
    const tooltipTriggers = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    if (tooltipTriggers.length > 0 && typeof bootstrap !== 'undefined') {
        tooltipTriggers.forEach(tooltip => {
            new bootstrap.Tooltip(tooltip);
        });
    }

    // Initialize popovers if needed
    const popoverTriggers = document.querySelectorAll('[data-bs-toggle="popover"]');
    if (popoverTriggers.length > 0 && typeof bootstrap !== 'undefined') {
        popoverTriggers.forEach(popover => {
            new bootstrap.Popover(popover);
        });
    }

    // Initialize modals safely
    initializeBootstrapModals();

    // Other existing code...

    // Handle dynamically loaded modals (e.g., from AJAX)
    document.addEventListener('modal-content-loaded', function() {
        initializeBootstrapModals();
    });
});

// Safe modal show function that can be called from anywhere
function showModal(modalSelector) {
    if (typeof bootstrap === 'undefined') {
        return;
    }

    const modalElement = document.querySelector(modalSelector);
    if (!modalElement) {
        return;
    }

    try {
        // Get existing modal instance or create new one
        let modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (!modalInstance) {
            modalInstance = new bootstrap.Modal(modalElement, {
                backdrop: true,
                keyboard: true,
                focus: true
            });
        }

        // Show the modal
        modalInstance.show();
    } catch (error) {
        // Silent error handling - modal show failed
    }
}

// Safe modal hide function
function hideModal(modalSelector) {
    if (typeof bootstrap === 'undefined') {
        return;
    }

    const modalElement = document.querySelector(modalSelector);
    if (!modalElement) return;

    const modalInstance = bootstrap.Modal.getInstance(modalElement);
    if (modalInstance) {
        modalInstance.hide();
    }
}
