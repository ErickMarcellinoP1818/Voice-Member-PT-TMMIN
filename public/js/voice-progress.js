/**
 * Voice Progress Circle Component
 * Handles the interactive progress circle in voice tables
 */
document.addEventListener('DOMContentLoaded', function() {
    // Initialize progress circles if they exist
    initProgressCircles();

    // Initialize folder button clicks
    initFolderButtons();
});

// Initialize progress circles
function initProgressCircles() {
    // Select all progress quarters
    document.querySelectorAll('.progress-quarter').forEach(function(quarter) {
        quarter.addEventListener('click', handleProgressUpdate);

        // Add tooltip behavior
        quarter.addEventListener('mouseenter', showProgressTooltip);
        quarter.addEventListener('mouseleave', hideProgressTooltip);

        // Add keyboard accessibility
        quarter.setAttribute('tabindex', '0');
        quarter.setAttribute('role', 'button');
        quarter.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                handleProgressUpdate(e);
            }
        });
    });

    // Initialize any progress circle that might be in a dynamically loaded modal
    document.addEventListener('shown.bs.modal', function() {
        document.querySelectorAll('.modal .progress-quarter').forEach(function(quarter) {
            if (!quarter.hasProgressListener) {
                quarter.addEventListener('click', handleProgressUpdate);
                quarter.hasProgressListener = true;

                // Add tooltip behavior
                quarter.addEventListener('mouseenter', showProgressTooltip);
                quarter.addEventListener('mouseleave', hideProgressTooltip);
            }
        });
    });
}

// Show tooltip with progress info
function showProgressTooltip(e) {
    const quarter = e.currentTarget;
    const quarterNum = parseInt(quarter.dataset.quarter);

    // Create tooltip if it doesn't exist
    let tooltip = document.querySelector('.progress-quarter-tooltip');
    if (!tooltip) {
        tooltip = document.createElement('div');
        tooltip.className = 'progress-quarter-tooltip';
        document.body.appendChild(tooltip);
    }

    // Set tooltip content based on quarter
    let tooltipText = '';
    switch(quarterNum) {
        case 1: tooltipText = 'Set as Issue (25%)'; break;
        case 2: tooltipText = 'Set as Root Cause Found (50%)'; break;
        case 3: tooltipText = 'Set as In Progress (75%)'; break;
        case 4: tooltipText = 'Set as Closed (100%)'; break;
    }

    tooltip.textContent = tooltipText;

    // Position tooltip near mouse
    const rect = quarter.getBoundingClientRect();
    tooltip.style.left = (e.clientX + 10) + 'px';
    tooltip.style.top = (e.clientY + 10) + 'px';
    tooltip.style.opacity = '1';
}

// Hide tooltip
function hideProgressTooltip() {
    const tooltip = document.querySelector('.progress-quarter-tooltip');
    if (tooltip) {
        tooltip.style.opacity = '0';
    }
}

// Handle progress quarter clicks
function handleProgressUpdate(e) {
    e.preventDefault();

    // Get references to necessary elements
    const quarter = e.currentTarget;
    const wrapper = quarter.closest('.progress-circle-wrapper');
    const voiceId = wrapper.dataset.voiceId;
    const requestedProgress = parseInt(quarter.dataset.quarter);
    const currentProgress = parseInt(wrapper.querySelector('.current-progress').value);

    // Don't update if progress is already at requested level
    if (requestedProgress === currentProgress) return;

    // Show loading overlay
    const loadingOverlay = wrapper.querySelector('.loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.style.visibility = 'visible';
    }

    // Add visual feedback that we're updating
    quarter.classList.add('updating-progress');

    // Make AJAX request to update progress
    fetch('/voice/update-progress', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            id: voiceId,
            progress: requestedProgress
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the UI to reflect the new progress state
            updateProgressVisual(wrapper, requestedProgress);

            // Show success toast
            showToast('success', `Progress updated to ${getProgressText(requestedProgress)}`);
        } else {
            showToast('danger', 'Failed to update progress: ' + data.message);
        }
    })
    .catch(error => {
        showToast('danger', 'Failed to update progress');
    })
    .finally(() => {
        // Hide loading overlay
        if (loadingOverlay) {
            loadingOverlay.style.visibility = 'hidden';
        }

        // Remove updating animation
        quarter.classList.remove('updating-progress');
    });
}

