<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voice;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Controllers\Middleware;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        new middleware('auth');
    }

    /**
     * Show the application dashboard.
     */
    public function index(Request $request)
    {
        // Get current user with role relationship
        $user = User::with('role')->find(Auth::id());

        // Check if user has admin or super admin role
        if (!$user || (!$user->isAdmin() && !$user->isSuperAdmin())) {
            return view('home'); // Show simplified home view for regular users
        }

        // Extract filters from request
        $filters = $this->extractFilters($request);

        // Get dashboard data with filters applied
        $dashboardData = $this->getDashboardData($filters);
        $filterOptions = $this->getFilterOptions();
        $listCategory = Category::all();
        // dd($listCategory);
        return view('dashboard', $dashboardData + $filterOptions + ['listCategory' => $listCategory, 'podiumData' => $dashboardData['podiumData'] ?? []]);
    }

    /**
     * Get all dashboard data in one method for efficiency
     */
    private function getDashboardData($filters = [])
    {
        $voiceQuery = Voice::query();
        $this->applyVoiceFilters($voiceQuery, $filters);

        $voiceCounts = $voiceQuery->select(
            DB::raw('SUM(CASE WHEN progress IN (1,2) THEN 1 ELSE 0 END) as issue_count'),
            DB::raw('SUM(CASE WHEN progress = 3 THEN 1 ELSE 0 END) as followup_count'),
            DB::raw('SUM(CASE WHEN progress = 4 THEN 1 ELSE 0 END) as closed_count')
        )->first();

        $usersNotSubmitted = $this->getUnsubmittedUsers($filters)
            ->filter(function ($user) {
                return $user->idecount == 0;
            })->values();

        $userSubmitted = $this->getSubmittedUsers($filters)
            ->filter(function ($user) {
                return $user->idecount > 0;
            })->values();

        return [
            'issueCount' => $voiceCounts->issue_count ?? 0,
            'followupCount' => $voiceCounts->followup_count ?? 0,
            'closedCount' => $voiceCounts->closed_count ?? 0,
            'categoryCount' => Category::count(),
            'recentVoices' => Voice::with(['user:id,name', 'category:id,name'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get(),
            'dailyData' => $this->getDailyData($filters['month_year'] ?? null, $filters),
            'categoryData' => $this->getCategoryData($filters),
            'progressData' => $this->getProgressData($filters),
            'podiumData' => $this->getPodiumData($filters),
            'userSubmissionCounts' => $userSubmitted,
            'usersNotSubmitted' => $usersNotSubmitted,
        ];
    }

    /**
     * Get daily data for the chart
     */
    private function getDailyData($monthYear = null, $filters = [])
    {
        $date = $this->parseMonthYear($monthYear);
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();
        $daysInMonth = $endOfMonth->day;

        $query = Voice::select(
            DB::raw('DAY(voice.created_at) as day'),
            DB::raw('COUNT(*) as count')
        )
            ->whereBetween('voice.created_at', [$startOfMonth, $endOfMonth])
            ->groupBy(DB::raw('DAY(voice.created_at)'))
            ->orderBy(DB::raw('DAY(voice.created_at)'));

        $this->applyVoiceFilters($query, $filters);
        $data = $query->get()->keyBy('day');

        // Create array with all days of the month with actual dates
        $dailyData = [];
        $dateLabels = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = $startOfMonth->copy()->day($day);
            $dailyData[$day] = isset($data[$day]) ? (int)$data[$day]->count : 0;
            $dateLabels[] = $currentDate->format('M j'); // Format as "Jan 1", "Jan 2", etc.
        }

        return [
            'labels' => $dateLabels,
            'data' => array_values($dailyData)
        ];
    }

    /**
     * Parse month-year string safely
     */
    private function parseMonthYear($monthYear)
    {
        if (!$monthYear) {
            return now();
        }

        try {
            return Carbon::createFromFormat('Y-m', $monthYear);
        } catch (\Exception $e) {
            // Invalid date format - return current date
            return now();
        }
    }

    /**
     * Get daily voice data for charts via AJAX
     */
    public function getDailyChartData(Request $request)
    {
        try {
            $filters = $this->extractFilters($request);
            $data = $this->getDailyData($filters['month_year'], $filters);
            return response()->json($data);
        } catch (\Exception $e) {
            return $this->handleAjaxError('getDailyChartData', $e, $request);
        }
    }

    /**
     * Get category breakdown data via AJAX
     */
    public function getCategoryBreakdownData(Request $request)
    {
        try {
            $filters = $this->extractFilters($request);

            $query = DB::table('voice')
                ->join('categories', 'voice.id_category', '=', 'categories.id')
                ->select('categories.name as category_name', DB::raw('COUNT(*) as voice_count'))
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('voice_count', 'desc');

            $this->applyVoiceFilters($query, $filters, true);
            $categoryBreakdown = $query->get();

            return response()->json([
                'labels' => $categoryBreakdown->pluck('category_name'),
                'data' => $categoryBreakdown->pluck('voice_count')
            ]);
        } catch (\Exception $e) {
            return $this->handleAjaxError('getCategoryBreakdownData', $e, $request);
        }
    }

    /**
     * Get progress breakdown data via AJAX
     */
    public function getProgressBreakdownData(Request $request)
    {
        try {
            $filters = $this->extractFilters($request);
            $baseQuery = Voice::query();
            $this->applyVoiceFilters($baseQuery, $filters);

            // Get all progress counts in one query
            $progressData = (clone $baseQuery)
                ->select(
                    DB::raw('SUM(CASE WHEN progress = 1 THEN 1 ELSE 0 END) as open_count'),
                    DB::raw('SUM(CASE WHEN progress = 2 THEN 1 ELSE 0 END) as progress_count'),
                    DB::raw('SUM(CASE WHEN progress = 3 THEN 1 ELSE 0 END) as done_count'),
                    DB::raw('SUM(CASE WHEN progress = 4 THEN 1 ELSE 0 END) as closed_count')
                )->first();

            $progressCounts = [
                'Issue' => $progressData->open_count ?? 0,
                'Root Cause Found' => $progressData->progress_count ?? 0,
                'In Progress' => $progressData->done_count ?? 0,
                'Closed' => $progressData->closed_count ?? 0,
            ];

            return response()->json([
                'labels' => array_keys($progressCounts),
                'counts' => array_values($progressCounts),
                'colors' => ['#dc3545', '#ffc107', '#007bff', '#28a745']
            ]);
        } catch (\Exception $e) {
            return $this->handleAjaxError('getProgressBreakdownData', $e, $request);
        }
    }

    /**
     * Get dashboard card data via AJAX
     */
    public function getCardData(Request $request)
    {
        try {
            $filters = $this->extractFilters($request);
            $baseQuery = Voice::query();
            $this->applyVoiceFilters($baseQuery, $filters);

            // Get all card data in one query
            $cardData = (clone $baseQuery)
                ->select(
                    DB::raw('SUM(CASE WHEN progress IN (1,2) THEN 1 ELSE 0 END) as issue_count'),
                    DB::raw('SUM(CASE WHEN progress = 3 THEN 1 ELSE 0 END) as followup_count'),
                    DB::raw('SUM(CASE WHEN progress = 4 THEN 1 ELSE 0 END) as closed_count')
                )->first();

            return response()->json([
                'issueCount' => $cardData->issue_count ?? 0,
                'followupCount' => $cardData->followup_count ?? 0,
                'closedCount' => $cardData->closed_count ?? 0,
            ]);
        } catch (\Exception $e) {
            return $this->handleAjaxError('getCardData', $e, $request);
        }
    }

    /**
     * Handle AJAX errors consistently
     */
    private function handleAjaxError($method, $exception, $request)
    {
        Log::error("Error in {$method}:", [
            'error' => $exception->getMessage(),
            'user_id' => auth()->id()
        ]);

        return response()->json([
            'error' => "Failed to fetch {$method} data",
            'message' => 'Please check server logs for details'
        ], 500);
    }

    /**
     * Get category distribution data for the pie chart
     */
    private function getCategoryData($filters = [])
    {
        // Get category data with proper filtering applied
        $query = DB::table('voice')
            ->join('categories', 'voice.id_category', '=', 'categories.id')
            ->select('categories.name as category_name', DB::raw('COUNT(*) as voice_count'))
            ->where('categories.status', 'aktif')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('voice_count', 'desc');

        // Apply filters to the query
        $this->applyVoiceFilters($query, $filters, true);
        $categoryData = $query->get();

        return [
            'labels' => $categoryData->pluck('category_name')->toArray(),
            'counts' => $categoryData->pluck('voice_count')->toArray(),
        ];
    }

    /**
     * Get progress status distribution for the donut chart
     */
    private function getProgressData($filters = [])
    {
        // Create query with filters applied
        $query = Voice::query();
        $this->applyVoiceFilters($query, $filters);

        // Optimize to use single query instead of multiple count queries
        $progressData = $query->select(
            DB::raw('SUM(CASE WHEN progress = 1 THEN 1 ELSE 0 END) as open_count'),
            DB::raw('SUM(CASE WHEN progress = 2 THEN 1 ELSE 0 END) as progress_count'),
            DB::raw('SUM(CASE WHEN progress = 3 THEN 1 ELSE 0 END) as done_count'),
            DB::raw('SUM(CASE WHEN progress = 4 THEN 1 ELSE 0 END) as closed_count')
        )->first();

        $progressCounts = [
            'Issue' => $progressData->open_count ?? 0,
            'Root Cause Found' => $progressData->progress_count ?? 0,
            'In Progress' => $progressData->done_count ?? 0,
            'Closed' => $progressData->closed_count ?? 0,
        ];

        return [
            'labels' => array_keys($progressCounts),
            'counts' => array_values($progressCounts),
            'colors' => ['#dc3545', '#fd7e14', '#ffc107', '#28a745'] // Issue: red, Root cause found: orange, In Progress: yellow, Closed: green
        ];
    }

    /**
     * Get filter options for dashboard - aligned with voice page structure
     */
    private function getFilterOptions()
    {
        return [
            'users' => User::select('id', 'name', 'noreg', 'departemen', 'divisi', 'seksi', 'line', 'grp')->orderBy('name')->get(),
            'divisions' => User::select('divisi')->whereNotNull('divisi')->where('divisi', '!=', '')->distinct()->pluck('divisi')->sort()->values(),
            'departments' => User::select('departemen')->whereNotNull('departemen')->where('departemen', '!=', '')->distinct()->pluck('departemen')->sort()->values(),
            'sections' => User::select('seksi')->whereNotNull('seksi')->where('seksi', '!=', '')->distinct()->pluck('seksi')->sort()->values(),
            'lines' => User::select('line')->whereNotNull('line')->where('line', '!=', '')->distinct()->pluck('line')->sort()->values(),
            'groups' => User::select('grp')->whereNotNull('grp')->where('grp', '!=', '')->distinct()->pluck('grp')->sort()->values(),
            'categories' => Category::where('status', 'aktif')->orderBy('name')->get(['id', 'name'])
        ];
    }

    /**
     * Extract filters from request with consistent naming aligned with voice page
     */
    private function extractFilters(Request $request)
    {
        return [
            'month_year' => $request->get('month_year', now()->format('Y-m')),
            'search' => $request->get('search'),
            'user_id' => $request->get('user_id'),
            'divisi' => $request->get('divisi'),
            'departemen' => $request->get('departemen'),
            'seksi' => $request->get('seksi'),
            'line' => $request->get('line'),
            'grp' => $request->get('grp'),
            'category_id' => $request->get('category_id'),
            'progress' => $request->get('progress')
        ];
    }

    /**
     * Apply filters to voice query - enhanced version aligned with voice page
     */
    private function applyVoiceFilters($query, $filters, $isJoinQuery = false)
    {
        $tablePrefix = $isJoinQuery ? 'voice.' : '';

        // Apply time filter - always use voice.created_at to avoid ambiguity
        if (!empty($filters['month_year'])) {
            $date = $this->parseMonthYear($filters['month_year']);
            $query->whereBetween('voice.created_at', [
                $date->copy()->startOfMonth(),
                $date->copy()->endOfMonth()
            ]);
        }

        // Apply search filter (name or employee number)
        if (!empty($filters['search'])) {
            $this->addUserJoinIfNeeded($query, $isJoinQuery);
            $userTable = $isJoinQuery ? 'users_filter' : 'users';
            $searchTerm = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($userTable, $searchTerm) {
                $q->where("{$userTable}.name", 'like', $searchTerm)
                    ->orWhere("{$userTable}.noreg", 'like', $searchTerm);
            });
        }

        // Apply user-related filters
        if (!empty($filters['user_id'])) {
            $query->where('voice.id_user', $filters['user_id']);
        } elseif (
            !empty($filters['divisi']) || !empty($filters['departemen']) ||
            !empty($filters['seksi']) || !empty($filters['line']) || !empty($filters['grp'])
        ) {
            // Add user join if needed for organizational filtering
            $this->addUserJoinIfNeeded($query, $isJoinQuery);
            $userTable = $isJoinQuery ? 'users_filter' : 'users';

            if (!empty($filters['divisi'])) {
                $query->where("{$userTable}.divisi", $filters['divisi']);
            }
            if (!empty($filters['departemen'])) {
                $query->where("{$userTable}.departemen", $filters['departemen']);
            }
            if (!empty($filters['seksi'])) {
                $query->where("{$userTable}.seksi", $filters['seksi']);
            }
            if (!empty($filters['line'])) {
                $query->where("{$userTable}.line", $filters['line']);
            }
            if (!empty($filters['grp'])) {
                $query->where("{$userTable}.grp", $filters['grp']);
            }
        }

        // Apply remaining filters - always use voice table prefix to avoid ambiguity
        if (!empty($filters['category_id'])) {
            $query->where('voice.id_category', $filters['category_id']);
        }
        if (!empty($filters['progress'])) {
            $query->where('voice.progress', $filters['progress']);
        }
    }

    /**
     * Add user join to query if not already present
     */
    private function addUserJoinIfNeeded($query, $isJoinQuery)
    {
        // Get the SQL query string to check for existing joins
        $sql = $query->toSql();

        if (!$isJoinQuery) {
            // Check if we already have a basic users join
            if (!str_contains($sql, 'join `users` on `voice`.`id_user` = `users`.`id`')) {
                $query->leftJoin('users', 'voice.id_user', '=', 'users.id');
            }
        } else {
            // Check if we already have a users_filter join
            if (!str_contains($sql, 'join `users` as `users_filter` on `voice`.`id_user` = `users_filter`.`id`')) {
                $query->leftJoin('users as users_filter', 'voice.id_user', '=', 'users_filter.id');
            }
        }
    }

    /**
     * Legacy method - DEPRECATED
     * Use getDashboardSearchSuggestions() instead for proper structure
     */

    /**
     * Get filter data for AJAX requests - Enhanced to include chart data
     */
    public function getFilterData(Request $request)
    {
        $filters = $this->extractFilters($request);

        try {
            // Get filtered data for charts and cards
            $dashboardData = $this->getDashboardData($filters);

            // Get specific chart data for frontend
            $chartData = [
                'dailyData' => $this->getDailyData($filters['month_year'] ?? null, $filters),
                'categoryData' => $this->getCategoryData($filters),
                'progressData' => $this->getProgressData($filters),
                'podiumData'   => $this->getPodiumData($filters)
            ];

            // Merge dashboard data with chart data
            $responseData = array_merge($dashboardData, $chartData);

            return response()->json([
                'success' => true,
                'data' => $responseData
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard filter error: ' . $e->getMessage(), [
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error applying filters'
            ], 500);
        }
    }

    protected function getPodiumData($filters)
    {
        $result = [];

        // Get all active categories
        $categories = Category::where('status', 'aktif')->get();

        foreach ($categories as $category) {
            $query = Voice::with('user')->where('id_category', $category->id);

            // Apply month filter
            if (!empty($filters['month_year'])) {
                $date = $this->parseMonthYear($filters['month_year']);
                $query->whereBetween('created_at', [
                    $date->copy()->startOfMonth(),
                    $date->copy()->endOfMonth()
                ]);
            }

            // Apply other filters
            $this->applyVoiceFilters($query, $filters);

            // Determine scoring method based on category
            if ($category->id == 3) { // Quality Idea
                $podiumData = $query->selectRaw('id_user, SUM(COALESCE(score, 0)) as total_points')
                    ->groupBy('id_user')
                    ->orderByDesc('total_points')
                    ->having('total_points', '>', 0)
                    ->take(3)
                    ->get();
            } else {
                // Semua category lainnya pakai score
                $podiumData = $query->selectRaw('id_user, SUM(COALESCE(reward, 0)) as total_points')
                    ->groupBy('id_user')
                    ->orderByDesc('total_points')
                    ->having('total_points', '>', 0) // Hanya yang punya score
                    ->take(3)
                    ->get();
            }

            // Map data and ensure we have exactly 3 positions (fill with empty if needed)
            $mappedData = $podiumData->map(function ($item) {
                return [
                    'name' => $item->user->name ?? 'Unknown',
                    'points' => (int) $item->total_points
                ];
            })->toArray();

            // Fill empty positions if less than 3 users
            while (count($mappedData) < 3) {
                $mappedData[] = [
                    'name' => '-',
                    'points' => 0
                ];
            }

            $result[$category->id] = $mappedData;
        }

        return $result;
    }



    /**
     * Get search suggestions for dashboard search input with organizational hierarchy
     * This mirrors the voice page search suggestions functionality
     */
    public function getDashboardSearchSuggestions(Request $request)
    {
        $search = $request->input('search');
        $limit = $request->input('limit', 10);

        if (!$search || strlen($search) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Search term must be at least 2 characters'
            ]);
        }

        // Search for users using the same search scope as voice page
        $users = User::search($search)
            ->select('id', 'name', 'noreg', 'divisi', 'departemen', 'seksi', 'grp', 'line')
            ->limit($limit)
            ->get();

        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No suggestions found'
            ]);
        }

        // Format suggestions with hierarchy display similar to voice page
        $suggestions = $users->map(function ($user) {
            $hierarchyParts = array_filter([
                $user->divisi,
                $user->departemen,
                $user->seksi,
                $user->line,
                $user->grp
            ]);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'noreg' => $user->noreg,
                'display_text' => $user->name . ($user->noreg ? ' (' . $user->noreg . ')' : ''),
                'hierarchy_text' => implode(' → ', $hierarchyParts),
                'hierarchy' => [
                    'divisi' => $user->divisi,
                    'departemen' => $user->departemen,
                    'seksi' => $user->seksi,
                    'grp' => $user->grp,
                    'line' => $user->line
                ]
            ];
        });

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions,
            'count' => $users->count()
        ]);
    }

    /**
     * Search for users by name or employee number and return their organizational hierarchy
     * This mirrors the voice page user hierarchy search functionality
     */
    public function searchDashboardUserHierarchy(Request $request)
    {
        $search = $request->input('search');

        if (!$search) {
            return response()->json([
                'success' => false,
                'message' => 'Search term is required'
            ], 400);
        }

        // Search for users using the search scope
        $users = User::search($search)
            ->select('id', 'name', 'noreg', 'divisi', 'departemen', 'seksi', 'grp', 'line')
            ->get();

        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No users found'
            ]);
        }

        // If only one user found, return just their hierarchy
        if ($users->count() === 1) {
            $user = $users->first();
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'noreg' => $user->noreg,
                    'hierarchy' => [
                        'divisi' => $user->divisi,
                        'departemen' => $user->departemen,
                        'seksi' => $user->seksi,
                        'grp' => $user->grp,
                        'line' => $user->line
                    ]
                ]
            ]);
        }

        // If multiple users found, return all with their hierarchy
        $userHierarchies = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'noreg' => $user->noreg,
                'hierarchy' => [
                    'divisi' => $user->divisi,
                    'departemen' => $user->departemen,
                    'seksi' => $user->seksi,
                    'grp' => $user->grp,
                    'line' => $user->line
                ]
            ];
        });

        return response()->json([
            'success' => true,
            'users' => $userHierarchies,
            'count' => $users->count()
        ]);
    }

    private function getSubmittedUsers($filters = [])
    {
        $users = User::query();
        $this->applyUserFilters($users, $filters);

        $users = $users->withCount(['voices as idecount' => function ($query) use ($filters) {
            if (!empty($filters['month_year'])) {
                $date = $this->parseMonthYear($filters['month_year']);
                $query->whereBetween('created_at', [
                    $date->copy()->startOfMonth(),
                    $date->copy()->endOfMonth()
                ]);
            }

            if (!empty($filters['category_id'])) {
                $query->where('id_category', $filters['category_id']);
            }

            if (!empty($filters['progress'])) {
                $query->where('progress', $filters['progress']);
            }
        }])
            ->having('idecount', '>', 0)
            ->orderByDesc('idecount')
            ->get();

        return $users;
    }


    private function getUnsubmittedUsers($filters = [])
    {
        $users = User::query();
        $this->applyUserFilters($users, $filters);

        $users = $users->withCount(['voices as idecount' => function ($query) use ($filters) {
            if (!empty($filters['month_year'])) {
                $date = $this->parseMonthYear($filters['month_year']);
                $query->whereBetween('created_at', [
                    $date->copy()->startOfMonth(),
                    $date->copy()->endOfMonth()
                ]);
            }

            if (!empty($filters['category_id'])) {
                $query->where('id_category', $filters['category_id']);
            }

            if (!empty($filters['progress'])) {
                $query->where('progress', $filters['progress']);
            }
        }])
            ->havingRaw('idecount = 0 OR idecount IS NULL') // belum pernah submit
            ->orderBy('name')
            ->get();

        return $users;
    }


    private function applyUserFilters($query, $filters)
    {
        if (!empty($filters['divisi'])) {
            $query->where('divisi', $filters['divisi']);
        }
        if (!empty($filters['departemen'])) {
            $query->where('departemen', $filters['departemen']);
        }
        if (!empty($filters['seksi'])) {
            $query->where('seksi', $filters['seksi']);
        }
        if (!empty($filters['line'])) {
            $query->where('line', $filters['line']);
        }
        if (!empty($filters['grp'])) {
            $query->where('grp', $filters['grp']);
        }
        if (!empty($filters['search']) && strlen($filters['search']) >= 2) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('noreg', 'like', "%$search%");
            });
        }
    }
}
