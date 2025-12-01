/**
 * Details JavaScript - Compatibility Layer
 * This file provides compatibility with existing code while delegating to voice-main.js
 */

// Compatibility layer for existing detail functionality
(function() {
    'use strict';

    if (typeof jQuery === 'undefined') {
        return;
    }

    // Basic initialization for backward compatibility
    document.addEventListener('DOMContentLoaded', function() {
        // Silent initialization
    });

    // Voice details function that works with voice-main.js
    window.showVoiceDetails = function(voiceId) {
        return new Promise((resolve, reject) => {
            // Check if jQuery is available
            if (typeof $ === 'undefined') {
                reject(new Error('jQuery is not defined'));
                return;
            }

            // Show loading indicator if available
            if (typeof showLoadingIndicator === 'function') {
                showLoadingIndicator();
            }

            // Make AJAX request to get voice details
            $.ajax({
                url: `/voice/${voiceId}/details`,
                method: 'GET',
                success: function(response) {
                    // Get or create modal
                    let $modal = $('#voiceDetailsModal');
                    if ($modal.length === 0) {
                        $('body').append(`
                            <div class="modal fade" id="voiceDetailsModal" tabindex="-1" aria-labelledby="voiceDetailsModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="voiceDetailsModalLabel">Voice Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body" id="voiceDetailsModalContent"></div>
                                    </div>
                                </div>
                            </div>
                        `);
                        $modal = $('#voiceDetailsModal');
                    }

                    // Update modal content
                    $('#voiceDetailsModalContent').html(response);

                    // Initialize Bootstrap modal
                    const modal = new bootstrap.Modal($modal[0]);
                    modal.show();

                    // Hide loading indicator if available
                    if (typeof hideLoadingIndicator === 'function') {
                        hideLoadingIndicator();
                    }

                    // Resolve the promise
                    resolve(modal);
                },
                error: function(xhr) {
                    // Hide loading indicator if available
                    if (typeof hideLoadingIndicator === 'function') {
                        hideLoadingIndicator();
                    }

                    // Show error message
                    alert('Failed to load voice details. Please try again.');

                    // Reject the promise
                    reject(new Error('Failed to load voice details'));
                }
            });
        });
    };

    // Make the function globally available for backward compatibility
    if (typeof window !== 'undefined') {
        window.showVoiceDetails = window.showVoiceDetails;
    }
})();