// Helper function to get progress text based on progress number
function getProgressText(progress) {
    switch(progress) {
        case 1: return "Issue (25%)";
        case 2: return "Root Cause Found (50%)";
        case 3: return "In Progress (75%)";
        case 4: return "Closed (100%)";
        default: return "Unknown";
    }
}

// Initialize folder button clicks
function initFolderButtons() {
    // Use event delegation to handle folder button clicks
    document.addEventListener('click', function(e) {
        const folderButton = e.target.closest('.button-bg-issue, .button-bg-followup, .button-bg-closed');

        if (!folderButton) return;

        // DIRECTLY get attributes from the button - most reliable method
        const userId = folderButton.getAttribute('data-user-id');
        const categoryId = folderButton.getAttribute('data-category-id');
        let folderType = folderButton.getAttribute('data-folder-type');

        // Fallback to class-based type determination if data-folder-type isn't available
        if (!folderType) {
            if (folderButton.classList.contains('button-bg-issue')) folderType = 'issue';
            else if (folderButton.classList.contains('button-bg-followup')) folderType = 'followup';
            else if (folderButton.classList.contains('button-bg-closed')) folderType = 'closed';
        }

        // Validate we have required IDs before proceeding
        if (!userId || !categoryId) {
            alert('Could not determine the required information for this action. Please try again or contact support.');
            return;
        }

        // Show loading indicator
        showLoadingIndicator();

        // Build URL including selected month filter if any
        const urlParams = new URLSearchParams(window.location.search);
        const monthParam = urlParams.get('month_year');
        let ajaxUrl = `/voice/ajax/category/${categoryId}/${folderType}/${userId}`;
        if (monthParam) {
            ajaxUrl += `?month_year=${encodeURIComponent(monthParam)}`;
        }

        // Fetch modal content via AJAX with improved error handling
        fetch(ajaxUrl)
             .then(response => {
                 if (!response.ok) {
                     return response.text().then(text => {
                         throw new Error(`Server returned ${response.status}: ${text || response.statusText}`);
                     });
                 }
                 return response.text();
             })
             .then(html => {
                 // Hide loading indicator
                 hideLoadingIndicator();

                 // Show modal with fetched content
                 showVoiceModal(html);
             })
             .catch(error => {
                 hideLoadingIndicator();

                 // Show more detailed error message
                 const errorMessage = document.createElement('div');
                 errorMessage.innerHTML = `
                     <div class="modal-header bg-danger text-white">
                         <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Error</h5>
                         <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body">
                         <div class="alert alert-danger">
                             <p><strong>Failed to load content:</strong> ${error.message}</p>
                             <p>Please check your network connection and try again.</p>
                             <p class="mt-3">Technical details:</p>
                             <pre class="bg-light p-2 border rounded"><code>${JSON.stringify({
                                 categoryId: categoryId,
                                 userId: userId,
                                 folderType: folderType,
                                 url: ajaxUrl,
                                 timestamp: new Date().toISOString()
                             }, null, 2)}</code></pre>
                         </div>
                         <div class="text-center">
                             <button type="button" class="btn btn-secondary" onclick="closeVoiceModal()">
                                 <i class="fas fa-times me-2"></i> Close
                             </button>
                             <button type="button" class="btn btn-primary" onclick="retryFolderLoad(${categoryId}, '${folderType}', ${userId})">
                                 <i class="fas fa-retry me-2"></i> Retry
                             </button>
                         </div>
                     </div>
                 `;

                 showVoiceModal(errorMessage.innerHTML);
             });
    });
}

// Function to retry loading a folder
function retryFolderLoad(categoryId, folderType, userId) {
    closeVoiceModal();
    handleFolderClick(categoryId, userId, folderType);
}

// Function to close voice modal
function closeVoiceModal() {
    const modal = document.querySelector('.modal.show');
    if (modal) {
        const modalInstance = bootstrap.Modal.getInstance(modal);
        if (modalInstance) {
            modalInstance.hide();
        }
    }
}

// Show loading indicator
function showLoadingIndicator() {
    const loadingIndicator = document.getElementById('loading-indicator');
    if (loadingIndicator) {
        loadingIndicator.classList.remove('d-none');
    }
}

