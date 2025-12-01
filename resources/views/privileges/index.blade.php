@extends('layouts.app') {{-- Or your main layout file --}}

@section('styles')
<style>
    .role-card {
        cursor: pointer;
        transition: all 0.2s;
    }

    .role-card:hover,
    .role-card.active {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: var(--bs-primary);
        /* Ensure --bs-primary is defined or use a specific color */
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Manage Privileges</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Privileges</li>
    </ol>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-shield-alt me-1"></i>
            Select a Role to Manage Privileges
        </div>
        <div class="card-body">
            @if($roles->isEmpty())
            <p>No roles found. Please add roles first.</p>
            @else
            <div class="row">
                @foreach($roles as $role)
                <div class="col-md-4 col-lg-3 mb-3">
                    <div class="card role-card h-100" data-role-id="{{ $role->id }}" data-role-name="{{ $role->name }}">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <h5 class="card-title">{{ $role->name }}</h5>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <div class="card mb-4" id="privileges-section" style="display: none;">
        <div class="card-header">
            <i class="fas fa-list-check me-1"></i>
            Privileges for <strong id="selected-role-name"></strong>
        </div>
        <div class="card-body">
            <form id="privileges-form" action="{{ route('privileges.storeOrUpdate') }}" method="POST">
                @csrf
                <input type="hidden" name="role_id" id="role_id_input">
                <div class="row">
                    @foreach($modules as $module)
                    <div class="col-md-12 mb-3">
                        <h5>{{ ucfirst(str_replace('_', ' ', $module)) }}</h5>
                        <div class="row">
                            @foreach($permissions as $permKey => $permName)
                            <div class="col-md-3 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="privileges[]"
                                        value="{{ $module }}:{{ $permKey }}"
                                        id="perm_{{ $module }}_{{ $permKey }}">
                                    <label class="form-check-label" for="perm_{{ $module }}_{{ $permKey }}">
                                        {{ $permName }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @if(!$loop->last)
                    <hr class="my-2">
                    @endif
                    @endforeach
                </div>
                @if(!$roles->isEmpty())
                <button type="submit" class="btn btn-primary mt-3">
                    <i class="fas fa-save me-1"></i> Save Privileges
                </button>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleCards = document.querySelectorAll('.role-card');
        const privilegesSection = document.getElementById('privileges-section');
        const selectedRoleNameSpan = document.getElementById('selected-role-name');
        const roleIdInput = document.getElementById('role_id_input');
        const privilegeCheckboxes = document.querySelectorAll('input[name="privileges[]"]');

        // Function to reset all checkboxes
        function resetCheckboxes() {
            privilegeCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
        }

        // Function to load privileges for a role
        async function loadRolePrivileges(roleId) {
            try {
                const response = await fetch(`/api/roles/${roleId}/privileges`);
                if (!response.ok) {
                    throw new Error('Failed to load privileges');
                }
                const privileges = await response.json();

                resetCheckboxes();

                privileges.forEach(privilege => {
                    const checkbox = document.getElementById(`perm_${privilege.module}_${privilege.permission}`);
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                });

                privilegesSection.style.display = 'block';
            } catch (error) {
                // Silent error handling - privileges section won't show if there's an error
            }
        }

        if (roleCards.length > 0) {
            roleCards.forEach(card => {
                card.addEventListener('click', function() {
                    const roleId = this.dataset.roleId;
                    const roleName = this.dataset.roleName;

                    // Update UI
                    roleCards.forEach(rc => rc.classList.remove('active'));
                    this.classList.add('active');
                    selectedRoleNameSpan.textContent = roleName;
                    roleIdInput.value = roleId;

                    // Load privileges
                    loadRolePrivileges(roleId);
                });
            });
        }
    });
</script>
@endpush
