/**
 * Voice Member Unified JavaScript
 * Consolidated and optimized version of voice functionality
 */

// Add jQuery safety check at the top of the file
(function() {
    // Check if jQuery is available
    const jQueryAvailable = typeof jQuery !== 'undefined';

    // Create a safe version of jQuery
    const $safe = function(selector) {
        if (jQueryAvailable) {
            return jQuery(selector);
        } else {
            // jQuery fallback - provide basic functionality
            return {
                // Simplified jQuery-like functions that won't throw errors
                on: function() { return this; },
                off: function() { return this; },
                click: function() { return this; },
                each: function() { return this; },
                hide: function() { return this; },
                show: function() { return this; },
                modal: function() { return this; },
                length: 0
            };
        }
    };

    // Dark mode integration
    function updateVoiceComponentsForTheme(theme) {
        const isDark = theme === 'dark';

        // Update DataTable styling if it exists
        if (window.voiceDataTable) {
            const tableWrapper = document.querySelector('.dataTables_wrapper');
            if (tableWrapper) {
                if (isDark) {
                    tableWrapper.classList.add('dark-theme');
                } else {
                    tableWrapper.classList.remove('dark-theme');
                }
            }
        }

        // Update folder buttons
        const folderButtons = document.querySelectorAll('.folder-issue, .folder-followup, .folder-completed, .folder-pending');
        folderButtons.forEach(button => {
            if (isDark) {
                button.style.filter = 'brightness(1.3) contrast(1.1)';
            } else {
                button.style.filter = '';
            }
        });

        // Update progress circles
        const progressCircles = document.querySelectorAll('.progress-circle');
        progressCircles.forEach(circle => {
            if (isDark) {
                circle.style.filter = 'brightness(1.2) drop-shadow(0 2px 4px rgba(0, 0, 0, 0.5))';
            } else {
                circle.style.filter = '';
            }
        });

        // Update modal styling
        const modals = document.querySelectorAll('.ui-modal, .voice-details-modal');
        modals.forEach(modal => {
            if (isDark) {
                modal.classList.add('dark-theme');
            } else {
                modal.classList.remove('dark-theme');
            }
        });
    }

    // Listen for theme changes
    window.addEventListener('themeChanged', (e) => {
        updateVoiceComponentsForTheme(e.detail.theme);
    });

    // Apply theme on initial load
    document.addEventListener('DOMContentLoaded', function() {
        if (window.DarkMode) {
            updateVoiceComponentsForTheme(window.DarkMode.getCurrentTheme());
        }
    });

    // Add safety checks for modal initialization
    (function() {
        // Check if necessary libraries are loaded
        const jQueryLoaded = typeof jQuery !== 'undefined';
        const bootstrapLoaded = typeof bootstrap !== 'undefined';

        if (!jQueryLoaded) {
            // jQuery not loaded - some features may not work
        }

        if (!bootstrapLoaded) {
            // Bootstrap not loaded - modals may not work
        }

        // Safe jQuery wrapper already defined earlier

        // Initialize modals safely
        function initVoiceModals() {
            if (!bootstrapLoaded) return;

            // List all modals that need to be initialized
            const modalSelectors = [
                '#categoryModal',
                '#voiceDetailsModal',
                '#confirmDeleteModal',
                '#editVoiceModal'
            ];

            modalSelectors.forEach(selector => {
                const modalEl = document.querySelector(selector);
                if (modalEl && !modalEl._bsModal) {
                    try {
                        // Use more relaxed modal options
                        const modalOptions = {
                            backdrop: true,
                            keyboard: true,
                            focus: true
                        };

                        // Create and store the modal instance
                        modalEl._bsModal = new bootstrap.Modal(modalEl, modalOptions);
                    } catch (error) {
                        // Failed to initialize modal - continue silently
                    }
                }
            });
        }

        // Initialize category view handlers
        function initCategoryViewHandlers() {
            // Find all category view buttons
            const categoryButtons = document.querySelectorAll('.view-category-button');

            categoryButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const categoryId = this.getAttribute('data-category-id');
                    const userId = this.getAttribute('data-user-id');
                    const filterStatus = this.getAttribute('data-status');

                    if (!categoryId) {
                        return;
                    }

                    loadCategoryContent(categoryId, filterStatus, userId);
                });
            });
        }

        // Load category content via AJAX
        function loadCategoryContent(categoryId, status = null, userId = null) {
            // Show loading indicator
            const loadingIndicator = document.getElementById('categoryModalLoading');
            if (loadingIndicator) loadingIndicator.style.display = 'block';

            // Create URL with parameters
            let url = `/voice/category/${categoryId}`;
            const params = [];
            if (status) params.push(`status=${status}`);
            if (userId) params.push(`userId=${userId}`);
            if (params.length > 0) url += `?${params.join('&')}`;

            // Use fetch API for consistency
            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.text();
                })
                .then(html => {
                    // Update modal content
                    const modalContent = document.getElementById('categoryModalContent');
                    if (modalContent) {
                        modalContent.innerHTML = html;

                        // Initialize any JavaScript in the loaded content
                        if (typeof initModalContent === 'function') {
                            initModalContent();
                        }

                        // Hide loading indicator
                        if (loadingIndicator) loadingIndicator.style.display = 'none';

                        // Fire event that content is loaded
                        document.dispatchEvent(new CustomEvent('modal-content-loaded'));

                        // Show modal safely
                        showModal('#categoryModal');
                    }
                })
                .catch(error => {
                    // Hide loading indicator
                    if (loadingIndicator) loadingIndicator.style.display = 'none';

                    // Show error message in modal
                    const modalContent = document.getElementById('categoryModalContent');
                    if (modalContent) {
                        modalContent.innerHTML = `
                            <div class="alert alert-danger">
                                Failed to load category data. Please try again later.
                                <br>
                                <small>Error: ${error.message}</small>
                            </div>
                        `;

                        // Show modal with error
                        showModal('#categoryModal');
                    }
                });
        }

        // DOM ready event
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all voice-related components
            initVoiceModals();
            initCategoryViewHandlers();

            // Any other initializations
            if (typeof initFilterForm === 'function') {
                initFilterForm();
            }

            // Check for and fix common Bootstrap modal issues
            fixBootstrapModalIssues();
        });

        // Fix common Bootstrap modal issues
        function fixBootstrapModalIssues() {
            if (!bootstrapLoaded) return;

            // Fix for modal backdrop not removing
            document.addEventListener('hidden.bs.modal', function(e) {
                // Check if there's a stray backdrop
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop && !document.querySelector('.modal.show')) {
                    backdrop.remove();
                    document.body.classList.remove('modal-open');
                    document.body.style.paddingRight = '';
                }
            });

            // Fix for modals not closing properly
            document.addEventListener('click', function(e) {
                if (e.target.hasAttribute('data-bs-dismiss') &&
                    e.target.getAttribute('data-bs-dismiss') === 'modal') {

                    const modalEl = e.target.closest('.modal');
                    if (modalEl) {
                        hideModal(`#${modalEl.id}`);
                    }
                }
            });
        }
    })();

    // Main initialization function
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTables if present
        initVoiceDataTable();

        // Initialize folder interactions
        initFolderEvents();

        // Initialize filter form
        initFilterForm();

        // Initialize advanced filters toggle
        initAdvancedFiltersToggle();

        // Initialize pagination controls
        initPaginationControls();

        // Initialize lazy loading for images if needed
        lazyLoadImages();

        // Set up event listeners for voice detail buttons
        setupVoiceDetailButtons();
    });

    // DataTables initialization with optimized settings
    function initVoiceDataTable() {
        const voiceTable = document.getElementById('voiceTable');
        if (!voiceTable) return;

        // Use optimal configuration for performance
        const dataTable = new simpleDatatables.DataTable(voiceTable, {
            searchable: false,
            fixedHeight: false,
            paging: false, // Use Laravel's server-side pagination
            perPageSelect: false,
        });

        // Optimize search behavior with debouncing
        if (dataTable.input) {
            const originalSearch = dataTable.input.addEventListener;
            dataTable.input.addEventListener = function(type, listener, ...args) {
                if (type === 'input') {
                    const debouncedListener = debounce(listener, 300);
                    return originalSearch.call(this, type, debouncedListener, ...args);
                }
                return originalSearch.call(this, type, listener, ...args);
            };
        }
    }

    // Initialize all folder interactions efficiently using event delegation
    function initFolderEvents() {
        // Use event delegation instead of individual listeners
        document.addEventListener('click', function(e) {
            // Find the closest folder button if any was clicked
            const folderButton = e.target.closest('.button-bg-issue, .button-bg-followup, .button-bg-closed');
            if (!folderButton) return;

            // Determine folder type
            let folderType;
            if (folderButton.classList.contains('button-bg-issue')) folderType = 'issue';
            else if (folderButton.classList.contains('button-bg-followup')) folderType = 'followup';
            else if (folderButton.classList.contains('button-bg-closed')) folderType = 'closed';

            // Find the row and cell to extract data attributes
            const row = folderButton.closest('tr');
            const cell = folderButton.closest('td');

            if (!row || !cell) return;

            // Get user ID and category ID
            const userId = row.dataset.userId;
            const columnIndex = Array.from(row.children).indexOf(cell);
            const categoryId = document.querySelector(`thead tr th:nth-child(${columnIndex + 1})`).dataset.categoryId;

            // Process the folder click
            handleFolderClick(categoryId, userId, folderType);
        });
    }

    // Handle folder click with AJAX modal
    function handleFolderClick(categoryId, userId, folderType) {
        if (!categoryId || !userId) return;

        // Show loading indicator
        showLoadingIndicator();

        // Load the modal content via AJAX
        fetch(`/voice/ajax/category/${categoryId}/${folderType}/${userId}`)
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error ${response.status}`);
                return response.text();
            })
            .then(html => {
                hideLoadingIndicator();
                showModal(folderType, html);
            })
            .catch(error => {
                hideLoadingIndicator();
                showErrorModal(error.message);
            });
    }

    // Show modal with content
    function showModal(folderType, content) {
        const modal = document.getElementById('voiceModal') || createVoiceModal();
        const modalTitle = modal.querySelector('.modal-title');
        const modalBody = modal.querySelector('.modal-body');

        // Set title and content
        modalTitle.textContent = `${folderType.charAt(0).toUpperCase() + folderType.slice(1)} Details`;
        modalBody.innerHTML = content;

        // Show the modal
        const modalInstance = new bootstrap.Modal(modal);
        modalInstance.show();
    }

    // Create voice modal if it doesn't exist
    function createVoiceModal() {
        const modalHtml = `
        <div class="modal fade voice-details-modal" id="voiceModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Voice Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Content will be loaded here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>`;

        document.body.insertAdjacentHTML('beforeend', modalHtml);
        return document.getElementById('voiceModal');
    }

    // Show error modal
    function showErrorModal(errorMessage) {
        const modal = document.getElementById('voiceModal') || createVoiceModal();
        const modalTitle = modal.querySelector('.modal-title');
        const modalBody = modal.querySelector('.modal-body');

        modalTitle.textContent = 'Error';
        modalBody.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Failed to load content: ${errorMessage}
            </div>
            <button class="btn btn-sm btn-outline-primary" onclick="this.closest('.modal').querySelector('.btn-close').click()">
                <i class="fas fa-times me-2"></i>Close
            </button>
        `;

        const modalInstance = new bootstrap.Modal(modal);
        modalInstance.show();
    }

    // Initialize filter form with AJAX submission instead of page reload
    function initFilterForm() {
        const filterForm = document.getElementById('filter-form');
        if (!filterForm) return;

        // Handle both Apply Filters buttons (search button and apply button)
        const applyFilterBtns = document.querySelectorAll('#search-btn, .btn-success[type="submit"]');
        applyFilterBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                // Use AJAX submission instead of form submit
                submitFilterFormAjax();
            });
        });

        // Clear filters button
        const clearFiltersBtn = document.getElementById('clear-filters');
        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // Reset all select elements to "All"
                const filterSelects = filterForm.querySelectorAll('select');
                filterSelects.forEach(select => {
                    // Find the "All" option (usually the first one with empty value)
                    const allOption = select.querySelector('option[value=""]');
                    if (allOption) {
                        select.value = '';
                        allOption.selected = true;
                    } else {
                        // Fallback to first option
                        select.selectedIndex = 0;
                    }
                });

                // Reset all input elements (search, etc.)
                const filterInputs = filterForm.querySelectorAll('input[type="text"], input[type="search"]');
                filterInputs.forEach(input => input.value = '');

                // Reset advanced filters specifically
                resetAdvancedFiltersToAll();

                // Use AJAX submission instead of form submit
                submitFilterFormAjax(true); // Pass true to indicate this is a reset
            });
        }

        // Fix search button in input group if exists
        const searchBtn = filterForm.querySelector('#search-btn');

        // Add event listener for Enter key on search input
        const searchInput = document.getElementById('search');
        const searchSuggestions = document.getElementById('search-suggestions');
        let suggestionTimeout;
        let currentSuggestionIndex = -1;
        let suggestions = [];

        if (searchInput && searchSuggestions) {
            // Handle input for autocomplete suggestions
            searchInput.addEventListener('input', function(e) {
                const searchValue = e.target.value.trim();

                // Clear previous timeout
                if (suggestionTimeout) {
                    clearTimeout(suggestionTimeout);
                }

                if (searchValue.length >= 2) {
                    // Debounce the search to avoid too many requests
                    suggestionTimeout = setTimeout(() => {
                        fetchSearchSuggestions(searchValue);
                    }, 300);
                } else {
                    hideSuggestions();
                }
            });

            // Handle keyboard navigation for suggestions
            searchInput.addEventListener('keydown', function(e) {
                const suggestionItems = searchSuggestions.querySelectorAll('.suggestion-item');

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentSuggestionIndex = Math.min(currentSuggestionIndex + 1, suggestionItems.length - 1);
                    updateSuggestionSelection(suggestionItems);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentSuggestionIndex = Math.max(currentSuggestionIndex - 1, -1);
                    updateSuggestionSelection(suggestionItems);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (currentSuggestionIndex >= 0 && suggestionItems[currentSuggestionIndex]) {
                        selectSuggestion(suggestions[currentSuggestionIndex]);
                    } else {
                        handleSearchAndUpdateFilters();
                    }
                } else if (e.key === 'Escape') {
                    hideSuggestions();
                    searchInput.blur();
                }
            });

            // Handle focus events
            searchInput.addEventListener('focus', function() {
                const searchValue = searchInput.value.trim();
                if (searchValue.length >= 2 && suggestions.length > 0) {
                    showSuggestions();
                }
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
                    hideSuggestions();
                }
            });

            // Original Enter key handler
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && currentSuggestionIndex === -1) {
                    e.preventDefault();
                    handleSearchAndUpdateFilters();
                }
            });
        }

        // Update search button to handle hierarchy update
        if (searchBtn) {
            searchBtn.addEventListener('click', function(e) {
                e.preventDefault();
                handleSearchAndUpdateFilters();
            });
        }

        // Function to handle search and update filter dropdowns
        function handleSearchAndUpdateFilters() {
            const searchValue = searchInput.value.trim();

            // Add loading state to search button
            const originalText = searchBtn.innerHTML;
            searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Searching...';
            searchBtn.disabled = true;

            if (searchValue) {
                // First, call the API to get user hierarchy
                fetch(`/api/search-user-hierarchy?search=${encodeURIComponent(searchValue)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.users.length > 0) {
                            // If only one user found, update filters with their hierarchy
                            if (data.users.length === 1) {
                                updateFilterDropdowns(data.users[0].hierarchy);
                            } else {
                                // Multiple users found - use the first user's hierarchy
                                updateFilterDropdowns(data.users[0].hierarchy);
                            }
                        }

                        // Always submit the form after API call
                        submitFilterFormAjax();
                    })
                    .catch(error => {
                        // Still submit the form even if API fails
                        submitFilterFormAjax();
                    })
                    .finally(() => {
                        // Restore button state
                        searchBtn.innerHTML = originalText;
                        searchBtn.disabled = false;
                    });
            } else {
                // No search term, just submit the form
                submitFilterForm();
                // Restore button state
                searchBtn.innerHTML = originalText;
                searchBtn.disabled = false;
            }
        }

        // Function to submit the filter form with AJAX
        function submitFilterFormAjax(isReset = false) {
            const filterForm = document.getElementById('filter-form');                if (!filterForm) {
                    return;
                }

            // Show loading indicator
            showLoadingIndicator();

            // Get form data
            const formData = new FormData(filterForm);
            const params = new URLSearchParams();

            // Add form data to params
            for (let [key, value] of formData.entries()) {
                if (value && value.trim() !== '') {
                    params.append(key, value);
                }
            }

            // Always reset to page 1 when applying filters
            params.set('page', 1);

            // Update URL without page reload
            const url = new URL(window.location.href);
            // Clear existing search params and add new ones
            url.search = params.toString();
            window.history.pushState({}, '', url);

            // Send AJAX request to get filtered data
            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text();
            })
            .then(html => {
                // Parse the HTML response
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                // Update the main content area
                const newContent = doc.querySelector('#main-content');
                const currentContent = document.querySelector('#main-content');

                if (newContent && currentContent) {
                    currentContent.innerHTML = newContent.innerHTML;

                    // Re-initialize any JavaScript components that need to be reloaded
                    if (typeof initializeVoiceComponents === 'function') {
                        initializeVoiceComponents();
                    }

                    // Re-initialize filter form for the new content
                    setTimeout(() => {
                        initFilterForm();
                    }, 100);
                } else {
                    // Fallback: submit form normally if AJAX content update fails
                    const filterForm = document.getElementById('filter-form');
                    if (filterForm) {
                        filterForm.submit();
                    }
                }

                hideLoadingIndicator();
            })
            .catch(error => {
                hideLoadingIndicator();

                // Fallback: submit form normally if AJAX fails
                filterForm.submit();
            });
        }

        // Function to submit the filter form (legacy support)
        function submitFilterForm() {
            submitFilterFormAjax();
        }

        // Function to update filter dropdowns with user hierarchy
        function updateFilterDropdowns(hierarchy) {
            // Update division dropdown
            const divisionSelect = document.querySelector('select[name="divisi"]');
            if (divisionSelect && hierarchy.divisi) {
                const divisionOption = Array.from(divisionSelect.options).find(option => option.value === hierarchy.divisi);
                if (divisionOption) {
                    divisionSelect.value = hierarchy.divisi;
                } else {
                    // If value doesn't exist, reset to "All"
                    divisionSelect.value = '';
                }
            }

            // Update department dropdown
            const departmentSelect = document.querySelector('select[name="departemen"]');
            if (departmentSelect && hierarchy.departemen) {
                const departmentOption = Array.from(departmentSelect.options).find(option => option.value === hierarchy.departemen);
                if (departmentOption) {
                    departmentSelect.value = hierarchy.departemen;
                } else {
                    // If value doesn't exist, reset to "All"
                    departmentSelect.value = '';
                }
            }

            // Update section dropdown
            const sectionSelect = document.querySelector('select[name="seksi"]');
            if (sectionSelect && hierarchy.seksi) {
                const sectionOption = Array.from(sectionSelect.options).find(option => option.value === hierarchy.seksi);
                if (sectionOption) {
                    sectionSelect.value = hierarchy.seksi;
                } else {
                    // If value doesn't exist, reset to "All"
                    sectionSelect.value = '';
                }
            }

            // Update line dropdown
            const lineSelect = document.querySelector('select[name="line"]');
            if (lineSelect && hierarchy.line) {
                const lineOption = Array.from(lineSelect.options).find(option => option.value === hierarchy.line);
                if (lineOption) {
                    lineSelect.value = hierarchy.line;
                } else {
                    // If value doesn't exist, reset to "All"
                    lineSelect.value = '';
                }
            }

            // Update group dropdown
            const groupSelect = document.querySelector('select[name="grp"]');
            if (groupSelect && hierarchy.grp) {
                const groupOption = Array.from(groupSelect.options).find(option => option.value === hierarchy.grp);
                if (groupOption) {
                    groupSelect.value = hierarchy.grp;
                } else {
                    // If value doesn't exist, reset to "All"
                    groupSelect.value = '';
                }
            }
        }

        // Autocomplete suggestion functions
        function fetchSearchSuggestions(searchValue) {
            const searchSuggestions = document.getElementById('search-suggestions');

            // Show loading state
            searchSuggestions.innerHTML = `
                <div class="suggestion-loading">
                    <div class="spinner-border spinner-border-sm" role="status"></div>
                    Searching...
                </div>
            `;
            showSuggestions();

            fetch(`/api/search-suggestions?search=${encodeURIComponent(searchValue)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.suggestions.length > 0) {
                        suggestions = data.suggestions;
                        displaySuggestions(data.suggestions);
                    } else {
                        suggestions = [];
                        searchSuggestions.innerHTML = `
                            <div class="suggestion-no-results">
                                No users found matching "${searchValue}"
                            </div>
                        `;
                        showSuggestions();
                    }
                })
                .catch(error => {
                    suggestions = [];
                    hideSuggestions();
                });
        }

        function displaySuggestions(suggestions) {
            const searchSuggestions = document.getElementById('search-suggestions');
            currentSuggestionIndex = -1;

            const suggestionsHtml = suggestions.map((suggestion, index) => `
                <div class="suggestion-item" data-index="${index}">
                    <div class="suggestion-main">${suggestion.display_text}</div>
                    <div class="suggestion-hierarchy">${suggestion.hierarchy_text || 'No organizational hierarchy'}</div>
                </div>
            `).join('');

            searchSuggestions.innerHTML = suggestionsHtml;

            // Add click handlers to suggestion items
            searchSuggestions.querySelectorAll('.suggestion-item').forEach((item, index) => {
                item.addEventListener('click', function() {
                    selectSuggestion(suggestions[index]);
                });
            });

            showSuggestions();
        }

        function selectSuggestion(suggestion) {
            const searchInput = document.getElementById('search');

            // Update search input with just the name (not including noreg in parentheses)
            searchInput.value = suggestion.name;

            // Add visual feedback that selection is processing
            searchInput.classList.add('selected');
            setTimeout(() => {
                searchInput.classList.remove('selected');
            }, 600);

            // Update filter dropdowns with the selected user's hierarchy
            updateFilterDropdowns(suggestion.hierarchy);

            // Hide suggestions
            hideSuggestions();

            // Clear current suggestion index
            currentSuggestionIndex = -1;
            suggestions = [];

            // Show loading indicator immediately
            showLoadingIndicator();

            // Submit the form automatically after a brief delay to show visual feedback
            setTimeout(() => {
                submitFilterFormAjax(); // Use AJAX instead of direct form submission
            }, 100);
        }

        function updateSuggestionSelection(suggestionItems) {
            // Remove active class from all items
            suggestionItems.forEach(item => item.classList.remove('active'));

            // Add active class to current item
            if (currentSuggestionIndex >= 0 && suggestionItems[currentSuggestionIndex]) {
                suggestionItems[currentSuggestionIndex].classList.add('active');
            }
        }

        function showSuggestions() {
            const searchSuggestions = document.getElementById('search-suggestions');
            searchSuggestions.classList.add('show');
        }

        function hideSuggestions() {
            const searchSuggestions = document.getElementById('search-suggestions');
            searchSuggestions.classList.remove('show');
            currentSuggestionIndex = -1;
            suggestions = [];
        }
    }

    // Initialize pagination controls
    function initPaginationControls() {
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href') !== '#' && !this.classList.contains('disabled')) {
                    showLoadingIndicator();
                }
            });
        });
    }

    // Lazy load images (if needed)
    function lazyLoadImages() {
        if ('loading' in HTMLImageElement.prototype) {
            document.querySelectorAll('img[data-src]').forEach(img => {
                img.src = img.dataset.src;
                img.loading = 'lazy';
                img.removeAttribute('data-src');
            });
        } else if ("IntersectionObserver" in window) {
            const imageObserver = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const image = entry.target;
                        image.src = image.dataset.src;
                        image.removeAttribute('data-src');
                        imageObserver.unobserve(image);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => imageObserver.observe(img));
        }
    }

    // Show loading indicator
    function showLoadingIndicator() {
        let loader = document.getElementById('loading-indicator');

        if (!loader) {
            // Create loader if it doesn't exist
            const loaderHtml = `
            <div id="loading-indicator" class="position-fixed top-50 start-50 translate-middle bg-white p-3 rounded shadow-lg">
                <div class="d-flex align-items-center">
                    <div class="spinner-border text-primary me-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div>Loading data...</div>
                </div>
            </div>`;

            document.body.insertAdjacentHTML('beforeend', loaderHtml);
            loader = document.getElementById('loading-indicator');
        }

        loader.classList.remove('d-none');
    }

    // Hide loading indicator
    function hideLoadingIndicator() {
        const loader = document.getElementById('loading-indicator');
        if (loader) loader.classList.add('d-none');
    }

    // Debounce function to limit function calls
    function debounce(func, wait = 300) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    /**
     * Set up event listeners for voice detail buttons
     */
    function setupVoiceDetailButtons() {
        // Use event delegation to handle clicks on view detail buttons
        document.addEventListener('click', function(e) {
            // Check if the clicked element is a view detail button or its child
            const detailButton = e.target.closest('.view-voice-details');

            if (detailButton) {
                e.preventDefault();
                const voiceId = detailButton.getAttribute('data-voice-id');

                if (voiceId) {
                    // Call the details.js function to show the modal with voice details
                    showVoiceDetails(voiceId)
                        .then(() => {
                            if (loadingToast) {
                                loadingToast.hide();
                            }
                        })
                        .catch(error => {
                            showToast('Error', 'Failed to load voice details. Please try again.', 'error');
                        });
                }
            }
        });
    }

    /**
     * Show voice details in a modal
     * @param {number} voiceId - The ID of the voice to show
     * @returns {Promise} - A Promise that resolves when the modal is shown
     */
    function showVoiceDetails(voiceId) {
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
                    const modal = new bootstrap.Modal($modal);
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
    }

    /**
     * Set up voice action buttons based on user permissions
     */
    function setupVoiceActionButtons() {
        // Get current user info from data attributes on body
        const currentUserId = window.currentUserId || $safe('body').data('user-id');
        const isSuperAdmin = window.isSuperAdmin || $safe('body').data('super-admin') === 'true';

        // Apply permissions for Edit buttons
        $safe('.edit-voice-btn').each(function() {
            const voiceUserId = $safe(this).data('voice-user-id');
            // Edit buttons are only enabled for voice creators
            if (voiceUserId !== currentUserId) {
                $safe(this).attr('disabled', 'disabled');
                $safe(this).attr('title', 'You can only edit your own records');
            } else {
                $safe(this).removeAttr('disabled');
                $safe(this).attr('title', 'Edit this record');
            }
        });

        // Apply permissions for Delete buttons
        $safe('.delete-voice-btn').each(function() {
            const voiceUserId = $safe(this).data('voice-user-id');
            // Delete buttons are enabled for super admins and voice creators
            if (!isSuperAdmin && voiceUserId !== currentUserId) {
                $safe(this).attr('disabled', 'disabled');
                $safe(this).attr('title', 'You need super admin rights to delete other users\' records');
            } else {
                $safe(this).removeAttr('disabled');
                $safe(this).attr('title', 'Delete this record');
            }
        });
    }

    // Call this function when the document is ready
    $safe(document).ready(function() {
        setupVoiceActionButtons();
    });

    // Also call it after any AJAX operations that refresh the buttons
    $safe(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.url && (
            settings.url.includes('/voice/category/') ||
            settings.url.includes('/voice/details/')
        )) {
            setupVoiceActionButtons();
        }
    });

    // Initialize advanced filters toggle functionality
    function initAdvancedFiltersToggle() {
        // Use the centralized ToggleUtils
        if (typeof window.ToggleUtils !== 'undefined') {
            if (!window.ToggleUtils.isInitialized()) {
                window.ToggleUtils.init();
            }
            return;
        }

        // Fall back to manual toggle if ToggleUtils isn't available
    }

    // Check if any advanced filters are currently active
    function checkActiveAdvancedFilters() {
        const selects = document.querySelectorAll('#advanced-filters select');
        for (let select of selects) {
            if (select.value && select.value !== '') {
                return true;
            }
        }
        return false;
    }

    // Enhanced reset function to ensure "All" options are properly selected
    function resetAdvancedFiltersToAll() {
        const advancedFilters = document.getElementById('advanced-filters');
        if (!advancedFilters) return;

        // Reset all advanced filter selects to "All" (first option)
        const filterSelects = advancedFilters.querySelectorAll('select');
        filterSelects.forEach(select => {
            // Find the "All" option (usually the first one with empty value)
            const allOption = select.querySelector('option[value=""]');
            if (allOption) {
                select.value = '';
                allOption.selected = true;
            } else {
                // Fallback to first option
                select.selectedIndex = 0;
            }
        });
    }

    // Enhanced update function for select options with proper "All" handling
    function updateSelectOptionsWithAll(selectElement, options) {
        const currentValue = selectElement.value;

        // Always preserve the "All" option as the first option
        const allOption = selectElement.querySelector('option[value=""]');
        const allOptionHTML = allOption ? allOption.outerHTML : '<option value="" selected>All</option>';

        // Clear and rebuild options
        selectElement.innerHTML = allOptionHTML;

        // Add new options
        if (options && options.length > 0) {
            options.forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option;
                optionElement.textContent = option;
                selectElement.appendChild(optionElement);
            });
        }

        // Restore value if it still exists, otherwise default to "All"
        if (options && options.includes(currentValue)) {
            selectElement.value = currentValue;
        } else {
            selectElement.value = '';
        }
    }

    // Function to bind event handlers for voice-related elements
    function bindVoiceEventHandlers() {
        try {
            // Re-bind filter button events
            const filterButtons = document.querySelectorAll('.filter-btn');
            filterButtons.forEach(button => {
                button.removeEventListener('click', handleFilterButtonClick);
                button.addEventListener('click', handleFilterButtonClick);
            });

            // Re-bind pagination events
            const paginationLinks = document.querySelectorAll('.pagination a[data-page]');
            paginationLinks.forEach(link => {
                link.removeEventListener('click', handlePaginationClick);
                link.addEventListener('click', handlePaginationClick);
            });

            // Re-bind per-page selector
            const perPageSelect = document.getElementById('per-page');
            if (perPageSelect) {
                perPageSelect.removeEventListener('change', handlePerPageChange);
                perPageSelect.addEventListener('change', handlePerPageChange);
            }

            // Re-bind search functionality
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.removeEventListener('input', handleSearchInput);
                searchInput.addEventListener('input', handleSearchInput);
            }
        } catch (error) {
            // Silently handle binding errors to avoid console spam
        }
    }

    // Event handler functions
    function handleFilterButtonClick(event) {
        event.preventDefault();
        const button = event.target.closest('.filter-btn');
        if (button) {
            // Add active class and trigger filter
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            submitFilterFormAjax();
        }
    }

    function handlePaginationClick(event) {
        event.preventDefault();
        const link = event.target.closest('a[data-page]');
        if (link) {
            const page = link.getAttribute('data-page');
            if (page) {
                // Update page parameter and submit via AJAX
                const pageInput = document.querySelector('input[name="page"]');
                if (pageInput) {
                    pageInput.value = page;
                    submitFilterFormAjax();
                }
            }
        }
    }

    function handlePerPageChange(event) {
        const select = event.target;
        if (select && typeof changePerPage === 'function') {
            changePerPage(select.value);
        }
    }

    function handleSearchInput(event) {
        // Debounce search input
        if (window.searchTimeout) {
            clearTimeout(window.searchTimeout);
        }
        window.searchTimeout = setTimeout(() => {
            submitFilterFormAjax();
        }, 500);
    }

    // Function to re-initialize JavaScript components after AJAX content updates
    function initializeVoiceComponents() {
        try {
            // Re-initialize tooltips
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }

            // Re-initialize popovers
            if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
                const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
                popoverTriggerList.map(function (popoverTriggerEl) {
                    return new bootstrap.Popover(popoverTriggerEl);
                });
            }

            // Re-initialize any custom components
            if (typeof initVoiceModals === 'function') {
                initVoiceModals();
            }

            // Re-bind click events for any new buttons/links
            bindVoiceEventHandlers();

            // Re-initialize any select2 dropdowns if they exist
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('.select2').select2();
            }
        } catch (error) {
            // Silently handle re-initialization errors
        }
    }

    // Make initializeVoiceComponents globally accessible
    window.initializeVoiceComponents = initializeVoiceComponents;

    // Initialize advanced filters to show "All" as default
    function initializeAdvancedFiltersDefaults() {
        const advancedFilters = document.getElementById('advanced-filters');
        if (!advancedFilters) return;

        // Ensure all advanced filter selects show "All" by default when no URL parameters are set
        const filterSelects = advancedFilters.querySelectorAll('select');
        filterSelects.forEach(select => {
            const selectName = select.getAttribute('name');
            const urlParams = new URLSearchParams(window.location.search);

            // If no URL parameter exists for this filter, ensure "All" is selected
            if (!urlParams.has(selectName) || urlParams.get(selectName) === '') {
                const allOption = select.querySelector('option[value=""]');
                if (allOption) {
                    select.value = '';
                    allOption.selected = true;
                }
            }
        });
    }

    // Call initializeAdvancedFiltersDefaults on page load
    document.addEventListener('DOMContentLoaded', function() {
        initializeAdvancedFiltersDefaults();
    });
})();
