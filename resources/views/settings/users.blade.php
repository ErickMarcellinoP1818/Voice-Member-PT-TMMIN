@extends('layouts.app')

@section('title', 'User Password Management')

@section('content')
<h1 class="mt-4 d-flex justify-content-between align-items-center">
    User Password Management
    <span class="badge bg-danger">Super Admin Area</span>
</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">User Password Management</li>
</ol>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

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
            <form action="{{ route('user.settings') }}" method="GET" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search User</label>
                        <input type="text" class="form-control" id="search" name="search" placeholder="Name, Email or Noreg" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="role_id" class="form-label">Filter by Role</label>
                        <select class="form-select" id="role_id" name="role_id">
                            <option value="">All Roles</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="department" class="form-label">Filter by Department</label>
                        <select class="form-select" id="department" name="department">
                            <option value="">All Departments</option>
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
                    <a href="{{ route('user.settings') }}" class="btn btn-secondary">
                        <i class="fas fa-undo me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Users List Table -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-table me-1"></i>
            User List
        </div>
        <div class="small text-muted">
            {{ $users->count() }} users found
        </div>
    </div>
    <div class="card-body">
        <table id="usersDataTable" class="table table-striped table-bordered" width="100%">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="20%">Name</th>
                    <th width="15%">Noreg</th>
                    <th width="20%">Jabatan</th>
                    <th width="15%">Department</th>
                    <th width="10%">Role</th>
                    <th width="15%">Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Noreg</th>
                    <th>Jabatan</th>
                    <th>Department</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->noreg ?? '-' }}</td>
                    <td>{{ $user->jabatan}}</td>
                    <td>{{ $user->departemen ?? '-' }}</td>
                    <td>
                        <span class="badge {{
                            $user->role?->name === 'Super Admin' ? 'bg-danger' :
                            ($user->role?->name === 'Admin' ? 'bg-warning' : 'bg-info')
                        }}">
                            {{ $user->role?->name ?? 'No Role' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-primary btn-sm reset-password"
                            data-user-id="{{ $user->id }}">
                            <i class="fas fa-key me-1"></i> Reset Password
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i> No users found matching your criteria
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Password Reset Modal -->
<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="passwordModalLabel">
                    <i class="fas fa-key me-2"></i> Reset User Password
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="passwordResetForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning mb-4">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="mb-1 alert-heading">Important Security Notice</h5>
                                <p class="mb-0">You are changing the password for: <strong id="userName"></strong></p>
                                <p class="mb-0 small text-muted">ID: <span id="userID"></span> | Role: <span id="userRole"></span></p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control" required minlength="6">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Password must be at least 6 characters long</div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="6">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirmation">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirm_action" name="confirm_action" required>
                        <label class="form-check-label fw-bold" for="confirm_action">
                            I confirm I want to reset this user's password
                        </label>
                    </div>

                    <div class="password-strength mt-3 d-none" id="passwordStrength">
                        <label class="form-label">Password Strength:</label>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <ul class="list-unstyled small text-muted mt-2">
                            <li><i class="fas fa-check-circle text-success me-1 d-none" id="length-check"></i><i class="fas fa-times-circle text-danger me-1" id="length-x"></i> At least 6 characters</li>
                            <li><i class="fas fa-check-circle text-success me-1 d-none" id="number-check"></i><i class="fas fa-times-circle text-danger me-1" id="number-x"></i> Contains a number</li>
                            <li><i class="fas fa-check-circle text-success me-1 d-none" id="special-check"></i><i class="fas fa-times-circle text-danger me-1" id="special-x"></i> Contains a special character</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save me-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTable with more advanced configuration
        const userTable = new simpleDatatables.DataTable('#usersDataTable', {
            perPage: 10,
            perPageSelect: [5, 10, 25, 50, 100],
            columns: [{
                    select: 0,
                    sort: true
                }, // ID column
                {
                    select: 5,
                    sort: false
                }, // Role column - disable sorting
                {
                    select: 6,
                    sort: false
                } // Action column - disable sorting
            ],
            labels: {
                placeholder: "Search users...",
                perPage: "{select} users per page",
                noRows: "No users found",
                info: "Showing {start} to {end} of {rows} users"
            }
        });

        // Add custom search functionality tied to the filter form
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            // Form will submit normally, no need to prevent default
        });

        // Handle password reset button click
        document.querySelectorAll('.reset-password').forEach(button => {
            button.addEventListener('click', async function() {
                const userId = this.dataset.userId;

                try {
                    // Show modal
                    const passwordModal = new bootstrap.Modal(document.getElementById('passwordModal'));

                    // Fetch user details via AJAX
                    const response = await fetch(`/users/${userId}/details`);
                    if (response.ok) {
                        const userData = await response.json();

                        // Populate modal with user data
                        document.getElementById('userName').textContent = userData.name;
                        document.getElementById('userID').textContent = userData.id;
                        document.getElementById('userRole').textContent = userData.role || 'No Role';

                        // Setup form submission
                        const form = document.getElementById('passwordResetForm');
                        form.action = `/users/${userId}/password`;

                        // Reset form and show modal
                        form.reset();
                        document.getElementById('confirm_action').checked = false;
                        passwordModal.show();

                        // Reset password strength indicator
                        const passwordStrength = document.getElementById('passwordStrength');
                        const progressBar = passwordStrength.querySelector('.progress-bar');
                        passwordStrength.classList.add('d-none');
                        progressBar.style.width = '0%';
                        progressBar.classList.remove('bg-danger', 'bg-warning', 'bg-success');

                    } else {
                        alert('Failed to load user information. Please try again.');
                    }
                } catch (error) {
                    alert('An error occurred. Please try again.');
                }
            });
        });

        // Password strength meter
        document.getElementById('password').addEventListener('input', function() {
            const passwordStrength = document.getElementById('passwordStrength');
            passwordStrength.classList.remove('d-none');
            const progressBar = passwordStrength.querySelector('.progress-bar');

            const password = this.value;
            let strength = 0;

            // Length check
            if (password.length >= 6) {
                strength += 25;
                document.getElementById('length-check').classList.remove('d-none');
                document.getElementById('length-x').classList.add('d-none');
            } else {
                document.getElementById('length-check').classList.add('d-none');
                document.getElementById('length-x').classList.remove('d-none');
            }

            // Number check
            if (/\d/.test(password)) {
                strength += 25;
                document.getElementById('number-check').classList.remove('d-none');
                document.getElementById('number-x').classList.add('d-none');
            } else {
                document.getElementById('number-check').classList.add('d-none');
                document.getElementById('number-x').classList.remove('d-none');
            }

            // Special character check
            if (/[^A-Za-z0-9]/.test(password)) {
                strength += 25;
                document.getElementById('special-check').classList.remove('d-none');
                document.getElementById('special-x').classList.add('d-none');
            } else {
                document.getElementById('special-check').classList.add('d-none');
                document.getElementById('special-x').classList.remove('d-none');
            }

            // Password confirmation match check
            const confirmField = document.getElementById('password_confirmation');
            if (password === confirmField.value && password.length > 0) {
                strength += 25;
                confirmField.classList.add('is-valid');
                confirmField.classList.remove('is-invalid');
            } else if (confirmField.value.length > 0) {
                confirmField.classList.add('is-invalid');
                confirmField.classList.remove('is-valid');
            }

            // Update progress bar
            progressBar.style.width = `${strength}%`;
            progressBar.setAttribute('aria-valuenow', strength);

            // Update colors
            progressBar.classList.remove('bg-danger', 'bg-warning', 'bg-success');
            if (strength < 50) {
                progressBar.classList.add('bg-danger');
            } else if (strength < 75) {
                progressBar.classList.add('bg-warning');
            } else {
                progressBar.classList.add('bg-success');
            }
        });

        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordInput = document.getElementById(targetId);
                const icon = this.querySelector('i');

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });

        // Form validation
        document.getElementById('passwordResetForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirmation').value;

            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }

            // Disable submit button to prevent multiple submissions
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';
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

    /* DataTable styling */
    .dataTable-wrapper .dataTable-container {
        border: none;
    }

    .dataTable-table>tbody>tr>td,
    .dataTable-table>thead>tr>th {
        vertical-align: middle;
        padding: 0.5rem;
    }

    /* Password strength indicator */
    .password-strength .progress {
        height: 8px;
    }

    /* Action buttons styling */
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endsection
