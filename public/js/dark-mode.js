/**
 * Enhanced Dark Mode Controller for Voice Member System
 * Supports both API sync and localStorage for offline functionality
 */

class DarkModeController {
    constructor() {
        this.currentTheme = 'light';
        this.toggleButton = null; // Keep for backward compatibility
        this.toggleButtons = []; // Array to handle multiple toggles
        this.isThemeSwitching = false;
        this.useApi = true; // Try API first, fallback to localStorage
        this.retryCount = 0;
        this.handleToggleChange = null;
        this.init();
    }

    async init() {
        // Load theme from API or localStorage
        await this.loadTheme();

        // Apply the theme
        this.applyTheme(this.currentTheme);

        // Setup toggle button when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                this.setupToggleButton();
            });
        } else {
            this.setupToggleButton();
        }

        // Listen for system theme changes
        this.setupSystemThemeListener();
    }

    async loadTheme() {
        // Try to load from API first, fallback to localStorage
        if (this.useApi) {
            try {
                const response = await fetch('/api/theme');
                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.theme) {
                        this.currentTheme = data.theme;
                        // Also update localStorage for consistency
                        localStorage.setItem('voice-member-theme', this.currentTheme);
                        return;
                    }
                }
            } catch (error) {
                this.useApi = false; // Disable API for this session
            }
        }

        // Fallback to localStorage
        const savedTheme = localStorage.getItem('voice-member-theme');
        if (savedTheme && (savedTheme === 'light' || savedTheme === 'dark')) {
            this.currentTheme = savedTheme;
        } else {
            // Check system preference
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                this.currentTheme = 'dark';
            } else {
                this.currentTheme = 'light';
            }
        }
    }

    async saveTheme() {
        // Always save to localStorage first
        localStorage.setItem('voice-member-theme', this.currentTheme);

        // Try to sync with API if available
        if (this.useApi) {
            try {
                const response = await fetch('/api/theme', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ theme: this.currentTheme })
                });

                if (!response.ok) {
                    throw new Error(`API error: ${response.status}`);
                }
            } catch (error) {
                // Don't disable API permanently for save errors
            }
        }
    }

    applyTheme(theme) {
        this.currentTheme = theme;
        document.documentElement.setAttribute('data-theme', theme);

        // Update toggle button states
        this.updateToggleButtons();

        // Update charts if they exist
        this.updateCharts();

        // Dispatch custom event for other components
        window.dispatchEvent(new CustomEvent('themeChanged', {
            detail: { theme: theme }
        }));
    }

    getCurrentTheme() {
        return this.currentTheme;
    }

    setupSystemThemeListener() {
        // Listen for system theme changes
        if (window.matchMedia) {
            const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            mediaQuery.addEventListener('change', (e) => {
                // Only auto-switch if user hasn't manually set a preference
                if (!localStorage.getItem('voice-member-theme')) {
                    const newTheme = e.matches ? 'dark' : 'light';
                    this.switchTheme(newTheme);
                }
            });
        }
    }

    setupToggleButton() {
        // Find all theme toggle elements
        const toggleSelectors = [
            '#theme-toggle',           // Navbar toggle
            '#theme-toggle-settings',  // Dashboard settings toggle
            '#darkModeToggle'          // Legacy toggle
        ];

        this.toggleButtons = [];

        for (const selector of toggleSelectors) {
            const toggle = document.querySelector(selector);
            if (toggle) {
                this.toggleButtons.push(toggle);
            }
        }

        if (this.toggleButtons.length > 0) {
            // Set the first toggle as the legacy toggleButton for backward compatibility
            this.toggleButton = this.toggleButtons[0];

            this.updateToggleButtons();

            // Add event listeners to all toggles
            this.toggleButtons.forEach((toggle, index) => {
                // Remove any existing event listeners
                const oldHandler = toggle.handleToggleChange;
                if (oldHandler) {
                    toggle.removeEventListener('change', oldHandler);
                }

                // Create new handler
                const handler = (e) => {
                    const newTheme = e.target.checked ? 'dark' : 'light';
                    this.switchTheme(newTheme);
                };

                // Store handler reference for cleanup
                toggle.handleToggleChange = handler;
                toggle.addEventListener('change', handler);
            });
        } else {
            // Retry with exponential backoff (max 3 retries)
            if (!this.retryCount) this.retryCount = 0;
            if (this.retryCount < 3) {
                this.retryCount++;
                setTimeout(() => {
                    this.setupToggleButton();
                }, 500 * this.retryCount);
            }
        }
    }

    updateToggleButton() {
        // Update the first toggle button (for backward compatibility)
        if (this.toggleButton) {
            this.toggleButton.checked = this.currentTheme === 'dark';
        }
    }

    updateToggleButtons() {
        // Update all toggle buttons
        if (this.toggleButtons && this.toggleButtons.length > 0) {
            this.toggleButtons.forEach((toggle) => {
                if (toggle) {
                    toggle.checked = this.currentTheme === 'dark';
                }
            });
        }

        // Also update the legacy single toggle for backward compatibility
        this.updateToggleButton();
    }

    async switchTheme(newTheme = null) {
        if (this.isThemeSwitching) {
            return;
        }

        // Determine new theme
        if (!newTheme) {
            newTheme = this.currentTheme === 'light' ? 'dark' : 'light';
        }

        this.isThemeSwitching = true;

        try {
            // Apply theme changes
            this.applyTheme(newTheme);
            await this.saveTheme();
        } catch (error) {
            // Silent error handling
        } finally {
            // Reset switching flag after a brief delay
            setTimeout(() => {
                this.isThemeSwitching = false;
            }, 100);
        }
    }

    updateCharts() {
        // Update Chart.js charts when theme changes
        if (typeof Chart !== 'undefined') {
            const charts = [];

            // Try different methods to get charts for compatibility
            if (Chart.instances && typeof Chart.instances.forEach === 'function') {
                // Chart.js 2.x style
                Chart.instances.forEach(chart => charts.push(chart));
            } else {
                // Chart.js 3.x+ style - get charts from canvas elements
                document.querySelectorAll('canvas').forEach(canvas => {
                    const chart = Chart.getChart(canvas);
                    if (chart) charts.push(chart);
                });
            }

            charts.forEach(chart => {
                try {
                    const isDark = this.currentTheme === 'dark';
                    const textColor = isDark ? '#ffffff' : '#666666';
                    const gridColor = isDark ? '#4d4d4d' : 'rgba(0, 0, 0, 0.1)';

                    // Update scales colors with safety checks
                    if (chart.options && chart.options.scales) {
                        Object.keys(chart.options.scales).forEach(scaleKey => {
                            const scale = chart.options.scales[scaleKey];
                            if (scale && scale.ticks) {
                                scale.ticks.color = textColor;
                            }
                            if (scale && scale.grid) {
                                scale.grid.color = gridColor;
                            }
                        });
                    }

                    // Update legend colors with safety checks
                    if (chart.options && chart.options.plugins && chart.options.plugins.legend && chart.options.plugins.legend.labels) {
                        chart.options.plugins.legend.labels.color = textColor;
                    }

                    chart.update('none');
                } catch (error) {
                    // Silent error handling for chart updates
                }
            });
        }
    }
}

// Utility function to get status colors from CSS variables
function getStatusColors() {
    const computedStyle = getComputedStyle(document.documentElement);
    return {
        issue: computedStyle.getPropertyValue('--status-issue-color').trim() || '#dc3545',
        followup: computedStyle.getPropertyValue('--status-followup-color').trim() || '#ffc107',
        close: computedStyle.getPropertyValue('--status-close-color').trim() || '#198754'
    };
}

// Initialize dark mode controller
const darkModeController = new DarkModeController();

// Make it globally available
window.DarkMode = darkModeController;

// Listen for theme changes to update components
window.addEventListener('themeChanged', (e) => {
    const theme = e.detail.theme;
    // Silent theme change handling
});

// Utility functions for other scripts to use
window.isDarkMode = () => darkModeController.getCurrentTheme() === 'dark';
window.toggleDarkMode = () => darkModeController.switchTheme();
window.setTheme = (theme) => darkModeController.switchTheme(theme);
window.getStatusColors = getStatusColors;

// Dark Mode Controller loaded successfully
