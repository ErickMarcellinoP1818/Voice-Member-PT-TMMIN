/**
 * Enhanced Dashboard Filters
 * Provides real-time filtering, search suggestions, and cascading dropdowns
 */

class DashboardFilters {
    constructor() {
        this.searchTimeout = null;
        this.searchDelay = 300;
        this.isFiltering = false;
        this.filters = new Map();
        this.init();
    }

    /**
     * Initialize the filter system
     */
    init() {
        this.setupSearchSuggestions();
        this.setupCascadingFilters();
        this.setupRealTimeFilters();
        this.setupResetButton();
        this.setupFilterStatusIndicators();

        // Initialize with current filter state
        this.updateFilterStatus();
    }

    /**
     * Setup enhanced search with auto-suggestions
     */
    setupSearchSuggestions() {
        const searchInput = document.getElementById('searchInput');
        const searchSuggestions = document.getElementById('search-suggestions');

        if (!searchInput || !searchSuggestions) return;

        searchInput.addEventListener('input', (e) => {
            clearTimeout(this.searchTimeout);
            const query = e.target.value.trim();

            if (query.length >= 2) {
                this.searchTimeout = setTimeout(() => {
                    this.fetchSearchSuggestions(query);
                }, this.searchDelay);
            } else {
                this.hideSuggestions();
            }
        });

        // Handle suggestion selection
        searchSuggestions.addEventListener('click', (e) => {
            const suggestion = e.target.closest('.suggestion-item');
            if (suggestion) {
                this.selectSuggestion(suggestion);
            }
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
                this.hideSuggestions();
            }
        });
    }

    /**
     * Fetch search suggestions from server
     */
    async fetchSearchSuggestions(query) {
        try {
            const response = await fetch(`/api/dashboard/search-suggestions?search=${encodeURIComponent(query)}&limit=8`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });

            const result = await response.json();

            if (result.success && result.suggestions.length > 0) {
                this.displaySuggestions(result.suggestions);
            } else {
                this.hideSuggestions();
            }
        } catch (error) {
            this.hideSuggestions();
        }
    }

    /**
     * Display search suggestions
     */
    displaySuggestions(suggestions) {
        const suggestionsContainer = document.getElementById('search-suggestions');

        const suggestionsHtml = suggestions.map(suggestion =>
            <div class="suggestion-item" data-id="" data-name="">
                <div class="suggestion-main">
                    <strong></strong>
                </div>
                <div class="suggestion-hierarchy">
                    <small class="text-muted"></small>
                </div>
            </div>
        ).join('');

        suggestionsContainer.innerHTML = suggestionsHtml;
        suggestionsContainer.style.display = 'block';
    }

    /**
     * Hide search suggestions
     */
    hideSuggestions() {
        const suggestionsContainer = document.getElementById('search-suggestions');
        if (suggestionsContainer) {
            suggestionsContainer.style.display = 'none';
            suggestionsContainer.innerHTML = '';
        }
    }

    /**
     * Select a search suggestion
     */
    selectSuggestion(suggestionElement) {
        const name = suggestionElement.getAttribute('data-name');
        const searchInput = document.getElementById('searchInput');

        searchInput.value = name;
        this.hideSuggestions();

        // Apply filter immediately
        this.applyFilters();
    }

    /**
     * Setup cascading filter dropdowns
     */
    setupCascadingFilters() {
        const divisionSelect = document.querySelector('select[name="divisi"]');
        const departmentSelect = document.querySelector('select[name="departemen"]');
        const sectionSelect = document.querySelector('select[name="seksi"]');
        const lineSelect = document.querySelector('select[name="line"]');
        const groupSelect = document.querySelector('select[name="grp"]');

        if (divisionSelect) {
            divisionSelect.addEventListener('change', () => {
                this.updateCascadingOptions('divisi', divisionSelect.value, [
                    { element: departmentSelect, field: 'departemen' },
                    { element: sectionSelect, field: 'seksi' },
                    { element: lineSelect, field: 'line' },
                    { element: groupSelect, field: 'grp' }
                ]);
            });
        }

        if (departmentSelect) {
            departmentSelect.addEventListener('change', () => {
                this.updateCascadingOptions('departemen', departmentSelect.value, [
                    { element: sectionSelect, field: 'seksi' },
                    { element: lineSelect, field: 'line' },
                    { element: groupSelect, field: 'grp' }
                ]);
            });
        }

        if (sectionSelect) {
            sectionSelect.addEventListener('change', () => {
                this.updateCascadingOptions('seksi', sectionSelect.value, [
                    { element: lineSelect, field: 'line' },
                    { element: groupSelect, field: 'grp' }
                ]);
            });
        }

        if (lineSelect) {
            lineSelect.addEventListener('change', () => {
                this.updateCascadingOptions('line', lineSelect.value, [
                    { element: groupSelect, field: 'grp' }
                ]);
            });
        }
    }

    /**
     * Update cascading dropdown options
     */
    async updateCascadingOptions(parentField, parentValue, childElements) {
        if (!parentValue) {
            // Reset all child elements
            childElements.forEach(({ element }) => {
                if (element) {
                    this.resetSelectOptions(element);
                }
            });
            return;
        }

        try {
            const response = await fetch(`/api/dashboard/cascading-options?parent_field=${encodeURIComponent(parentField)}&parent_value=${encodeURIComponent(parentValue)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });

            const result = await response.json();

            if (result.success) {
                childElements.forEach(({ element, field }) => {
                    if (element && result.options[field]) {
                        this.updateSelectOptions(element, result.options[field]);
                    }
                });
            }
        } catch (error) {
            // Silent error handling - cascading options won't update
        }
    }

    /**
     * Update select element options
     */
    updateSelectOptions(selectElement, options) {
        const currentValue = selectElement.value;

        // Clear existing options except the first one
        selectElement.innerHTML = selectElement.children[0].outerHTML;

        // Add new options
        options.forEach(option => {
            const optionElement = document.createElement('option');
            optionElement.value = option;
            optionElement.textContent = option;
            selectElement.appendChild(optionElement);
        });

        // Restore value if it still exists
        if (options.includes(currentValue)) {
            selectElement.value = currentValue;
        }
    }

    /**
     * Reset select element to default state
     */
    resetSelectOptions(selectElement) {
        const firstOption = selectElement.children[0];
        selectElement.innerHTML = firstOption.outerHTML;
    }

    /**
     * Setup real-time filtering
     */
    setupRealTimeFilters() {
        const form = document.getElementById('dashboardFilters');
        if (!form) return;

        // Add event listeners to all filter inputs
        const filterInputs = form.querySelectorAll('input, select');
        filterInputs.forEach(input => {
            const eventType = input.type === 'search' || input.type === 'text' ? 'input' : 'change';

            input.addEventListener(eventType, () => {
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => {
                    this.applyFilters();
                }, input.type === 'search' || input.type === 'text' ? this.searchDelay : 100);
            });
        });
    }

    /**
     * Apply filters with AJAX
     */
    async applyFilters() {
        if (this.isFiltering) return;

        this.isFiltering = true;
        this.showLoadingState();

        try {
            const formData = new FormData(document.getElementById('dashboardFilters'));
            const params = new URLSearchParams();

            // Build query parameters
            for (let [key, value] of formData.entries()) {
                if (value && value.trim() !== '') {
                    params.append(key, value);
                }
            }

            const response = await fetch(`/api/dashboard/filter-data?${params}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });

            const result = await response.json();

            if (result.success) {
                this.updateDashboardData(result.data);
                this.updateFilterStatus(result.data.appliedFilters, result.data.totalRecords);
                this.showFilterResults(result.data.totalRecords);

                // Update charts if DashboardManager exists
                if (window.dashboardManager && typeof window.dashboardManager.updateCharts === 'function') {
                    window.dashboardManager.updateCharts(result.data);
                }
            } else {
                this.showErrorState();
            }
        } catch (error) {
            this.showErrorState();
        } finally {
            this.isFiltering = false;
            this.hideLoadingState();
        }
    }

    /**
     * Update dashboard data with filtered results
     */
    updateDashboardData(data) {
        // Update cards
        this.updateCards(data);

        // Update month display
        this.updateMonthDisplay();
    }

    /**
     * Update dashboard cards
     */
    updateCards(data) {
        const cards = {
            'issueCount': data.issueCount || 0,
            'followupCount': data.followupCount || 0,
            'closedCount': data.closedCount || 0
        };

        Object.entries(cards).forEach(([id, value]) => {
            const element = document.getElementById(id);
            if (element) {
                // Animate value change
                this.animateValue(element, parseInt(element.textContent) || 0, value, 500);
            }
        });
    }

    /**
     * Animate value changes in cards
     */
    animateValue(element, start, end, duration) {
        const range = end - start;
        const startTime = Date.now();

        const animate = () => {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const current = Math.floor(start + (range * progress));

            element.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        };

        animate();
    }

    /**
     * Update month display
     */
    updateMonthDisplay() {
        const monthInput = document.getElementById('monthFilter');
        const monthDisplay = document.getElementById('selectedMonth');

        if (monthInput && monthDisplay) {
            const date = new Date(monthInput.value + '-01');
            const monthName = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
            monthDisplay.textContent = monthName;
        }
    }

    /**
     * Setup reset button
     */
    setupResetButton() {
        const resetButton = document.getElementById('resetFilters');
        if (!resetButton) return;

        resetButton.addEventListener('click', () => {
            this.resetAllFilters();
        });
    }

    /**
     * Reset all filters
     */
    resetAllFilters() {
        const form = document.getElementById('dashboardFilters');
        if (!form) return;

        // Reset form to default values
        form.reset();

        // Reset month to current month
        const monthInput = document.getElementById('monthFilter');
        if (monthInput) {
            monthInput.value = new Date().toISOString().slice(0, 7);
        }

        // Hide advanced filters
        const advancedFilters = document.getElementById('advanced-filters');
        if (advancedFilters) {
            advancedFilters.classList.remove('show');
        }

        // Update toggle button
        if (window.ToggleUtils) {
            window.ToggleUtils.updateButton(false);
        }

        // Clear search suggestions
        this.hideSuggestions();

        // Apply filters (which will be empty, showing all data)
        this.applyFilters();
    }

    /**
     * Setup filter status indicators
     */
    setupFilterStatusIndicators() {
        this.createFilterStatusBar();
    }

    /**
     * Create filter status bar
     */
    createFilterStatusBar() {
        const filtersContainer = document.querySelector('.filters-container');
        if (!filtersContainer) return;

        const statusBar = document.createElement('div');
        statusBar.id = 'filter-status-bar';
        statusBar.className = 'filter-status-bar mt-2';
        statusBar.style.display = 'none';

        filtersContainer.appendChild(statusBar);
    }

    /**
     * Show filter results information
     */
    showFilterResults(totalRecords) {
        const resultsInfo = document.getElementById('filter-results-info');
        const resultsCount = document.getElementById('results-count');

        if (resultsInfo && resultsCount) {
            resultsCount.textContent = `Showing ${totalRecords} record${totalRecords !== 1 ? 's' : ''}`;
            resultsInfo.style.display = 'block';
        }
    }

    /**
     * Enhanced update filter status with applied filters info
     */
    updateFilterStatus(appliedFilters = null, totalRecords = null) {
        const statusBar = document.getElementById('filter-status-bar');
        const activeFilterTags = document.getElementById('active-filter-tags');

        if (!statusBar) return;

        let filters = appliedFilters || this.getActiveFilters();

        if (filters.length === 0) {
            statusBar.style.display = 'none';
            return;
        }

        if (activeFilterTags) {
            const tagsHtml = filters.map(filter =>
                <span class="filter-tag" data-filter="">
                    <span class="filter-label">:</span>
                    <span class="filter-value"></span>
                    <button type="button" class="filter-remove" title="Remove filter">
                        <i class="fas fa-times"></i>
                    </button>
                </span>
            ).join('');

            activeFilterTags.innerHTML = tagsHtml;

            // Add remove filter event listeners
            activeFilterTags.querySelectorAll('.filter-remove').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const filterType = e.target.closest('.filter-tag').getAttribute('data-filter');
                    this.removeFilterByType(filterType);
                });
            });
        }

        statusBar.style.display = 'block';

        // Show results count if provided
        if (totalRecords !== null) {
            this.showFilterResults(totalRecords);
        }
    }

    /**
     * Remove filter by type
     */
    removeFilterByType(filterType) {
        const form = document.getElementById('dashboardFilters');
        if (!form) return;

        const fieldMapping = {
            'search': 'search',
            'category': 'category_id',
            'progress': 'progress',
            'month': 'month_year',
            'divisi': 'divisi',
            'departemen': 'departemen',
            'seksi': 'seksi',
            'line': 'line',
            'grp': 'grp'
        };

        const fieldName = fieldMapping[filterType];
        if (fieldName) {
            const input = form.querySelector([name=""]);
            if (input) {
                if (input.tagName === 'SELECT') {
                    input.selectedIndex = 0;
                } else if (input.type === 'month') {
                    input.value = new Date().toISOString().slice(0, 7);
                } else {
                    input.value = '';
                }
                this.applyFilters();
            }
        }
    }

    /**
     * Show loading state
     */
    showLoadingState() {
        const filtersContainer = document.querySelector('.filters-container');
        if (filtersContainer) {
            filtersContainer.classList.add('filtering');
        }

        const form = document.getElementById('dashboardFilters');
        if (form) {
            form.classList.add('filtering');
        }
    }

    /**
     * Hide loading state
     */
    hideLoadingState() {
        const filtersContainer = document.querySelector('.filters-container');
        if (filtersContainer) {
            filtersContainer.classList.remove('filtering');
        }

        const form = document.getElementById('dashboardFilters');
        if (form) {
            form.classList.remove('filtering');
        }
    }

    /**
     * Show error state
     */
    showErrorState() {
        this.showFilterError('An error occurred while applying filters. Please try again.');
    }

    /**
     * Show filter error message
     */
    showFilterError(message) {
        const resultsInfo = document.getElementById('filter-results-info');
        if (resultsInfo) {
            resultsInfo.innerHTML =
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            ;
            resultsInfo.style.display = 'block';
        }
    }

    /**
     * Get active filters
     */
    getActiveFilters() {
        const form = document.getElementById('dashboardFilters');
        if (!form) return [];

        const filters = [];
        const formData = new FormData(form);

        for (let [key, value] of formData.entries()) {
            if (value && value.trim() !== '') {
                filters.push({
                    type: key,
                    label: this.getFieldLabel(key),
                    value: value
                });
            }
        }

        return filters;
    }

    /**
     * Get field label for display
     */
    getFieldLabel(fieldName) {
        const labels = {
            'search': 'Search',
            'category_id': 'Category',
            'progress': 'Progress',
            'month_year': 'Month',
            'divisi': 'Division',
            'departemen': 'Department',
            'seksi': 'Section',
            'line': 'Line',
            'grp': 'Group'
        };

        return labels[fieldName] || fieldName;
    }

    /**
     * Get form data as object
     */
    getFormData() {
        const form = document.getElementById('dashboardFilters');
        if (!form) return {};

        const formData = new FormData(form);
        const data = {};

        for (let [key, value] of formData.entries()) {
            if (value && value.trim() !== '') {
                data[key] = value;
            }
        }

        return data;
    }

    /**
     * Format date for display
     */
    formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.dashboardFilters = new DashboardFilters();
});
