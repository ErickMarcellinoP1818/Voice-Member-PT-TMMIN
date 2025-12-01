@extends('layouts.app')

@section('title', 'Role Management')

@section('content')
<!-- Header Section -->
<h1 class="mt-4">Role Management</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Roles</li>
</ol>

<!-- Control Section -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row justify-content-between">
            <div class="col-md-6">
                <h5 class="card-title">Role Data</h5>
                <p class="card-text">Manage system roles</p>
            </div>
            <div class="col-md-6 text-end">
                <button type="button" class="btn btn-primary" id="btnAddRole">
                    <i class="fas fa-plus me-1"></i> Add Role
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Roles List
    </div>
    <div class="card-body">
        <table id="roleTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $index => $role)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $role->name }}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning btn-edit"
                            data-id="{{ $role->id }}"
                            data-name="{{ $role->name }}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger btn-delete"
                            data-id="{{ $role->id }}"
                            data-name="{{ $role->name }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">No roles found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Form Modal -->
<div class="modal fade" id="roleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Role Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="roleForm" method="post">
                @csrf
                <input type="hidden" id="role_id" name="role_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Role Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the role <strong id="deleteRoleName"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('roleForm');
        const modalRole = new bootstrap.Modal(document.getElementById('roleModal'));
        const modalDelete = new bootstrap.Modal(document.getElementById('deleteModal'));
        let currentRoleId = null;

        // Initialize DataTable if the library is available
        if (typeof simpleDatatables !== 'undefined') {
            const dataTable = new simpleDatatables.DataTable("#roleTable");
        }

        // Event Listeners
        document.getElementById('btnAddRole').addEventListener('click', showAddModal);

        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => editRole(btn.dataset.id, btn.dataset.name));
        });

        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', () => confirmDelete(btn.dataset.id, btn.dataset.name));
        });

        form.addEventListener('submit', handleSubmit);

        // Functions
        function showAddModal() {
            resetForm();
            document.getElementById('modalTitle').textContent = 'Add Role';
            currentRoleId = null;
            modalRole.show();
        }

        function editRole(id, name) {
            resetForm();
            document.getElementById('modalTitle').textContent = 'Edit Role';
            document.getElementById('role_id').value = id;
            document.getElementById('name').value = name;
            currentRoleId = id;
            modalRole.show();
        }

        function confirmDelete(id, name) {
            document.getElementById('deleteRoleName').textContent = name;
            document.getElementById('confirmDelete').onclick = () => deleteRole(id);
            modalDelete.show();
        }

        async function handleSubmit(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const url = currentRoleId ?
                `{{ url('roles') }}/${currentRoleId}` :
                "{{ url('roles') }}"; // Fixed URL for store

            try {
                if (currentRoleId) {
                    formData.append('_method', 'PUT');
                }

                const response = await fetch(url, {
                    method: 'POST', // Always use POST with _method for PUT
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (response.ok) {
                    // Instead of page reload, update the table content via AJAX
                    const result = await response.json();
                    if (result.success) {
                        // Refresh the roles table without page reload
                        await refreshRolesTable();
                        modalRole.hide();
                        showSuccessMessage(result.message || 'Role saved successfully');
                    } else {
                        throw new Error(result.message || 'Failed to save role');
                    }
                } else {
                    const result = await response.json();
                    alert(result.message || 'An error occurred');
                }
            } catch (error) {
                alert('A system error occurred');
            }
        }

        async function deleteRole(id) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            try {
                const response = await fetch(`{{ url('roles') }}/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        _method: 'DELETE'
                    })
                });

                if (response.ok) {
                    // Instead of page reload, refresh the table content
                    await refreshRolesTable();
                    modalDelete.hide();
                    showSuccessMessage('Role deleted successfully');
                } else {
                    const result = await response.json();
                    alert(result.message || 'Failed to delete role');
                }
            } catch (error) {
                alert('A system error occurred');
            } finally {
                modalDelete.hide();
            }
        }

        function resetForm() {
            form.reset();
            document.getElementById('role_id').value = '';
        }

        // Helper function to refresh roles table without page reload
        async function refreshRolesTable() {
            try {
                const response = await fetch(window.location.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                if (response.ok) {
                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Update the table content
                    const newTableBody = doc.querySelector('#roleTable tbody');
                    const currentTableBody = document.querySelector('#roleTable tbody');

                    if (newTableBody && currentTableBody) {
                        currentTableBody.innerHTML = newTableBody.innerHTML;

                        // Re-attach event listeners to new buttons
                        document.querySelectorAll('.btn-edit').forEach(btn => {
                            btn.addEventListener('click', () => editRole(btn.dataset.id, btn.dataset.name));
                        });

                        document.querySelectorAll('.btn-delete').forEach(btn => {
                            btn.addEventListener('click', () => confirmDelete(btn.dataset.id, btn.dataset.name));
                        });
                    }
                }
            } catch (error) {
                // Fallback to page reload if AJAX fails
                window.location.reload();
            }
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
