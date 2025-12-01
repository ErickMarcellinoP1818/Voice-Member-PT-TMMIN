@extends('layouts.app')

@section('title', 'Categories Management')

@section('content')
<h1 class="mt-4 d-flex justify-content-between align-items-center">
    Categories Management
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
        <i class="fas fa-plus me-1"></i> Create New Category
    </button>
</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Categories</li>
</ol>

<!-- Categories List Table -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-table me-1"></i>
            Categories List
        </div>
    </div>
    <div class="card-body">
        <table id="categoriesTable" class="table table-striped table-bordered" width="100%">
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th width="15%">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr id="category-row-{{ $category->id }}">
                    <td>{{ $category->name }}</td>
                    <td>
                        <div class="d-flex justify-content-around">
                            <button type="button" class="btn btn-primary btn-sm edit-category me-1"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->name }}"
                                data-status="{{ $category->status }}">
                                <i class="fas fa-edit"></i>
                            </button>

                            <div class="btn-group" role="group">
                                <button class="btn btn-sm {{ $category->status == 'aktif' ? 'btn-success' : 'btn-outline-success' }} status-btn"
                                    data-id="{{ $category->id }}" data-status="aktif" title="Set Active">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-sm {{ $category->status == 'non-aktif' ? 'btn-danger' : 'btn-outline-danger' }} status-btn"
                                    data-id="{{ $category->id }}" data-status="non-aktif" title="Set Inactive">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center">No categories found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Include the modals from separate files -->
@include('categories.modals.create')
@include('categories.modals.edit')

