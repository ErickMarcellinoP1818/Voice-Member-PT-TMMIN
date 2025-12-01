@extends('layouts.app')

@section('title', 'Manage User Roles')

@section('content')
<h1 class="mt-4 d-flex justify-content-between align-items-center">
    Manage User Roles
    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
        <i class="fas fa-cogs me-1"></i> Manage Roles
    </a>
</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">User Role Management</li>
</ol>

<!-- @if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif -->

<!-- Search and Filter Section -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <i class="fas fa-filter me-1"></i>
        Search & Filter
        <button class="btn btn-sm btn-link float-end" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
            <i class="fas fa-chevron-down"></i>
        </button>
    </div>
    <div class="collapse" id="filterCollapse">
        <div class="card-body">
            <form id="filterForm" method="get">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search User</label>
                        <input type="text" class="form-control" id="search" name="search" placeholder="Name or Email" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="role" class="form-label">Filter by Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="">All Roles</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="department" class="form-label">Filter by Department</label>
                        <select class="form-select" id="department" name="department">
                            <option value="">All Departments</option>
                            @php
                            $departments = $users->pluck('departemen')->filter()->unique();
                            @endphp
                            @foreach($departments as $department)
                            <option value="{{ $department }}" {{ request('department') == $department ? 'selected' : '' }}>
                                {{ $department }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i> Apply Filters
                    </button>
                    <a href="{{ route('users.roles') }}" class="btn btn-secondary">
                        <i class="fas fa-undo me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form for batch updates -->
<form action="{{ route('users.roles.batch') }}" method="POST" id="batchRoleForm">
    @csrf
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-table me-1"></i>
                User Role Assignments
            </div>
            <div>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-save me-1"></i> Save All Changes
                </button>
            </div>
        </div>
        <div class="card-body">
            <table id="userRolesDataTable" class="table table-striped table-bordered" width="100%">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Name</th>
                        <th width="20%">Jabatan</th>
                        <th width="20%">No.Reg</th>
                        <th width="15%">Department</th>
                        <th width="15%">Current Role</th>
                        <th width="15%">Assign Role</th>
                        <th width="10%">Actions</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Jabatan</th>
                        <th>No.Reg</th>
                        <th>Department</th>
                        <th>Current Role</th>
                        <th>Assign Role</th>
                        <th>Actions</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->jabatan }}</td>
                        <td>{{ $user->noreg }}</td>
                        <td>{{ $user->departemen ?: 'N/A' }}</td>
                        <td>
                            <span class="badge bg-{{ $user->role?->name === 'Super Admin' ? 'danger' : ($user->role?->name === 'Admin' ? 'warning' : 'info') }}">
                                {{ $user->role?->name ?: 'No Role' }}
                            </span>
                        </td>
                        <td>
                            <select name="user_roles[{{ $user->id }}]" class="form-select form-select-sm role-select" data-original-role="{{ $user->role_id }}">
                                <option value="">-- Select Role --</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                                @endforeach
                            </select>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-primary btn-sm save-single-role" data-user-id="{{ $user->id }}">
                                <i class="fas fa-save"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No users found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTable with more advanced configuration
        const roleTable = new simpleDatatables.DataTable('#userRolesDataTable', {
            perPage: 10,
            perPageSelect: [5, 10, 25, 50, 100],
            columns: [{
                    select: 0,
                    sort: true
                }, // Number column
                {
                    select: 5,
                    sort: false
                }, // Assign Role column - disable sorting (contains select)
                {
                    select: 6,
                    sort: false
                } // Actions column - disable sorting (contains button)
            ],
            labels: {
                placeholder: "Search users...",
                perPage: "{select} users per page",
                noRows: "No users found",
                info: "Showing {start} to {end} of {rows} users"
            }
        });

        // Fix for batch form submission with DataTables
        document.getElementById('batchRoleForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Create a temporary array to store all role selections
            const roleSelections = [];

            // Get all selects including those that are not in the current DOM (on other pages)
            document.querySelectorAll('.role-select').forEach(select => {
                const userId = select.name.match(/user_roles\[(\d+)\]/)[1];
                const roleId = select.value;

                // Only include if the value is different from the original and not empty
                const originalValue = select.dataset.originalRole || '';
                if (roleId !== originalValue && roleId !== '') {
                    roleSelections.push({
                        userId: userId,
                        roleId: roleId
                    });
                }
            });

            // If no changes, alert the user
            if (roleSelections.length === 0) {
                alert('No role changes detected to save.');
                return;
            }

            // Create a hidden form to submit all selected roles
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = this.action;
            form.style.display = 'none';

            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;
            form.appendChild(csrfInput);

            // Add all role selections
            roleSelections.forEach(item => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `user_roles[${item.userId}]`;
                input.value = item.roleId;
                form.appendChild(input);
            });

            // Append form to body and submit
            document.body.appendChild(form);
            form.submit();
        });

        // Add custom search functionality tied to the filter form
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get the form values
            const searchTerm = document.getElementById('search').value;
            const roleFilter = document.getElementById('role').value;
            const deptFilter = document.getElementById('department').value;

            // Build query string
            const url = new URL(window.location);
            url.searchParams.set('search', searchTerm);
            url.searchParams.set('role', roleFilter);
            url.searchParams.set('department', deptFilter);
            window.location.href = url.toString();
        });

        // Highlight changed selections
        document.querySelectorAll('.role-select').forEach(select => {
            select.addEventListener('change', function() {
                const originalValue = this.dataset.originalRole;
                if (this.value !== originalValue) {
                    this.classList.add('bg-warning', 'bg-opacity-25');
                } else {
                    this.classList.remove('bg-warning', 'bg-opacity-25');
                }
            });
        });

        // Handle single role save buttons
        document.querySelectorAll('.save-single-role').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.dataset.userId;
                const roleSelect = document.querySelector(`select[name="user_roles[${userId}]"]`);

                if (roleSelect && roleSelect.value) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/users/${userId}/role`;
                    form.style.display = 'none';

                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;

                    const roleInput = document.createElement('input');
                    roleInput.type = 'hidden';
                    roleInput.name = 'role_id';
                    roleInput.value = roleSelect.value;

                    form.appendChild(csrfInput);
                    form.appendChild(roleInput);
                    document.body.appendChild(form);
                    form.submit();
                } else {
                    alert('Please select a role first');
                }
            });
        });
    });
</script>
@endsection

@section('styles')
<style>
    /* Badge styling */
    .badge {
        font-size: 85%;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
    }

    .badge.bg-warning {
        background-color: #fd7e14 !important;
        color: white;
    }

    .badge.bg-info {
        background-color: #0dcaf0 !important;
        color: white;
    }

    /* Selected field highlighting */
    .role-select.bg-warning {
        background-color: #fff3cd !important;
    }

    /* DataTable styling */
    .dataTable-wrapper .dataTable-container {
        border: none;
    }

    .dataTable-table>tbody>tr>td,
    .dataTable-table>thead>tr>th {
        vertical-align: middle;
        padding: 0.5rem;
    }

    /* Make select elements same height */
    .form-select-sm {
        min-height: 31px;
    }

    /* Action buttons styling */
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endsection