// Hide loading indicator
function hideLoadingIndicator() {
    const loadingIndicator = document.getElementById('loading-indicator');
    if (loadingIndicator) {
        loadingIndicator.classList.add('d-none');
    }
}

// Show voice modal with content
function showVoiceModal(content) {
    const voiceModal = document.getElementById('voiceModal');
    if (!voiceModal) {
        return;
    }

    // Set modal content
    voiceModal.querySelector('.modal-content').innerHTML = content;

    // Initialize and show modal
    try {
        const bsModal = new bootstrap.Modal(voiceModal);
        bsModal.show();
    } catch(error) {
        alert('Error showing modal: ' + error.message);
    }
}

// Helper function to update the visual state of a progress circle
function updateProgressVisual(wrapper, newProgress) {
    // Update the hidden input value
    const progressInput = wrapper.querySelector('.current-progress');
    if (progressInput) {
        progressInput.value = newProgress;
    }

    // Update quarter fills based on new progress
    wrapper.querySelectorAll('.progress-quarter').forEach(quarter => {
        const quarterNum = parseInt(quarter.dataset.quarter);
        const isActive = (quarterNum <= newProgress) || (quarterNum === 4 && newProgress === 4);

        quarter.classList.toggle('active', isActive);

        // Get status colors from CSS variables
        const statusColors = getStatusColors();

        if (quarterNum === 1) {
            quarter.setAttribute('fill', isActive ? statusColors.issue : 'transparent');
        } else if (quarterNum === 2) {
            quarter.setAttribute('fill', isActive ? statusColors.followup : 'transparent');
        } else if (quarterNum === 3) {
            quarter.setAttribute('fill', isActive ? statusColors.followup : 'transparent');
        } else if (quarterNum === 4) {
            quarter.setAttribute('fill', isActive ? statusColors.close : 'transparent');
        }

        // Update stroke - make it more visible when active
        if (isActive) {
            quarter.setAttribute('stroke', '#343a40');
            quarter.setAttribute('stroke-width', '1.5');
        } else {
            quarter.setAttribute('stroke', '#dee2e6');
            quarter.setAttribute('stroke-width', '1');
        }
    });

    // Update progress text
    const progressText = wrapper.querySelector('.progress-text');
    if (progressText) {
        if (newProgress == 1) {
            progressText.innerHTML = '<span class="badge bg-issue">Issue</span>';
        }else if(newProgress == 2){
            progressText.innerHTML = '<span class="badge bg-issue">Root Cause Found</span>';
        } else if (newProgress == 3) {
            progressText.innerHTML = '<span class="badge bg-followup">In Progress</span>';
        } else if (newProgress == 4) {
            progressText.innerHTML = '<span class="badge bg-close">Closed</span>';
        }
    }
}

// Helper function to show toast notifications
function showToast(type, message) {
    if (window.bootstrap && window.bootstrap.Toast) {
        // Create toast element
        const toastEl = document.createElement('div');
        toastEl.className = `toast align-items-center text-white bg-${type} border-0`;
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');

        const toastBody = document.createElement('div');
        toastBody.className = 'd-flex';

        const messageDiv = document.createElement('div');
        messageDiv.className = 'toast-body';
        messageDiv.textContent = message;

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'btn-close btn-close-white me-2 m-auto';
        closeButton.setAttribute('data-bs-dismiss', 'toast');
        closeButton.setAttribute('aria-label', 'Close');

        toastBody.appendChild(messageDiv);
        toastBody.appendChild(closeButton);
        toastEl.appendChild(toastBody);

        // Add to container or create one
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            document.body.appendChild(toastContainer);
        }

        toastContainer.appendChild(toastEl);

        // Initialize and show
        const toast = new bootstrap.Toast(toastEl);
        toast.show();

        // Remove after hidden
        toastEl.addEventListener('hidden.bs.toast', function() {
            toastEl.remove();
        });
    }
}

// Get status colors from CSS variables
function getStatusColors() {
    const computedStyle = getComputedStyle(document.documentElement);
    return {
        issue: computedStyle.getPropertyValue('--status-issue-color').trim() || '#dc3545',
        followup: computedStyle.getPropertyValue('--status-followup-color').trim() || '#ffc107',
        close: computedStyle.getPropertyValue('--status-close-color').trim() || '#198754'
    };
}