<!-- Status Update Toast -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="statusToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header" id="toastHeader">
            <strong class="me-auto" id="toastTitle">Status Update</strong>
            <small>Just now</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastBody">
            Status updated successfully.
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .btn-group .btn {
        border-radius: 4px;
        margin: 0 2px;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Simple DataTable initialization with minimal settings
        new simpleDatatables.DataTable('#categoriesTable', {
            perPage: 10,
            perPageSelect: [5, 10, 25, 50],
            columns: [{
                    select: 1,
                    sort: false
                } // Disable sorting on actions column
            ]
        });

        // Handle status button clicks
        $('.status-btn').on('click', function() {
            const id = $(this).data('id');
            const status = $(this).data('status');
            const button = $(this);
            const buttonGroup = button.closest('.btn-group');

            // Add loading indicator
            button.html('<span class="spinner-border spinner-border-sm"></span>');
            button.prop('disabled', true);

            $.ajax({
                url: `/categories/${id}/status`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    status: status
                },
                success: function(response) {
                    // Update button styles
                    if (status === 'aktif') {
                        buttonGroup.find('[data-status="aktif"]').removeClass('btn-outline-success').addClass('btn-success');
                        buttonGroup.find('[data-status="non-aktif"]').removeClass('btn-danger').addClass('btn-outline-danger');
                        $('#toastHeader').removeClass('bg-danger').addClass('bg-success text-white');
                        $('#toastTitle').text('Activated');
                        $('#toastBody').text('Category activated successfully.').removeClass('text-white').addClass('text-dark');
                    } else {
                        buttonGroup.find('[data-status="aktif"]').removeClass('btn-success').addClass('btn-outline-success');
                        buttonGroup.find('[data-status="non-aktif"]').removeClass('btn-outline-danger').addClass('btn-danger');
                        $('#toastHeader').removeClass('bg-success').addClass('bg-danger text-white');
                        $('#toastTitle').text('Deactivated');
                        $('#toastBody').text('Category deactivated successfully.').removeClass('text-white').addClass('text-dark');
                    }

                    // Restore button content
                    buttonGroup.find('[data-status="aktif"]').html('<i class="fas fa-check"></i>');
                    buttonGroup.find('[data-status="non-aktif"]').html('<i class="fas fa-times"></i>');
                    buttonGroup.find('button').prop('disabled', false);

                    // Show toast
                    const toast = new bootstrap.Toast(document.getElementById('statusToast'));
                    toast.show();
                },
                error: function() {
                    // Restore button and show error
                    button.html(status === 'aktif' ? '<i class="fas fa-check"></i>' : '<i class="fas fa-times"></i>');
                    button.prop('disabled', false);
                    alert('Failed to update status. Please try again.');
                }
            });
        });

        // Edit category button handler
        $('.edit-category').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const status = $(this).data('status');

            $('#edit_id').val(id);
            $('#edit_name').val(name);

            if (status === 'aktif') {
                $('#edit_status_active').prop('checked', true);
            } else {
                $('#edit_status_inactive').prop('checked', true);
            }

            $('#editCategoryModal').modal('show');
        });

        // Create form submission
        $('#createCategoryForm').on('submit', function(e) {
            e.preventDefault();

            const createBtn = $('#create-category-btn');
            const originalBtnHtml = createBtn.html();
            createBtn.html('<span class="spinner-border spinner-border-sm"></span> Saving...').prop('disabled', true);

            $.ajax({
                url: "{{ route('categories.store') }}",
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: $(this).serialize(),
                success: function(result) {
                    // Instead of page reload, update the table content
                    if (result.success) {
                        refreshCategoriesTable();
                        $('#createCategoryModal').modal('hide');
                        showSuccessMessage(result.message || 'Category created successfully');
                    } else {
                        throw new Error(result.message || 'Failed to create category');
                    }
                },
                error: function(xhr) {
                    createBtn.html(originalBtnHtml).prop('disabled', false);

                    if (xhr.status === 422 && xhr.responseJSON) {
                        if (xhr.responseJSON.errors.name) {
                            $('#create_name').addClass('is-invalid');
                            $('#create_name_feedback').text(xhr.responseJSON.errors.name[0]);
                        }
                    } else {
                        alert('Failed to create category. Please try again.');
                    }
                }
            });
        });

        // Edit form submission
        $('#editCategoryForm').on('submit', function(e) {
            e.preventDefault();

            const id = $('#edit_id').val();
            const updateBtn = $('#update-category-btn');
            const originalBtnHtml = updateBtn.html();
            updateBtn.html('<span class="spinner-border spinner-border-sm"></span> Updating...').prop('disabled', true);

            $.ajax({
                url: `/categories/${id}`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: $(this).serialize() + "&_method=PUT",
                success: function(result) {
                    // Instead of page reload, update the table content
                    if (result.success) {
                        refreshCategoriesTable();
                        $('#editCategoryModal').modal('hide');
                        showSuccessMessage(result.message || 'Category updated successfully');
                    } else {
                        throw new Error(result.message || 'Failed to update category');
                    }
                },
                error: function(xhr) {
                    updateBtn.html(originalBtnHtml).prop('disabled', false);

                    if (xhr.status === 422 && xhr.responseJSON) {
                        if (xhr.responseJSON.errors.name) {
                            $('#edit_name').addClass('is-invalid');
                            $('#edit_name_feedback').text(xhr.responseJSON.errors.name[0]);
                        }
                    } else {
                        alert('Failed to update category. Please try again.');
                    }
                }
            });
        });

        // Reset form when modal is closed
        $('#createCategoryModal').on('hidden.bs.modal', function() {
            $('#createCategoryForm')[0].reset();
            $('#create_name').removeClass('is-invalid');
        });

        $('#editCategoryModal').on('hidden.bs.modal', function() {
            $('#edit_name').removeClass('is-invalid');
        });

        // Helper function to refresh categories table without page reload
        function refreshCategoriesTable() {
            $.ajax({
                url: window.location.href,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(html) {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Update the table content
                    const newTableBody = doc.querySelector('#categoriesTable tbody');
                    const currentTableBody = document.querySelector('#categoriesTable tbody');

                    if (newTableBody && currentTableBody) {
                        currentTableBody.innerHTML = newTableBody.innerHTML;
                    }
                },
                error: function() {
                    // Fallback to page reload if AJAX fails
                    location.reload();
                }
            });
        }

        // Helper function to show success messages
        function showSuccessMessage(message) {
            // Create and show a success alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            // Insert at the top of the card body
            const cardBody = document.querySelector('.card-body');
            if (cardBody) {
                cardBody.insertBefore(alertDiv, cardBody.firstChild);

                // Auto-dismiss after 3 seconds
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 3000);
            }
        }
    });
</script>
@endsection
