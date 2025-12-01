@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<link href="{{ asset('css/voice.css') }}" rel="stylesheet">
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Member Performance</h1>
    {{-- <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol> --}}

    <!-- Dashboard Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-fixed-bg bg-issue mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title">Issues</div>
                            <h4 id="issueCount">{{ $issueCount ?? 0 }}</h4>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-fixed-bg bg-followup mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title">Follow Up</div>
                            <h4 id="followupCount">{{ $followupCount ?? 0 }}</h4>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-fixed-bg bg-close mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title">Closed</div>
                            <h4 id="closedCount">{{ $closedCount ?? 0 }}</h4>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-fixed-bg bg-info mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title">Categories</div>
                            <h4 id="categoryCount">{{ $categoryCount ?? 0 }}</h4>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-list fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-filter me-1"></i>
            Dashboard Filters
        </div>
        <div class="collapse show" id="filterCollapse">
            <div class="card-body">
                <form id="dashboardFilters" action="{{ route('home') }}" method="GET">
                    <!-- Search Section -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <div class="search-input-wrapper">
                                <div class="input-group">
                                    <input type="text" name="search" id="search" class="form-control"
                                        placeholder="Search by name or employee number..." value="{{ request('search') ?? '' }}"
                                        autocomplete="off">
                                    <button class="btn btn-primary" type="button" id="search-btn">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                                <div class="search-suggestions" id="search-suggestions"></div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <input type="month" class="form-control" id="monthFilter" name="month_year"
                                   value="{{ request('month_year') ?? now()->format('Y-m') }}" max="{{ now()->format('Y-m') }}">
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" id="categoryFilter" name="category_id">
                                <option value="">All Categories</option>
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" id="progressFilter" name="progress">
                                <option value="">All Status</option>
                                <option value="1" {{ request('progress') == '1' ? 'selected' : '' }}>Issue</option>
                                <option value="2" {{ request('progress') == '2' ? 'selected' : '' }}>Root Cause Found</option>
                                <option value="3" {{ request('progress') == '3' ? 'selected' : '' }}>In Progress</option>
                                <option value="4" {{ request('progress') == '4' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="d-grid gap-1">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="resetFilters">
                                    <i class="fas fa-undo me-1"></i> Reset
                                </button>
                                <button type="button" class="btn btn-outline-info btn-sm" id="toggle-advanced-filters">
                                    <i class="fas fa-cog me-1"></i> Advanced
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Advanced Filters (Initially Hidden) -->
                    <div id="advanced-filters" class="collapse">
                        <div class="row g-2 mb-3">
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Division</label>
                                <select name="divisi" class="form-select form-select-sm">
                                    <option value="">All</option>
                                    @if(isset($divisions))
                                        @foreach($divisions as $division)
                                            <option value="{{ $division }}" {{ request('divisi') == $division ? 'selected' : '' }}>
                                                {{ Str::limit($division, 20) }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Department</label>
                                <select name="departemen" class="form-select form-select-sm">
                                    <option value="">All</option>
                                    @if(isset($departments))
                                        @foreach($departments as $department)
                                            <option value="{{ $department }}" {{ request('departemen') == $department ? 'selected' : '' }}>
                                                {{ Str::limit($department, 20) }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Section</label>
                                <select name="seksi" class="form-select form-select-sm">
                                    <option value="">All</option>
                                    @if(isset($sections))
                                        @foreach($sections as $section)
                                            <option value="{{ $section }}" {{ request('seksi') == $section ? 'selected' : '' }}>
                                                {{ Str::limit($section, 20) }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Line</label>
                                <select name="line" class="form-select form-select-sm">
                                    <option value="">All</option>
                                    @if(isset($lines))
                                        @foreach($lines as $line)
                                            <option value="{{ $line }}" {{ request('line') == $line ? 'selected' : '' }}>
                                                {{ Str::limit($line, 20) }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Group</label>
                                <select name="grp" class="form-select form-select-sm">
                                    <option value="">All</option>
                                    @if(isset($groups))
                                        @foreach($groups as $group)
                                            <option value="{{ $group }}" {{ request('grp') == $group ? 'selected' : '' }}>
                                                {{ Str::limit($group, 20) }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="fas fa-filter me-1"></i> Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Member Performance Overview - Full width -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4" style="z-index: 1;">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Member Performance Overview
                    <span id="selectedMonth" class="text-muted">
                        ({{ now()->format('F Y') }})
                    </span>
                </div>
                <div class="card-body" style="height: 400px; position: relative; z-index: 1;">
                    <div id="areaChartLoading" class="text-center" style="display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1100;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="areaChartNoData" class="text-center align-items-center justify-content-center chart-no-data-hidden" style="height: 100%; flex-direction: column; position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 1200; background-color: rgba(255, 255, 255, 0.98);">
                        <i class="fas fa-chart-line text-muted mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-muted">Tidak ada Data Voice Submissions</h5>
                        <p class="text-muted mb-0">Tidak ada voice submissions untuk bulan yang dipilih.</p>
                    </div>
                    <div id="areaChartContainer" style="position: relative; height: 100%; z-index: 1000;">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Podium - Full width -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4" style="z-index: 1;">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Podium
                    <span id="selectedMonth2" class="text-muted">
                        ({{ now()->format('F Y') }})
                    </span>
                </div>
                <div class="card-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs flex-nowrap overflow-auto" id="podiumTabs" role="tablist" style="white-space: nowrap;">
                        @foreach ($listCategory as $index => $item)
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link {{ $index == 0 ? 'active' : '' }}"
                                    id="tab-{{ $item->id }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#content-{{ $item->id }}"
                                    type="button"
                                    role="tab"
                                    aria-controls="content-{{ $item->id }}"
                                    aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                                    @if ($item->name == 'General Member Voice')
                                        GM Voice
                                    @elseif ($item->name == 'Quality Idea')
                                        Q Idea
                                    @else
                                        {{ $item->name }}
                                    @endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="podiumTabsContent" style="padding-top: 44.5px; padding-bottom: 44.5px;">
                        @foreach ($listCategory as $index => $item)
                            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}"
                                id="content-{{ $item->id }}"
                                role="tabpanel"
                                aria-labelledby="tab-{{ $item->id }}">

                                <div class="row align-items-end g-3 podium-grid" style="min-height: 200px;">
                                    @php
                                        // Get podium data for this specific category
                                        $categoryPodium = isset($podiumData[$item->id]) ? $podiumData[$item->id] : [];

                                        // Susun ulang urutan podium jadi 2 - 1 - 3
                                        if (count($categoryPodium) >= 3) {
                                            $orderedPodium = [
                                                $categoryPodium[1], // Rank 2
                                                $categoryPodium[0], // Rank 1
                                                $categoryPodium[2], // Rank 3
                                            ];
                                        } else {
                                            $orderedPodium = $categoryPodium;
                                        }
                                    @endphp

                                    @if(count($orderedPodium) > 0)
                                        @foreach ($orderedPodium as $rank => $user)
                                            @php
                                                // Tetap hitung posisi asli sesuai urutan rank
                                                $position = match(true) {
                                                    $rank === 0 && isset($categoryPodium[1]) => 2,
                                                    $rank === 1 && isset($categoryPodium[0]) => 1,
                                                    $rank === 2 && isset($categoryPodium[2]) => 3,
                                                    default => $rank + 1
                                                };

                                                $height = match($position) {
                                                    1 => 160,
                                                    2 => 120,
                                                    3 => 100,
                                                    default => 80
                                                };

                                                $bgClass = match($position) {
                                                    1 => 'bg-warning text-dark',
                                                    2 => 'bg-secondary text-white',
                                                    3 => 'text-white',
                                                    default => 'bg-info text-white'
                                                };

                                                $customStyle = $position === 3 ? 'background-color: #cd853f;' : '';
                                            @endphp

                                            <div class="col-12 col-sm-4 d-flex flex-column align-items-center">
                                                <div class="fw-bold mb-1 name-container" style="font-size: 0.85rem; width: 100%; overflow: hidden;">
                                                    <span class="scrolling-text">{{ $user['name'] }}</span>
                                                </div>
                                                <div class="d-flex justify-content-center">
                                                    <small class="text-muted">{{ $user['points'] }}</small>
                                                </div>
                                                <div
                                                    class="rounded-top d-flex align-items-center justify-content-center {{ $bgClass }} w-100"
                                                    style="height: {{ $height }}px; {{ $customStyle }}">
                                                    <h4 class="mb-0 fw-bold w-100 text-center" style="line-height: 1;">{{ $position }}</h4>
                                                </div>
                                            </div>

                                        @endforeach
                                    @else
                                        <div class="text-center text-muted">
                                            <i class="fas fa-trophy mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                                            <h5>No Data Available</h5>
                                            <p class="mb-0">No submissions found for this category.</p>
                                        </div>
                                    @endif
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- Secondary Charts Row -->
    <div class="row">
        <!-- Progress Status Chart -->
        <div class="col-xl-6">
            <div class="card mb-4 h-100">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-1"></i>
                    Progress Status Distribution
                </div>
                <div class="card-body" style="height: 350px;">
                    <div style="position: relative; height: 100%;">
                        <canvas id="progressChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Distribution Chart -->
        <div class="col-xl-6">
            <div class="card mb-4 h-100">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Category Distribution
                </div>
                <div class="card-body" style="height: 350px;">
                    <div style="position: relative; height: 100%;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4 h-100 mt-4">
                <div class="card-header">
                    <i class="fas fa-users me-1"></i>
                    User Submission
                </div>
                <div class="card-body">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">User</th>
                                <th class="text-center">Employee No</th>
                                <th class="text-center">Line</th>
                                <th class="text-center">Total Ideas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($userSubmissionCounts as $i => $user)
                                <tr class="user-submission-row">
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td class="text-center">{{ $user->noreg ?? '-' }}</td>
                                    <td>{{ $user->line }}</td>
                                    <td class="text-center">{{ $user->idecount }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3" id="paginationWrapper">
                        <!-- Page buttons will be generated dynamically -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-4 h-100 mt-4">
                <div class="card-header">
                    <i class="fas fa-users me-1"></i>
                    Unsubmitted Users
                </div>
                <div class="card-body">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Users</th>
                                <th class="text-center">Employee No</th>
                                <th class="text-center">Line</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usersNotSubmitted as $i => $user)
                                <tr class="unsubmitted-user-row">
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td class="text-center">{{ $user->noreg ?? '-' }}</td>
                                    <td>{{ $user->line }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">All Members Have Already Submitted</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center align-items-center gap-2 mt-3" id="unsubmittedPaginationWrapper">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Voices Table
    @if(isset($recentVoices) && $recentVoices->count() > 0)
    <div class="card mb-4 mt-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Recent Voice Submissions
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Category</th>
                            <th>Issue</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentVoices as $voice)
                        <tr>
                            <td>{{ $voice->id }}</td>
                            <td>{{ $voice->user->name ?? 'Unknown' }}</td>
                            <td>{{ $voice->category->name ?? 'Unknown' }}</td>
                            <td>{{ Str::limit($voice->issue, 50) }}</td>
                            <td>
                                @switch($voice->progress)
                                    @case(1)
                                        <span class="badge bg-issue">Issue</span>
                                        @break
                                    @case(2)
                                        <span class="badge bg-issue">Root cause found</span>
                                        @break
                                    @case(3)
                                        <span class="badge bg-followup">In Progress</span>
                                        @break
                                    @case(4)
                                        <span class="badge bg-close">Closed</span>
                                        @break
                                @endswitch
                            </td>
                            <td>{{ $voice->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif -->
</div>
@endsection

@section('scripts')
<!-- Safe jQuery initialization pattern -->
<script>
    // Safely check if jQuery is loaded before using it
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof jQuery !== 'undefined') {
            // jQuery is available, use it
            jQuery(document).ready(function($) {
                if (typeof initializeDashboard === 'function') {
                    initializeDashboard();
                }
            });
        } else {
            // Fallback to vanilla JavaScript if jQuery isn't available
            if (typeof initializeDashboard === 'function') {
                initializeDashboard();
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Optimized dashboard configuration
const DASHBOARD_CONFIG = {
    charts: { area: null, progress: null, category: null },
    colors: {
        primary: '#36a2eb',
        gradients: ['#dc3545', '#ffc107', '#3498db', '#28a745'],
        borders: ['#c0392b', '#e67e22', '#2980b9', '#229954']
    },
    endpoints: {
        daily: '/dashboard/daily-data',
        progress: '/dashboard/progress-breakdown',
        category: '/dashboard/category-breakdown',
        cards: '/dashboard/card-data'
    }
};

// Initialize dashboard data
window.dashboardData = {
    dailyData: @json($dailyData ?? ['labels' => [], 'data' => []]),
    categoryData: @json($categoryData ?? ['labels' => [], 'counts' => []]),
    progressData: @json($progressData ?? ['labels' => [], 'counts' => [], 'colors' => []])
};

// Theme-aware color function for charts
function getThemeColors() {
    const isDarkMode = document.documentElement.getAttribute('data-theme') === 'dark';

    if (isDarkMode) {
        return {
            primary: '#4dabf7',
            primaryBg: 'rgba(77, 171, 247, 0.2)',
            text: '#e9ecef',
            textSecondary: '#adb5bd',
            grid: 'rgba(255, 255, 255, 0.1)',
            tooltip: {
                background: 'rgba(33, 37, 41, 0.95)',
                text: '#e9ecef',
                border: '#495057'
            }
        };
    } else {
        return {
            primary: '#0275d8',
            primaryBg: 'rgba(2, 117, 216, 0.2)',
            text: '#292b2c',
            textSecondary: '#858796',
            grid: 'rgba(0, 0, 0, 0.125)',
            tooltip: {
                background: 'rgba(255, 255, 255, 0.9)',
                text: '#858796',
                border: '#dddfeb'
            }
        };
    }
}

// Loading indicator functions
function showLoadingIndicators() {
    // Show any existing loading indicators
    const loadingElements = document.querySelectorAll('#areaChartLoading, .loading-overlay, #loading-indicator');
    loadingElements.forEach(element => {
        if (element) {
            element.style.display = 'block';
            element.classList.remove('d-none');
        }
    });

    // Create and show a general loading indicator if none exists
    let generalLoader = document.getElementById('dashboard-loading-indicator');
    if (!generalLoader) {
        const loaderHtml = `
        <div id="dashboard-loading-indicator" class="position-fixed top-50 start-50 translate-middle p-3 rounded shadow-lg" style="z-index: 9999; background-color: var(--card-bg); color: var(--text-primary);">
            <div class="d-flex align-items-center">
                <div class="spinner-border text-primary me-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div>Updating dashboard...</div>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', loaderHtml);
    } else {
        generalLoader.style.display = 'block';
        generalLoader.classList.remove('d-none');
    }
}

function hideLoadingIndicators() {
    // Hide any existing loading indicators
    const loadingElements = document.querySelectorAll('#areaChartLoading, .loading-overlay, #loading-indicator, #dashboard-loading-indicator');
    loadingElements.forEach(element => {
        if (element) {
            element.style.display = 'none';
            element.classList.add('d-none');
        }
    });
}

function initializeDashboard() {
    destroyExistingCharts();
    initializeAllCharts();
    setupEventListeners();
    updateSelectedMonthDisplay();
    setupThemeChangeListener();
}

// Theme change listener to reinitialize charts
function setupThemeChangeListener() {
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'data-theme') {
                // Small delay to ensure CSS has been applied
                setTimeout(() => {
                    destroyExistingCharts();
                    initializeAllCharts();
                }, 100);
            }
        });
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });
}

function destroyExistingCharts() {
    Object.values(DASHBOARD_CONFIG.charts).forEach(chart => {
        if (chart && typeof chart.destroy === 'function') {
            chart.destroy();
        }
    });
    Object.keys(DASHBOARD_CONFIG.charts).forEach(key => {
        DASHBOARD_CONFIG.charts[key] = null;
    });
}

function initializeAllCharts() {
    const chartInitializers = [
        { id: 'myAreaChart', type: 'area', init: initializeAreaChart },
        { id: 'progressChart', type: 'progress', init: initializeProgressChart },
        { id: 'categoryChart', type: 'category', init: initializeCategoryChart }
    ];

    chartInitializers.forEach(({ id, type, init }) => {
        const canvas = document.getElementById(id);
        if (canvas) {
            try {
                DASHBOARD_CONFIG.charts[type] = init();
            } catch (error) {
                // Chart initialization failed - continue with other charts
            }
        }
    });
}

function initializeAreaChart(skipValidation = false) {
    const canvas = document.getElementById('myAreaChart');
    if (!canvas) return null;

    const { dailyData } = window.dashboardData;

    // Enhanced data validation for chart initialization

    // Skip validation if called from update function (data already validated)
    if (!skipValidation) {
        // Updated validation logic: allow charts with all zeros (valid empty chart)
        // Only show no-data if there's truly no data structure or null/undefined values
        const hasValidData = dailyData &&
                            dailyData.data &&
                            Array.isArray(dailyData.data) &&
                            dailyData.data.length > 0 &&
                            dailyData.data.every(val => val !== null && val !== undefined && !isNaN(Number(val)));

        if (!hasValidData) {
            showNoDataState('area');
            // Return null but don't throw an error - chart can be created later when data is available
            return null;
        }
    }

    // Valid data found, proceed with chart creation
    showChartState('area');

    const ctx = canvas.getContext('2d');
    const colors = getThemeColors();

    // Use the actual date labels from backend instead of "Day X" format
  const formattedLabels = dailyData.labels.map(label => {
        const date = new Date(label);
        return isNaN(date.getTime()) ? label : date.getDate().toString();
    });

    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, colors.primaryBg);
    gradient.addColorStop(0.5, 'rgba(77, 171, 247, 0.1)');
    gradient.addColorStop(1, 'rgba(77, 171, 247, 0.05)');

    return new Chart(ctx, {
        type: 'line',
        data: {
            labels: formattedLabels,
            datasets: [{
                label: "Voice Submissions",
                tension: 0.4,
                backgroundColor: gradient,
                borderColor: colors.primary,
                borderWidth: 3,
                pointRadius: 6,
                pointBackgroundColor: colors.primary,
                pointBorderColor: "#ffffff",
                pointHoverRadius: 8,
                pointBorderWidth: 3,
                data: dailyData.data,
                fill: true,
            }]
        },
        options: getAreaChartOptions()
    });
}

function getAreaChartOptions() {
    const colors = getThemeColors();

    return {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { intersect: false, mode: 'index' },
        scales: {
            x: {
                    type: 'category',
                    grid: { display: true, color: colors.grid, drawBorder: false },
                    ticks: {
                        autoskip: false,
                        color: colors.text,
                        font: { size: 12, weight: '500' },
                        callback: function(value, index, ticks) {
                            return this.getLabelForValue(value);
                        }
                    }
                },
            y: {
                beginAtZero: true,
                min: 0,
                max: function(context) {
                    const data = context.chart.data.datasets[0].data;
                    if (!data || data.length === 0) return 5;
                    const maxValue = Math.max(...data.filter(val => val !== null && val !== undefined && !isNaN(val)));
                    return maxValue === 0 ? 5 : Math.max(5, Math.ceil(maxValue * 1.2));
                },
                ticks: {
                    maxTicksLimit: 6,
                    stepSize: 1,
                    precision: 0,
                    color: colors.text,
                    font: { size: 12, weight: '500' },
                    callback: function(value) {
                        return Number.isInteger(value) && value >= 0 ? value + '' : '';
                    }
                },
                grid: { color: colors.grid, drawBorder: false }
            }
        },
        plugins: {
            legend: {
                display: true, position: 'top', align: 'start',
                labels: { usePointStyle: true, pointStyle: 'circle', font: { size: 14, weight: '600' }, color: colors.text }
            },
            tooltip: {
                backgroundColor: colors.tooltip.background,
                titleColor: colors.tooltip.text,
                bodyColor: colors.tooltip.text,
                borderColor: DASHBOARD_CONFIG.colors.primary,
                borderWidth: 1,
                cornerRadius: 8,
                displayColors: false,
                intersect: false,
                mode: 'index',
                caretPadding: 10,
                xPadding: 15,
                yPadding: 15,
                enabled: true,
                external: null,
                callbacks: {
                    title: function(context) {
                        if (!context || !Array.isArray(context) || context.length === 0) {
                            return '';
                        }
                        return context[0].label || '';
                    },
                    label: function(context) {
                        if (!context) return '';

                        const date = context.label || '';
                        const value = context.parsed && typeof context.parsed.y !== 'undefined'
                                    ? context.parsed.y
                                    : (context.raw || 0);

                        const numValue = isNaN(value) ? 0 : Math.round(Number(value));

                        return `${date} Voice Submissions: ${numValue}`;
                    }
                }
            }
        }
    };
}

function ensureTooltipConfiguration(chart) {
    if (!chart || !chart.options || !chart.options.plugins) {
        return;
    }

    const baseTooltipConfig = getAreaChartOptions().plugins.tooltip;

    if (!chart.options.plugins.tooltip || !chart.options.plugins.tooltip.callbacks) {
        chart.options.plugins.tooltip = { ...baseTooltipConfig };
    }

    const originalEnabled = chart.options.plugins.tooltip.enabled;
    chart.options.plugins.tooltip.enabled = false;
    chart.update('none');

    setTimeout(() => {
        if (chart && !chart.destroyed) {
            chart.options.plugins.tooltip.enabled = originalEnabled;
            chart.update('none');
        }
    }, 5);
}

function showNoDataState(chartType) {
    if (chartType === 'area') {
        const noDataEl = document.getElementById('areaChartNoData');
        const containerEl = document.getElementById('areaChartContainer');
        const canvas = document.getElementById('myAreaChart');

        // Enhanced safety check: only show no-data if chart doesn't exist AND canvas is available
        const hasChart = canvas && DASHBOARD_CONFIG.charts.area && typeof DASHBOARD_CONFIG.charts.area.destroy === 'function';

        if (hasChart) {
            return; // Don't show no-data state if chart exists
        }

        if (noDataEl) {
            // Use CSS classes for reliable state management
            noDataEl.classList.remove('chart-no-data-hidden');
            noDataEl.classList.add('chart-no-data-visible');
        }
        if (containerEl) {
            containerEl.classList.remove('chart-container-visible');
            containerEl.classList.add('chart-container-hidden');
        }
    }
}

function showChartState(chartType) {
    if (chartType === 'area') {
        const noDataEl = document.getElementById('areaChartNoData');
        const containerEl = document.getElementById('areaChartContainer');

        if (noDataEl) {
            // Use CSS classes for reliable state management
            noDataEl.classList.remove('chart-no-data-visible');
            noDataEl.classList.add('chart-no-data-hidden');
        }
        if (containerEl) {
            containerEl.classList.remove('chart-container-hidden');
            containerEl.classList.add('chart-container-visible');
        }
    }
}

function initializeProgressChart() {
    const canvas = document.getElementById('progressChart');
    if (!canvas) return null;

    const ctx = canvas.getContext('2d');
    const { progressData } = window.dashboardData;
    const colors = getThemeColors();

    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: progressData.labels,
            datasets: [{
                data: progressData.counts,
                backgroundColor: progressData.colors.length > 0 ? progressData.colors : DASHBOARD_CONFIG.colors.gradients,
                borderColor: colors.text,
                borderWidth: 2,
                hoverBorderWidth: 3,
                hoverOffset: 8,
                borderAlign: 'inner'
            }]
        },
        options: getDoughnutChartOptions()
    });
}

function getDoughnutChartOptions() {
    const colors = getThemeColors();

    return {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    padding: 20,
                    font: { size: 13, weight: '600' },
                    color: colors.text
                }
            },
            tooltip: {
                backgroundColor: colors.tooltip.background,
                titleColor: colors.tooltip.text,
                bodyColor: colors.tooltip.text,
                borderColor: colors.tooltip.border,
                borderWidth: 1,
                cornerRadius: 8,
                callbacks: {
                    label: context => {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                        return `${context.label}: ${context.parsed} (${percentage}%)`;
                    }
                }
            }
        },
        animation: { animateRotate: true, animateScale: true, duration: 1000, easing: 'easeOutQuart' }
    };
}

function initializeCategoryChart() {
    const canvas = document.getElementById('categoryChart');
    if (!canvas) return null;

    const ctx = canvas.getContext('2d');
    const { categoryData } = window.dashboardData;
    const colors = getThemeColors();

    return new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categoryData.labels,
            datasets: [{
                label: 'Voice Count',
                data: categoryData.counts,
                backgroundColor: colors.primaryBg,
                borderColor: colors.primary,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    ticks: {
                        color: colors.text,
                        font: {
                            size: 12,
                            weight: '500'
                        }
                    },
                    grid: {
                        color: colors.grid,
                        drawBorder: false
                    }
                },
                y: {
                    beginAtZero: true,
                    min: 0,
                    ticks: {
                        color: colors.text,
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        stepSize: 1,
                        precision: 0,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : '';
                        }
                    },
                    grid: {
                        color: colors.grid,
                        drawBorder: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: colors.text,
                        font: {
                            size: 14,
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: colors.tooltip.background,
                    titleColor: colors.tooltip.text,
                    bodyColor: colors.tooltip.text,
                    borderColor: colors.tooltip.border,
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return `${context.dataset.label}: ${context.parsed.y} submissions`;
                        }
                    }
                }
            }
        }
    });
}

function setupEventListeners() {
    // Legacy dashboard functionality - updated for new filter structure
    const $resetBtn = $('#resetFilters');
    const $monthFilter = $('#monthFilter');

    // Reset functionality - now using form submission instead of AJAX
    $resetBtn.on('click', () => {
        // Clear form fields
        $('#dashboardFilters')[0].reset();

        // Reset month to current month
        $('#monthFilter').val('{{ now()->format('Y-m') }}');

        // Hide suggestions and advanced filters
        $('#search-suggestions').hide();
        $('#advanced-filters').removeClass('show');

        // Submit form to apply reset
        submitFilterForm();
    });

    // Auto-apply filters on change for main filters
    $('#monthFilter, #categoryFilter, #progressFilter').on('change', function() {
        submitFilterForm();
    });

    $monthFilter.on('change', updateSelectedMonthDisplay);

    // Initialize new functionality
    setupSearchSuggestions();
    setupAdvancedFiltersToggle();
    setupSearchButton();
    setupFilterCascade();
}

// Setup search button functionality
function setupSearchButton() {
    const searchBtn = document.getElementById('search-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            handleSearchAndUpdateFilters();
        });
    }
}

// Add cascade functionality for filter dropdowns
function setupFilterCascade() {
    const divisionSelect = document.querySelector('select[name="divisi"]');
    const departmentSelect = document.querySelector('select[name="departemen"]');
    const sectionSelect = document.querySelector('select[name="seksi"]');
    const lineSelect = document.querySelector('select[name="line"]');
    const groupSelect = document.querySelector('select[name="grp"]');

    // Store original options for resetting
    const originalOptions = {
        departemen: departmentSelect ? Array.from(departmentSelect.options) : [],
        seksi: sectionSelect ? Array.from(sectionSelect.options) : [],
        line: lineSelect ? Array.from(lineSelect.options) : [],
        grp: groupSelect ? Array.from(groupSelect.options) : []
    };

    // Division change handler
    if (divisionSelect) {
        divisionSelect.addEventListener('change', function() {
            filterDependentDropdowns('divisi', this.value);
        });
    }

    // Department change handler
    if (departmentSelect) {
        departmentSelect.addEventListener('change', function() {
            filterDependentDropdowns('departemen', this.value);
        });
    }

    // Section change handler
    if (sectionSelect) {
        sectionSelect.addEventListener('change', function() {
            filterDependentDropdowns('seksi', this.value);
        });
    }

    // Line change handler
    if (lineSelect) {
        lineSelect.addEventListener('change', function() {
            filterDependentDropdowns('line', this.value);
        });
    }

    function filterDependentDropdowns(changedField, selectedValue) {
        // This would typically make an API call to get filtered options
        // For now, we'll keep all options available

        // In a full implementation, you would:
        // 1. Make API call to get filtered options based on selection
        // 2. Update dependent dropdowns accordingly
        // 3. Clear selections in dependent dropdowns if needed
    }
}

// Setup reset filters functionality
function setupResetFilters() {
    const resetBtn = document.getElementById('resetFilters');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            // Reset all form fields
            const form = document.getElementById('dashboardFilters');
            if (form) {
                form.reset();

                // Reset month to current month
                const monthFilter = document.getElementById('monthFilter');
                if (monthFilter) {
                    monthFilter.value = '{{ now()->format("Y-m") }}';
                }

                // Hide search suggestions
                const suggestionsDiv = document.getElementById('search-suggestions');
                if (suggestionsDiv) {
                    suggestionsDiv.style.display = 'none';
                }

                // Clear suggestions array
                suggestions = [];
                currentSuggestionIndex = -1;

                // Apply reset filters via AJAX instead of form submission
                showLoadingIndicators();
                setTimeout(() => {
                    // Use the existing AJAX filter system
                    if (typeof window.dashboardFilters !== 'undefined' && window.dashboardFilters.applyFilters) {
                        window.dashboardFilters.applyFilters();
                    } else {
                        // Fallback to form submission if AJAX system is not available
                        form.submit();
                    }
                }, 100);
            }
        });
    }
}

// Advanced filters toggle function (enhanced version below)

// Simple advanced filters toggle function - uses ToggleUtils
function setupAdvancedFiltersToggle() {
    // Use the centralized ToggleUtils
    if (typeof window.ToggleUtils !== 'undefined') {
        if (!window.ToggleUtils.isInitialized()) {
            window.ToggleUtils.init();
        }
        return;
    }

    // Minimal fallback implementation
    const toggleBtn = document.getElementById('toggle-advanced-filters');
    const advancedFilters = document.getElementById('advanced-filters');

    if (!toggleBtn || !advancedFilters) return;

    // Check if already initialized (avoid duplicate listeners)
    if (toggleBtn.hasAttribute('data-toggle-initialized')) {
        return;
    }

    // Mark as initialized
    toggleBtn.setAttribute('data-toggle-initialized', 'true');

    toggleBtn.addEventListener('click', function() {
        const isShowing = advancedFilters.classList.contains('show');

        if (isShowing) {
            advancedFilters.classList.remove('show');
            updateToggleButtonSafe(toggleBtn, false);
        } else {
            advancedFilters.classList.add('show');
            updateToggleButtonSafe(toggleBtn, true);
        }
    });
}

// Safe toggle button update function compatible with voice-main.js
function updateToggleButtonSafe(button, isExpanded) {
    if (!button) return;

    // Remove all existing icons to prevent duplication
    const existingIcons = button.querySelectorAll('i');
    existingIcons.forEach(icon => icon.remove());

    // Remove all text nodes
    const textNodes = Array.from(button.childNodes).filter(node =>
        node.nodeType === Node.TEXT_NODE
    );
    textNodes.forEach(node => node.remove());

    // Clear button content and rebuild
    button.innerHTML = '';

    // Create and add icon
    const icon = document.createElement('i');
    icon.className = isExpanded ? 'fas fa-times me-1' : 'fas fa-filter me-1';
    button.appendChild(icon);

    // Add text
    const text = isExpanded ? ' Hide Filters' : ' Advanced Filters';
    button.appendChild(document.createTextNode(text));

    // Update button classes
    if (isExpanded) {
        button.classList.remove('btn-outline-info');
        button.classList.add('btn-outline-danger');
    } else {
        button.classList.remove('btn-outline-danger');
        button.classList.add('btn-outline-info');
    }
}

function collectFilterData() {
    return {
        month_year: $('#monthFilter').val(),
        search: $('#search').val(),
        user_id: $('[name="user_id"]').val(),
        divisi: $('[name="divisi"]').val(),
        departemen: $('[name="departemen"]').val(),
        seksi: $('[name="seksi"]').val(),
        line: $('[name="line"]').val(),
        category_id: $('#categoryFilter').val(),
        progress: $('#progressFilter').val()
    };
}

function resetFilters() {
    const $form = $('#dashboardFilters')[0];
    const currentMonth = '{{ now()->format('Y-m') }}';

    $form.reset();
    $('#monthFilter').val(currentMonth).attr('max', currentMonth);

    // Reset user and division dropdowns
    populateUserDropdown();
    populateDivisionDropdown();
}

function populateUserDropdown() {
    const options = '<option value="">All Users</option>' +
        @if(isset($users))
            '@foreach($users as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach'
        @endif;
    $('#userFilter').html(options);
}

function populateDivisionDropdown() {
    const options = '<option value="">All Divisions</option>' +
        @if(isset($divisions))
            '@foreach($divisions as $div)<option value="{{ $div }}">{{ $div }}</option>@endforeach'
        @endif;
    $('#divisionFilter').html(options);
}

function updateAllDashboardData(filterData) {
    const params = buildQueryParams(filterData);

    // Update all dashboard components concurrently
    Promise.allSettled([
        updateChartData('area', DASHBOARD_CONFIG.endpoints.daily, params),
        updateChartData('progress', DASHBOARD_CONFIG.endpoints.progress, params),
        updateChartData('category', DASHBOARD_CONFIG.endpoints.category, params),
        updateCardData(params)
    ]).then(results => {
        results.forEach((result, index) => {
            if (result.status === 'rejected') {
                // Component update failed, continue with other components
            }
        });
    });
}

async function updateChartData(chartType, endpoint, params) {
    try {
        const response = await fetch(`${endpoint}?${params}`);
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.message || `HTTP ${response.status}`);
        }

        const data = await response.json();
        if (data.error) throw new Error(data.message || 'Server error');

        const chart = DASHBOARD_CONFIG.charts[chartType];
        if (!chart) return;

        updateChartWithData(chart, chartType, data);
    } catch (error) {
        // Chart update failed, chart will remain in previous state
    }
}

function updateChartWithData(chart, type, data) {
    switch (type) {
        case 'area':
            if (data.labels && data.data) {
                // Updated validation logic: consistent with initialization - allow charts with all zeros
                const hasValidData = Array.isArray(data.data) &&
                                   data.data.length > 0 &&
                                   data.data.every(val => val !== null && val !== undefined && !isNaN(Number(val)));

                if (!hasValidData) {
                    // Destroy existing chart if it exists
                    if (chart) {
                        chart.destroy();
                        DASHBOARD_CONFIG.charts.area = null;
                    }
                    showNoDataState('area');
                } else {
                    // FIRST: Ensure chart container is visible
                    showChartState('area');

                    if (chart && chart.data) {
                        // Update existing chart data
                        chart.data.labels = data.labels;
                        chart.data.datasets[0].data = data.data;

                        // Ensure tooltip configuration is properly maintained
                        ensureTooltipConfiguration(chart);

                        // Update the chart with the new data
                        chart.update('active');
                    } else {
                        // Recreate chart if it was destroyed or doesn't exist
                        window.dashboardData.dailyData = data;
                        // Skip validation since data was already validated above
                        DASHBOARD_CONFIG.charts.area = initializeAreaChart(true);
                    }
                }
            } else {
                showNoDataState('area');
            }
            break;
        case 'progress':
            if (data.labels && data.counts) {
                chart.data.labels = data.labels;
                chart.data.datasets[0].data = data.counts;
                chart.update();
            }
            break;
        case 'category':
            if (data.labels && data.counts) {
                chart.data.labels = data.labels;
                chart.data.datasets[0].data = data.counts;
                chart.update();
            }
            break;
    }
}

function updatePodiumWithData(podiumData) {
    // podiumData should be object with category_id as keys
    if (!podiumData || typeof podiumData !== 'object') {
        console.log('No podium data available');
        return;
    }

    // Update each category tab
    Object.keys(podiumData).forEach(categoryId => {
        const container = document.querySelector(`#content-${categoryId} .podium-grid`);

        if (!container) return;

        const categoryData = podiumData[categoryId];

        if (!Array.isArray(categoryData) || categoryData.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted">
                    <i class="fas fa-trophy mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                    <h5>No Data Available</h5>
                    <p class="mb-0">No submissions found for this category.</p>
                </div>
            `;
            return;
        }

        // Build podium HTML (responsive, full-width columns)
        let podiumHtml = '';

        categoryData.forEach((item, index) => {
            const position = index + 1;
            const height = position === 1 ? 160 : position === 2 ? 120 : 100;

            let bgClass = 'bg-secondary text-white';
            let customStyle = '';

            if (position === 1) {
                bgClass = 'bg-warning text-dark';
            } else if (position === 3) {
                bgClass = 'text-white';
                customStyle = 'background-color: #cd853f;';
            }

            const safeName = (item.name || '').toString();
            const displayName = safeName.length > 20 ? safeName.substring(0, 20) + '...' : safeName;

            podiumHtml += `
                <div class="col-12 col-sm-4 d-flex flex-column align-items-center">
                    <div class="fw-bold mb-1 name-container" style="font-size: 0.85rem; width: 100%; overflow: hidden;">
                        <span class="scrolling-text">${displayName}</span>
                    </div>
                    <small class="text-muted">${item.points}</small>
                    <div class="${bgClass} rounded-top d-flex align-items-center justify-content-center w-100"
                         style="height: ${height}px; ${customStyle}">
                        <h4 class="mb-0 fw-bold">${position}</h4>
                    </div>
                </div>
            `;
        });

        container.innerHTML = podiumHtml;
    });
}


// Helper function to ensure tooltip configuration is properly applied after chart updates
function ensureTooltipConfiguration(chart) {
    if (!chart || !chart.options || !chart.options.plugins) {
        return;
    }

    // Get the current tooltip configuration from the base options
    const baseTooltipConfig = getAreaChartOptions().plugins.tooltip;

    // Ensure tooltip configuration is present and properly set
    if (!chart.options.plugins.tooltip || !chart.options.plugins.tooltip.callbacks) {
        chart.options.plugins.tooltip = { ...baseTooltipConfig };
    }

    // Force tooltip re-initialization by briefly disabling and re-enabling
    const originalEnabled = chart.options.plugins.tooltip.enabled;
    chart.options.plugins.tooltip.enabled = false;
    chart.update('none');

    setTimeout(() => {
        if (chart && !chart.destroyed) {
            chart.options.plugins.tooltip.enabled = originalEnabled;
            chart.update('none');
        }
    }, 5);
}

async function updateCardData(params) {
    try {
        const response = await fetch(`${DASHBOARD_CONFIG.endpoints.cards}?${params}`);
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.message || `HTTP ${response.status}`);
        }

        const data = await response.json();
        if (data.error) throw new Error(data.message || 'Server error');

        // Update card values efficiently
        Object.entries({
            issueCount: data.issueCount || 0,
            followupCount: data.followupCount || 0,
            closedCount: data.closedCount || 0
        }).forEach(([id, value]) => {
            document.getElementById(id).textContent = value;
        });
    } catch (error) {
        // Card update failed, cards will retain previous values
    }
}

function buildQueryParams(filterData) {
    const params = new URLSearchParams();
    Object.entries(filterData).forEach(([key, value]) => {
        if (value && value !== '') params.append(key, value);
    });
    return params.toString();
}

function updateSelectedMonthDisplay() {
    const monthInput = $('#monthFilter').val();
    if (monthInput) {
        const date = new Date(monthInput + '-01');
        const monthName = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        $('#selectedMonth').text(`(${monthName})`);
        $('#selectedMonth2').text(`(${monthName})`);
    }
}

// Search suggestions functionality (enhanced version similar to voice page)
let searchTimeout;
let currentSuggestionIndex = -1;
let suggestions = [];

function setupSearchSuggestions() {
    const searchInput = document.getElementById('search');
    const suggestionsDiv = document.getElementById('search-suggestions');

    if (!searchInput || !suggestionsDiv) return;

    // Input event for fetching suggestions
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            suggestionsDiv.style.display = 'none';
            currentSuggestionIndex = -1;
            suggestions = [];
            return;
        }

        searchTimeout = setTimeout(() => {
            fetchSuggestions(query);
        }, 300);
    });

    // Keyboard navigation
    searchInput.addEventListener('keydown', function(e) {
        const suggestionItems = suggestionsDiv.querySelectorAll('.suggestion-item');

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
                selectSuggestion(currentSuggestionIndex);
            } else {
                handleSearchAndUpdateFilters();
            }
        } else if (e.key === 'Escape') {
            suggestionsDiv.style.display = 'none';
            currentSuggestionIndex = -1;
            searchInput.blur();
        }
    });

    // Show suggestions on focus if there's content
    searchInput.addEventListener('focus', function() {
        const query = this.value.trim();
        if (query.length >= 2 && suggestions.length > 0) {
            suggestionsDiv.style.display = 'block';
        }
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
            suggestionsDiv.style.display = 'none';
            currentSuggestionIndex = -1;
        }
    });
}

// Function to handle search and update filter dropdowns (similar to voice page)
function handleSearchAndUpdateFilters() {
    const searchInput = document.getElementById('search');
    const searchValue = searchInput.value.trim();

    if (searchValue) {
        // Show loading indicator
        showLoadingIndicators();

        // First, call the API to get user hierarchy
        fetch(`{{ route('api.dashboard.search.user.hierarchy') }}?search=${encodeURIComponent(searchValue)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.users && data.users.length > 0) {
                    // If only one user found, update filters with their hierarchy
                    if (data.users.length === 1) {
                        updateFilterDropdowns(data.users[0].hierarchy);
                    } else {
                        // Multiple users found - use the first one's hierarchy
                        updateFilterDropdowns(data.users[0].hierarchy);
                    }
                } else if (data.user) {
                    // Single user response format
                    updateFilterDropdowns(data.user.hierarchy);
                } else {
                    // No users found, continue with form submission
                }

                // Always submit the form after API call
                submitFilterForm();
            })
            .catch(error => {
                // API call failed, still submit the form
                submitFilterForm();
            });
    } else {
        // No search term, just submit the form
        submitFilterForm();
    }
}

// Function to update filter dropdowns with user hierarchy
function updateFilterDropdowns(hierarchy) {
    if (!hierarchy) return;

    // Update each dropdown if hierarchy value exists
    const dropdowns = {
        'divisi': hierarchy.divisi,
        'departemen': hierarchy.departemen,
        'seksi': hierarchy.seksi,
        'line': hierarchy.line,
        'grp': hierarchy.grp
    };

    Object.entries(dropdowns).forEach(([name, value]) => {
        if (value) {
            const select = document.querySelector(`select[name="${name}"]`);
            if (select) {
                // Find and select the matching option
                for (let option of select.options) {
                    if (option.value === value) {
                        option.selected = true;
                        break;
                    }
                }
            }
        }
    });
}

function updateSuggestionSelection(suggestionItems) {
    // Remove active class from all items
    suggestionItems.forEach(item => item.classList.remove('active'));

    // Add active class to current item
    if (currentSuggestionIndex >= 0 && suggestionItems[currentSuggestionIndex]) {
        suggestionItems[currentSuggestionIndex].classList.add('active');
    }
}

async function fetchSuggestions(query) {
    const suggestionsDiv = document.getElementById('search-suggestions');

    // Show loading state
    suggestionsDiv.innerHTML = `
        <div class="suggestion-loading">
            <div class="spinner-border spinner-border-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            Searching...
        </div>
    `;
    suggestionsDiv.style.display = 'block';

    try {
        const response = await fetch(`{{ route('api.dashboard.search.suggestions') }}?search=${encodeURIComponent(query)}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        const data = await response.json();

        if (data.success && data.suggestions.length > 0) {
            suggestions = data.suggestions;
            displaySuggestions(data.suggestions);
        } else {
            suggestions = [];
            suggestionsDiv.innerHTML = `
                <div class="suggestion-no-results">
                    No users found matching "${query}"
                </div>
            `;
            suggestionsDiv.style.display = 'block';
        }
    } catch (error) {
        // Suggestion loading failed, show fallback message
        suggestions = [];
        suggestionsDiv.innerHTML = '<div class="suggestion-no-results">Error loading suggestions</div>';
        suggestionsDiv.style.display = 'block';
    }
}

function displaySuggestions(suggestions) {
    const suggestionsDiv = document.getElementById('search-suggestions');
    currentSuggestionIndex = -1;

    if (!suggestions || suggestions.length === 0) {
        suggestionsDiv.innerHTML = '<div class="suggestion-no-results">No users found</div>';
        suggestionsDiv.style.display = 'block';
        return;
    }

    const suggestionsHtml = suggestions.map((suggestion, index) => `
        <div class="suggestion-item" data-index="${index}">
            <div class="suggestion-main">${suggestion.display_text}</div>
            <div class="suggestion-hierarchy">${suggestion.hierarchy_text || 'No organizational hierarchy'}</div>
        </div>
    `).join('');

    suggestionsDiv.innerHTML = suggestionsHtml;

    // Add click handlers to suggestion items
    suggestionsDiv.querySelectorAll('.suggestion-item').forEach((item, index) => {
        item.addEventListener('click', function() {
            selectSuggestion(index);
        });
    });

    suggestionsDiv.style.display = 'block';
}

function selectSuggestion(index) {
    const searchInput = document.getElementById('search');
    const suggestionsDiv = document.getElementById('search-suggestions');

    if (!suggestions || !suggestions[index]) {
        return;
    }

    const suggestion = suggestions[index];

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
    suggestionsDiv.style.display = 'none';

    // Clear current suggestion index
    currentSuggestionIndex = -1;
    suggestions = [];

    // Show loading indicator immediately
    showLoadingIndicators();

    // Submit the form automatically after a brief delay to show visual feedback
    setTimeout(() => {
        handleSearchAndUpdateFilters();
    }, 100);
}

function submitFilterForm() {
    const form = document.getElementById('dashboardFilters');
    if (form) {
        // Show loading indicators
        showLoadingIndicators();

        // Get form data
        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (let [key, value] of formData.entries()) {
            if (value && value.trim() !== '') {
                params.append(key, value);
            }
        }

        // Update dashboard data via AJAX instead of full page reload
        updateDashboardData(params.toString());
    }
}

async function updateDashboardData(queryParams) {
    try {
        const response = await fetch(`{{ route('api.dashboard.filter.data') }}?${queryParams}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        const result = await response.json();

        if (result.success) {
            // Update charts and cards with new data
            updateChartsWithFilteredData(result.data);
            updateCardValues(result.data);
            hideLoadingIndicators();
        } else {
            hideLoadingIndicators();
        }
    } catch (error) {
        hideLoadingIndicators();
        // Fallback to form submission
        document.getElementById('dashboardFilters').submit();
    }
}

// Update charts and cards with filtered data
function updateChartsWithFilteredData(data) {
    console.log(data);

    // Update area chart using the centralized function
    if (data.dailyData) {
        updateChartWithData(DASHBOARD_CONFIG.charts.area, 'area', data.dailyData);

        // Additional safety check: if chart still doesn't exist but data is valid, force creation
        setTimeout(() => {
            if (!DASHBOARD_CONFIG.charts.area) {
                const hasValidData = data.dailyData.data &&
                                   Array.isArray(data.dailyData.data) &&
                                   data.dailyData.data.every(val => val !== null && val !== undefined && !isNaN(Number(val)));
                if (hasValidData) {
                    window.dashboardData.dailyData = data.dailyData;
                    DASHBOARD_CONFIG.charts.area = initializeAreaChart(true);
                }
            }
        }, 100);
    }

    // Update progress chart
    if (DASHBOARD_CONFIG.charts.progress && data.progressData) {
        updateChartWithData(DASHBOARD_CONFIG.charts.progress, 'progress', data.progressData);
    }

    // Update category chart
    if (DASHBOARD_CONFIG.charts.category && data.categoryData) {
        updateChartWithData(DASHBOARD_CONFIG.charts.category, 'category', data.categoryData);
    }

    if (data.podiumData) {
        updatePodiumWithData(data.podiumData);
    }
}

// Create dashboard manager for external filter integration
window.dashboardManager = {
    updateCharts: function(data) {
        updateChartsWithFilteredData(data);
    },

    refreshChart: function(chartType) {
        const chart = DASHBOARD_CONFIG.charts[chartType];
        if (chart) {
            chart.update();
        }
    },

    getChart: function(chartType) {
        return DASHBOARD_CONFIG.charts[chartType];
    }
};
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function setupPagination(rowSelector, wrapperId) {
        const rows = document.querySelectorAll(rowSelector);
        const rowsPerPage = 20;
        let currentPage = 1;

        function showPage(page) {
            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? '' : 'none';
            });

            currentPage = page;
            generatePageButtons();
        }

        function generatePageButtons() {
            const wrapper = document.getElementById(wrapperId);
            if (!wrapper) return;

            wrapper.innerHTML = '';
            const totalPages = Math.ceil(rows.length / rowsPerPage);
            const maxButtons = 5;

            function createButton(label, page, isActive = false, isDisabled = false) {
                const btn = document.createElement('button');
                btn.className = 'btn btn-sm mx-1 ' + (isActive ? 'btn-primary text-white' : 'btn-outline-primary');
                btn.innerText = label;
                btn.disabled = isDisabled;
                if (!isDisabled) {
                    btn.onclick = () => showPage(page);
                }
                wrapper.appendChild(btn);
            }

            createButton('‹', currentPage - 1, false, currentPage === 1);

            let startPage = Math.max(1, currentPage - Math.floor(maxButtons / 2));
            let endPage = startPage + maxButtons - 1;

            if (endPage > totalPages) {
                endPage = totalPages;
                startPage = Math.max(1, endPage - maxButtons + 1);
            }

            if (startPage > 1) {
                createButton('1', 1);
                if (startPage > 2) {
                    const dots = document.createElement('span');
                    dots.innerText = '...';
                    dots.className = 'mx-1';
                    wrapper.appendChild(dots);
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                createButton(i, i, i === currentPage);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    const dots = document.createElement('span');
                    dots.innerText = '...';
                    dots.className = 'mx-1';
                    wrapper.appendChild(dots);
                }
                createButton(totalPages, totalPages);
            }

            createButton('›', currentPage + 1, false, currentPage === totalPages);
        }

        if (rows.length > 0) {
            showPage(currentPage);
        }
    }

    // Inisialisasi untuk masing-masing tabel
    setupPagination('.user-submission-row', 'paginationWrapper');
    setupPagination('.unsubmitted-user-row', 'unsubmittedPaginationWrapper');
});
</script>

<style>
/* Custom CSS classes for chart state management */
.chart-no-data-hidden {
    display: none !important;
    visibility: hidden !important;
}

.chart-no-data-visible {
    display: flex !important;
    visibility: visible !important;
}

.chart-container-hidden {
    display: none !important;
    visibility: hidden !important;
}

.chart-container-visible {
    display: block !important;
    visibility: visible !important;
}

/* Ensure proper z-index stacking */
#areaChartNoData {
    z-index: 1200 !important;
}

#areaChartContainer {
    z-index: 1000 !important;
}

#areaChartLoading {
    z-index: 1100 !important;
}

.name-container {
    position: relative;
}

.scrolling-text {
    display: inline-block;
    white-space: nowrap;
    /* Faster loop and quicker re-entry */
    animation: scroll-left 4s linear infinite;
    /* Reduce extra right offset so text re-enters sooner */
    padding-left: 50%;
    /* Smoother animation on mobile GPUs */
    will-change: transform;
}

@keyframes scroll-left {
    0% {
        transform: translateX(100%);
    }
    100% {
        transform: translateX(-100%);
    }
}

/* Make re-entry even faster on small screens */
@media (max-width: 576px) {
    .scrolling-text {
        animation-duration: 2.5s;
        padding-left: 10%;
    }
}

</style>
