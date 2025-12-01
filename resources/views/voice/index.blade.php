@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<!-- Removed inline styles, now using external CSS file -->
<link href="{{ asset('css/voice.css') }}" rel="stylesheet">
<link href="{{ asset('css/details.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4 d-flex justify-content-between align-items-center">
        Dashboard
        <a href="{{ route('voice.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Create New Voice
        </a>
    </h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item active">Voice Progress</li>
            <li class="breadcrumb-item">Dashboard</li>
        </ol>
       <button class="btn btn-sm btn-link" type="button"
            data-bs-toggle="collapse" data-bs-target="#filterCollapse"
            aria-expanded="true" aria-controls="filterCollapse"
            id="toggleFilterBtn">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" id="toggleIcon" viewBox="0 0 16 16">
                <!-- SVG path akan diubah via JavaScript -->
                <path id="iconPath" d="M0 8a1 1 0 0 1 1-1h14a1 1 0 1 1 0 2H1a1 1 0 0 1-1-1z"/>
            </svg>
        </button>
    </div>


    @if(session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Admin Filters Section - Only visible to admin users -->
    @if(isset($hasAdminAccess) && $hasAdminAccess)
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-filter me-1"></i>
            Filters
            <!-- <button class="btn btn-sm btn-link float-end" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="true" aria-controls="filterCollapse">
                <i class="fas fa-chevron-down"></i>
            </button> -->
        </div>
        <div class="collapse show" id="filterCollapse">
            <form id="filter-form" action="{{ route('voice.index') }}" method="GET">
            <div class="card-body">
                    <!-- Search Section -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <div class="search-input-wrapper">
                                <div class="input-group">
                                    <input type="text" name="search" id="search" class="form-control"
                                        placeholder="Search by name or employee number..." value="{{ $search ?? '' }}"
                                        autocomplete="off">
                                    <button class="btn btn-primary" type="button" id="search-btn">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                                <div class="search-suggestions" id="search-suggestions"></div>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <button type="button" class="btn btn-outline-secondary btn-sm me-2" id="clear-filters">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            @if(isset($hasAdminAccess) && $hasAdminAccess)
                            <button type="button" class="btn btn-outline-info btn-sm" id="toggle-advanced-filters">
                                <i class="fas fa-filter me-1"></i> Advanced Filters
                            </button>
                            @endif
                            <div class="col-md-3 ms-2 d-flex align-items-center">
                                <input type="month" class="form-control" id="monthFilter" name="month_year"
                                    value="{{ request('month_year') }}" max="{{ now()->format('Y-m') }}">
                            </div>
                        </div>
                        
                    </div>

                    @if(isset($hasAdminAccess) && $hasAdminAccess)
                    <!-- Advanced Filters (Initially Hidden) -->
                    <div id="advanced-filters" class="collapse">
                        <div class="row g-2 mb-3">
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Division</label>
                                <select name="divisi" class="form-select form-select-sm">
                                    <option value="" selected>All</option>
                                    @foreach($divisions as $division)
                                    <option value="{{ $division }}" {{ request('divisi') == $division ? 'selected' : '' }}>
                                        {{ Str::limit($division, 20) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Department</label>
                                <select name="departemen" class="form-select form-select-sm">
                                    <option value="" selected>All</option>
                                    @foreach($departments as $department)
                                    <option value="{{ $department }}" {{ request('departemen') == $department ? 'selected' : '' }}>
                                        {{ Str::limit($department, 20) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Section</label>
                                <select name="seksi" class="form-select form-select-sm">
                                    <option value="" selected>All</option>
                                    @foreach($sections as $section)
                                    <option value="{{ $section }}" {{ request('seksi') == $section ? 'selected' : '' }}>
                                        {{ Str::limit($section, 20) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Line</label>
                                <select name="line" class="form-select form-select-sm">
                                    <option value="" selected>All</option>
                                    @foreach($lines as $line)
                                    <option value="{{ $line }}" {{ request('line') == $line ? 'selected' : '' }}>
                                        {{ Str::limit($line, 20) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Group</label>
                                <select name="grp" class="form-select form-select-sm">
                                    <option value="" selected>All</option>
                                    @foreach($groups as $group)
                                    <option value="{{ $group }}" {{ request('grp') == $group ? 'selected' : '' }}>
                                        {{ Str::limit($group, 20) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="fas fa-filter me-1"></i> Apply
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Results per page dropdown -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <span class="text-muted">
                @if(!isset($hasAdminAccess) || !$hasAdminAccess)
                My Voice Records
                @endif
            </span>
        </div>
        <div class="d-flex align-items-center">
            <label for="per_page" class="me-2">Show:</label>
            <select id="per_page" class="form-select form-select-sm" style="width: auto;" onchange="changePerPage(this.value)">
                <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            </select>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div id="loading-indicator" class="d-none position-fixed top-50 start-50 translate-middle p-3 rounded shadow-lg" style="background-color: var(--card-bg); color: var(--text-primary);">
        <div class="d-flex align-items-center">
            <div class="spinner-border text-primary me-3" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div>Loading data...</div>
        </div>
    </div>

    <!-- Voice Data Card -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Data Progress Seluruh Anggota
        </div>
        <div class="card-body">
            @if(count($data) > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle" id="voiceTable">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>TM Name</th>
                            <th>Total Ide</th>
                            @foreach($categories as $category)
                            <th data-category-id="{{ $category->id }}">{{ $category->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $userItem)
                        <tr data-user-id="{{ $userItem['user']->id_user }}">
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>{{ $userItem['user']->name }}</td>
                            <td>{{ $userItem['user']->totalIde(request('month_year')) }}</td>
                            @foreach($categories as $category)
                            @php
                            $issueCount = $userItem['categoryData'][$category->id]['issue_count'] ?? 0;
                            $followupCount = $userItem['categoryData'][$category->id]['followup_count'] ?? 0;
                            $closedCount = $userItem['categoryData'][$category->id]['closed_count'] ?? 0;
                            @endphp
                            <td data-category-id="{{ $category->id }}">
                                <div role="button"
                                  data-month-year="{{ request('month_year') }}">
                                    <x-voice-folder
                                        :type="'issue'"
                                        :userId="$userItem['user']->id"
                                        :categoryId="$category->id"
                                        :count="$issueCount"
                                        :voices="$voices"
                                        progress="1 || 2"
                                        badgeClass="issue"
                                        label="Issue" />
                                </div>
                                <div role="button"
                                  data-month-year="{{ request('month_year') }}">
                                    <x-voice-folder
                                        type="followup"
                                        :userId="$userItem['user']->id"
                                        :categoryId="$category->id"
                                        :count="$followupCount"
                                        :voices="$voices"
                                        :progress="3"
                                        badgeClass="followup"
                                        label="Follow Up" />
                                </div>
                                <div role="button"
                                    data-month-year="{{ request('month_year') }}">
                                <x-voice-folder
                                    type="closed"
                                    :userId="$userItem['user']->id"
                                    :categoryId="$category->id"
                                    :count="$closedCount"
                                    :voices="$voices"
                                    :progress="4"
                                    badgeClass="close"
                                    label="Closed" />
                                </div>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Controls -->
            <div class="mt-4">
                <div>
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @else
            <div class="alert alert-info">No voice data available.</div>
            @endif
        </div>
    </div>

    <!-- Modal for Voice Details -->
    <div class="modal fade voice-details-modal" id="voiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- When showing voice details in modals or tables -->
@foreach($voices as $voice)
@can('update', $voice)
<!-- Show edit button -->
@endcan

@can('delete', $voice)
<!-- Show delete button -->
@endcan
@endforeach

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {        // Per-page change with AJAX instead of page reload
        function changePerPage(value) {
            // Show loading indicator
            showLoadingIndicator();

            // Create new URL with per_page parameter
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', value);
            url.searchParams.set('page', 1); // Reset to first page

            // Send AJAX request
            $.ajax({
                url: url.toString(),
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(data) {
                    // Update the main content area
                    const newContent = $(data).find('#main-content');
                    if (newContent.length) {
                        $('#main-content').html(newContent.html());

                        // Update URL without page reload
                        window.history.pushState({}, '', url);

                        // Re-initialize components
                        initializeVoiceComponents();
                    } else {
                        // Fallback to page reload if content structure is different
                        window.location.href = url.toString();
                    }
                    hideLoadingIndicator();
                },
                error: function() {
                    hideLoadingIndicator();
                    // Fallback to page reload
                    window.location.href = url.toString();
                }
            });
        }

        // Make changePerPage available globally
        window.changePerPage = changePerPage;
    });


    // button filter
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('toggleFilterBtn');
        const iconPath = document.getElementById('iconPath');
        const filterCollapse = document.getElementById('filterCollapse');

        // Path untuk minus sign
        const minusPath = "M0 8a1 1 0 0 1 1-1h14a1 1 0 1 1 0 2H1a1 1 0 0 1-1-1z";
        // Path untuk plus sign
        const plusPath = "M8 0a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2H9v6a1 1 0 1 1-2 0V9H1a1 1 0 0 1 0-2h6V1a1 1 0 0 1 1-1z";

        // Fungsi untuk mengubah icon
        function updateIcon(isCollapsed) {
            if (isCollapsed) {
                // Collapse ditutup, tampilkan icon plus
                iconPath.setAttribute('d', plusPath);
            } else {
                // Collapse terbuka, tampilkan icon minus
                iconPath.setAttribute('d', minusPath);
            }
        }

        // Tambahkan event listener untuk tombol
        btn.addEventListener('click', function() {
            // Cek status collapsed setelah klik (toggle)
            setTimeout(function() {
                const isCollapsed = !filterCollapse.classList.contains('show');
                updateIcon(isCollapsed);
            }, 150);
        });

        // Set status awal
        if (filterCollapse) {
            const isCollapsed = !filterCollapse.classList.contains('show');
            updateIcon(isCollapsed);

            // Tambahkan event listeners untuk Bootstrap collapse events
            filterCollapse.addEventListener('hidden.bs.collapse', function () {
                updateIcon(true);
            });

            filterCollapse.addEventListener('shown.bs.collapse', function () {
                updateIcon(false);
            });
        }
    });

    $(document).ready(function() {    // Handle apply filters button
    $('.apply-filters-btn').on('click', function(e) {
        e.preventDefault();
        showLoadingIndicator();
        submitFiltersAjax();
    });

    // Handle clear filters button
    $('.clear-filters-btn').on('click', function(e) {
        e.preventDefault();
        // Reset all form fields
        $('#filter-form')[0].reset();
        showLoadingIndicator();
        submitFiltersAjax();
    });

    // Handle search button
    $('.search-btn').on('click', function(e) {
        e.preventDefault();
        showLoadingIndicator();
        submitFiltersAjax();
    });

    // Handle enter key in search input
    $('#search').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            showLoadingIndicator();
            submitFiltersAjax();
        }
    });

    // AJAX form submission function
    function submitFiltersAjax() {
        const form = $('#filter-form');
        const formData = form.serialize();

        // Update URL with new parameters
        const url = new URL(window.location.href);
        const params = new URLSearchParams(formData);
        params.set('page', 1); // Reset to first page
        url.search = params.toString();
        window.history.pushState({}, '', url);

        // Send AJAX request
        $.ajax({
            url: url.toString(),
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(data) {
                // Update the main content area
                const newContent = $(data).find('#main-content');
                if (newContent.length) {
                    $('#main-content').html(newContent.html());

                    // Re-initialize components
                    initializeVoiceComponents();
                } else {
                    // Fallback to page reload if content structure is different
                    window.location.reload();
                }
                hideLoadingIndicator();
            },
            error: function() {
                hideLoadingIndicator();
                // Fallback to normal form submission
                form.submit();
            }
        });
    }
});

function showLoadingIndicator() {
    $('#loading-indicator').removeClass('d-none');
}

function hideLoadingIndicator() {
    $('#loading-indicator').addClass('d-none');
}

// Function to re-initialize voice components after AJAX content update
function initializeVoiceComponents() {
    // Re-initialize filter form
    if (typeof initFilterForm === 'function') {
        initFilterForm();
    }

    // Re-initialize any tooltips
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Re-initialize any other components as needed
}

$(document).ready(function() {
    // Event listener untuk filter bulan
    $('#monthFilter').on('change', function() {
        applyFilters();
    });

    // Fungsi applyFilters yang sudah ada (jika belum ada, buat yang baru)
    function applyFilters() {
        showLoading();
        
        const formData = new FormData(document.getElementById('filter-form'));
        
        // Hapus parameter page untuk reset ke halaman pertama
        formData.delete('page');
        
        // Convert FormData to URLSearchParams
        const searchParams = new URLSearchParams();
        for (let [key, value] of formData) {
            if (value) {
                searchParams.append(key, value);
            }
        }
        
        // Tambahkan parameter per_page
        searchParams.append('per_page', $('#per_page').val());
        
        window.location.href = '{{ route('voice.index') }}?' + searchParams.toString();
    }

    // Fungsi untuk menampilkan loading indicator
    function showLoading() {
        $('#loading-indicator').removeClass('d-none').addClass('d-flex');
    }

    // Fungsi untuk menyembunyikan loading indicator
    function hideLoading() {
        $('#loading-indicator').removeClass('d-flex').addClass('d-none');
    }

    // Event listener untuk tombol clear filters
    $('#clear-filters').on('click', function() {
        // Reset semua filter termasuk month
        $('#search').val('');
        $('#monthFilter').val('');
        $('select[name="divisi"], select[name="departemen"], select[name="seksi"], select[name="line"], select[name="grp"]').val('');
        
        applyFilters();
    });

    // Event listener untuk tombol search
    $('#search-btn').on('click', function() {
        applyFilters();
    });

    // Event listener untuk enter di search input
    $('#search').on('keypress', function(e) {
        if (e.which === 13) {
            applyFilters();
        }
    });

    // Event listener untuk change per page
    function changePerPage(value) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.delete('page'); // Reset ke halaman pertama
        window.location.href = url.toString();
    }

    // Debounce function untuk performance
    let debounceTimer;
    function debounceFilter() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            applyFilters();
        }, 800);
    }

    // Event listener dengan debounce untuk input search
    $('#search').on('input', debounceFilter);

    // Optional: Auto-submit ketika advanced filter berubah
    $('select[name="divisi"], select[name="departemen"], select[name="seksi"], select[name="line"], select[name="grp"]').on('change', function() {
        applyFilters();
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        location.reload();
    });
});

$(document).ready(function() {
    // Event listener untuk filter bulan
    $('#monthFilter').on('change', function() {
        applyFilters();
    });

    // Tambahkan month filter ke dalam clear filters
    $('#clear-filters').on('click', function() {
        $('#monthFilter').val(''); // Reset month filter
        // ... kode clear filter lainnya
        applyFilters();
    });

    // Debounce untuk performance
    let filterTimeout;
    $('#monthFilter').on('change', function() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(function() {
            applyFilters();
        }, 500);
    });
});


</script>
@endsection
