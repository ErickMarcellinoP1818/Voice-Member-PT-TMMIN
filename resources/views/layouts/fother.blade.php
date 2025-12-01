<!-- Load jQuery FIRST before any other scripts that depend on it -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="{{ asset('js/scripts.js') }}"></script>
{{-- Removed conflicting Chart.js 2.8.0 - using modern version in dashboard instead --}}
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script> --}}

<!-- Load dark mode FIRST to apply theme before other components load -->
<script src="{{ asset('js/dark-mode.js') }}"></script>

<!-- Load toggle utilities AFTER dark mode -->
<script src="{{ asset('js/toggle-utils.js') }}"></script>

{{-- Remove conflicting dashboard-area-charts.js to prevent canvas reuse errors --}}
{{-- <script src="{{ asset('js/dashboard-area-charts.js') }}"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<!-- Load voice-related scripts AFTER jQuery and utilities -->
<script src="{{ asset('js/voice-main.js') }}"></script>
<script src="{{ asset('js/voice-progress.js') }}"></script>
<script src="{{ asset('js/details.js') }}"></script>

{{-- Removed conflicting dashboard-area-chart.js to prevent race conditions --}}
{{-- Dashboard charts are now initialized inline in dashboard.blade.php --}}

<script>
    $(document).ready(function() {
        $('.status-btn').on('click', function() {
            const id = $(this).data('id');
            const status = $(this).data('status');

            $.ajax({
                url: `/categories/${id}/status`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: status
                },
                success: function(response) {
                    // Instead of page reload, update status dynamically
                    if (response.success) {
                        // Update the status display
                        updateStatusDisplay(response.status);
                        showSuccessMessage(response.message || 'Status updated successfully');
                    } else {
                        showErrorMessage(response.message || 'Failed to update status');
                    }
                },
                error: function(xhr) {
                    alert('Gagal update status.');
                }
            });
        });
    });

    // Helper function to update status display
    function updateStatusDisplay(status) {
        // Update any status indicators on the page
        $('.status-indicator').each(function() {
            $(this).text(status);
        });
    }

    // Helper function to show success messages
    function showSuccessMessage(message) {
        // Create and show a success alert
        const alertDiv = $(`
            <div class="alert alert-success alert-dismissible fade show">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        // Insert at the top of the main content
        const mainContent = $('#main-content, .container-fluid, main').first();
        if (mainContent.length) {
            mainContent.prepend(alertDiv);
        } else {
            $('body').prepend(alertDiv);
        }

        // Auto-dismiss after 3 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }

    // Helper function to show error messages
    function showErrorMessage(message) {
        // Create and show an error alert
        const alertDiv = $(`
            <div class="alert alert-danger alert-dismissible fade show">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        // Insert at the top of the main content
        const mainContent = $('#main-content, .container-fluid, main').first();
        if (mainContent.length) {
            mainContent.prepend(alertDiv);
        } else {
            $('body').prepend(alertDiv);
        }

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
</script>

@yield('scripts')
</body>

</html>
