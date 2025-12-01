<?php

namespace App\Http\Controllers;

use App\Models\Voice;
use App\Models\Category;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;

class VoiceController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display the list of voice results with pagination
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page');
        }

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $hasAdminAccess = $loggedInUser->isAdmin() || $loggedInUser->isSuperAdmin();
        $categories = Category::getActive();

        // Extract search parameter
        $search = $request->input('search');

        $perPage = (int)($request->input('per_page', 5));
        $perPage = max(1, min($perPage, 100));

        $query = $this->getUsersQuery($request, $hasAdminAccess);

        // Apply search filter if provided using the search scope
        if ($search) {
            $query->search($search);
        }

        // Get paginated results and append all request parameters
        $users = $query->paginate($perPage)->appends($request->all());

        $voices = $this->getFilteredVoices($hasAdminAccess, $users, $request);
        $voiceCounts = $this->getVoiceCounts($categories, $hasAdminAccess, $users, $request);
        $data = $this->buildDataStructure($users, $categories, $voiceCounts, $voices);

        // Get filter options for admin users
        $filterOptions = $hasAdminAccess ? $this->getFilterOptions() : null;
        $departments = $filterOptions ? $filterOptions['departments'] : collect();
        $divisions = $filterOptions ? $filterOptions['divisions'] : collect();
        $sections = $filterOptions ? $filterOptions['sections'] : collect();
        $lines = $filterOptions ? $filterOptions['lines'] : collect();
        $groups = $filterOptions ? $filterOptions['groups'] : collect();

        return view('voice.index', compact(
            'data',
            'categories',
            'users',
            'voices',
            'perPage',
            'hasAdminAccess',
            'departments',
            'divisions',
            'sections',
            'lines',
            'groups',
            'search' // Pass search parameter to view
        ));
    }

    /**
     * Show the form for creating a new voice record
     */
    public function create()
    {
        $this->authorize('create', Voice::class);
        $categories = Category::getActive();
        $users = collect([Auth::user()]);

        return view('voice.create', compact('categories', 'users'));
    }

    public function store(Request $request)
    {
        $imagePath = null;
        $imagePathAfter = null;
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_category' => 'required|exists:categories,id',
            'issue' => 'required|string|max:255',
            'idea' => 'required|string|max:255',
            'progress' => 'required|integer|in:1,2,3,4',
            'gambar' => 'image|mimes:jpeg,png,jpg',
            'gambarAfter' => 'image|mimes:jpeg,png,jpg',
            'schedule' => ['nullable', 'date', 'after_or_equal:today'],
            'scheduled' => ['nullable', 'date', 'after_or_equal:today'],
            'reward' => 'integer|nullable',
            'score' => 'integer|nullable',
        ]);

        try {
            if ($request->hasFile('gambar')) {
                $imagePath = $request->file('gambar')->store('images', 'public');
            }
            if( $request->hasFile('gambarAfter')) {
                $imagePathAfter = $request->file('gambarAfter')->store('images', 'public');
            }
            $voice = Voice::create([
                'id_user' => $request->id_user,
                'id_category' => $request->id_category,
                'issue' => $request->issue,
                'idea' => $request->idea,
                'schedule' => $request->schedule,
                'pic' => $request->pic,
                'progress' => $request->progress,
                'gambar' => $imagePath,
                'gambarAfter'=> $imagePathAfter,
                'reward' => $request->reward ?? 0,
                'score' => $request->score ?? 0,
                'created_at' => now(),
                'pos'=> $request->pos,
                'line'=> $request->line,
                'donesch' => $request->scheduled,
                'jenis' => $request->jenis
            ]);
            return redirect()->route('voice.index', ['id' => $request->id_category])
                ->with('success', 'Voice record created successfully');
        } catch (Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to create voice record: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified voice record
     */
    public function showDetail($id)
    {
        $voice = Voice::with(['user', 'category'])->find($id);

        if (!$voice) {
            return redirect()->route('voice.index')->with('error', 'Voice record not found');
        }

        $this->authorize('view', $voice);
        return view('voice.show', compact('voice'));
    }

    /**
     * Show the form for editing the specified voice record
     */
    public function edit($id)
    {
        $voice = Voice::find($id);

        if (!$voice) {
            return redirect()->route('voice.index')->with('error', 'Voice record not found');
        }

        $this->authorize('update', $voice);

        $categories = Category::all();
        $user = collect([Auth::user()]);

        return view('voice.edit', compact('voice', 'categories', 'user'));
    }

    /**
     * Update the specified voice record
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_category' => 'required|exists:categories,id',
            'issue' => 'required|string|max:255',
            'idea' => 'required|string|max:255',
            'progress' => 'required|integer|in:1,2,3,4',
            'gambar' => 'image|mimes:jpeg,png,jpg',
            'gambarAfter' => 'image|mimes:jpeg,png,jpg',
            'reward' => 'integer|nullable',
            'score' => 'integer|nullable',
        ]);

        try {
            $voice = Voice::find($id);

            if (!$voice) {
                return redirect()->route('voice.index')->with('error', 'Voice record not found');
            }

            if ($request->hasFile('gambar')) {
                if ($voice->gambar) {
                    Storage::disk('public')->delete($voice->gambar);
                }
                $imagePath = $request->file('gambar')->store('images', 'public');
                $voice->gambar = $imagePath;
            }
            if ($request->hasFile('gambarAfter')) {
                if ($voice->gambarAfter) {
                    Storage::disk('public')->delete($voice->gambarAfter);
                }
                $imagePathAfter = $request->file('gambarAfter')->store('images', 'public');
                $voice->gambarAfter = $imagePathAfter;
            }


            $voice->issue = $request->issue;
            $voice->idea = $request->idea;
            $voice->schedule = $request->schedule;
            $voice->pic = $request->pic;
            $voice->progress = $request->progress;
            $voice->id_user = $request->id_user;
            $voice->id_category = $request->id_category;
            $voice->pos = $request->pos;
            $voice->line = $request->line;
            $voice->donesch = $request->scheduled;
            $voice->reward = $request->reward ?? 0;
            $voice->score = $request->score ?? 0;
            $voice->jenis = $request->jenis ?? 0;
            $voice->save();

            return redirect()->route('voice.index', ['id' => $voice->id_category])
                ->with('success', 'Voice record updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to update voice record: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified voice record
     */
    public function destroy($id)
    {
        $voice = Voice::find($id);

        if (!$voice) {
            return redirect()->route('voice.index')->with('error', 'Voice record not found');
        }

        $this->authorize('delete', $voice);

        try {
            $categoryId = $voice->id_category;
            if ($voice->gambar) {
                Storage::disk('public')->delete($voice->gambar);
            }
            if ($voice->gambarAfter) {
                Storage::disk('public')->delete($voice->gambarAfter);
            }
            $voice->delete();

            return redirect()->route('voice.index', ['id' => $categoryId])
                ->with('success', 'Voice deleted successfully');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete voice: ' . $e->getMessage());
        }
    }

    public function ajaxShowByCategory($id, $status = null, $userId = null)
    {
        try {
            if (!$id || $id === 'undefined' || $id === 'null') {
                throw new \Exception("Invalid category ID provided: {$id}");
            }

            $category = Category::findOrFail($id);
            /** @var User $loggedInUser */
            $loggedInUser = Auth::user();
            $hasAdminAccess = $loggedInUser->isAdmin() || $loggedInUser->isSuperAdmin();

            // Build voice query
            $voicesQuery = Voice::byCategory($id);

            // Apply month filter (created_at) when month_year is provided in the query string
            $monthYear = request()->input('month_year');
            if (!empty($monthYear) && strlen($monthYear) >= 7) {
                $year = substr($monthYear, 0, 4);
                $month = substr($monthYear, 5, 2);
                $voicesQuery->whereYear('created_at', '=', $year)
                            ->whereMonth('created_at', '=', $month);
            }

            // Apply access restrictions and filters
            if (!$hasAdminAccess) {
                // Regular users can only see their own voices
                $voicesQuery->byUser($loggedInUser->id);
                $selectedUser = $loggedInUser;
            } else if ($userId && $userId !== 'undefined' && $userId !== 'null') {
                // Admins can filter by user
                $voicesQuery->byUser($userId);
                $selectedUser = User::find($userId);
            } else {
                $selectedUser = null;
            }

            // Apply status filter
            if ($status) {
                if ($status === 'issue') {
                    $voicesQuery->issue();
                } elseif ($status === 'followup') {
                    $voicesQuery->followup();
                } elseif ($status === 'closed') {
                    $voicesQuery->closed();
                }
            }

            // Get voices with relationships
            $voices = $voicesQuery->with(['user', 'category'])->get();

            foreach ($voices as $voice) {
                // Format schedule date
                if ($voice->schedule) {
                    try {
                        $scheduleDate = Carbon::parse($voice->schedule);
                        $voice->formatted_schedule = $scheduleDate->format('d M Y');
                    } catch (\Exception $e) {
                        $voice->formatted_schedule = 'Invalid Date';
                    }
                } else {
                    $voice->formatted_schedule = '';
                }

                // Format due schedule date
                if ($voice->donesch) {
                    try {
                        $doneschDate = Carbon::parse($voice->donesch);
                        $voice->formatted_donesch = $doneschDate->format('d M Y');
                    } catch (\Exception $e) {
                        $voice->formatted_donesch = 'Invalid Date';
                    }
                } else {
                    $voice->formatted_donesch = '';
                }
            }

            // Get users based on access level
            $users = $hasAdminAccess ? User::orderBy('name')->get() : collect([$loggedInUser]);

            return view('voice.category-modal', compact('category', 'voices', 'users', 'selectedUser', 'status', 'hasAdminAccess'));
        } catch (\Exception $e) {
            Log::error('Error in ajaxShowByCategory: ' . $e->getMessage(), [
                'id' => $id,
                'status' => $status,
                'userId' => $userId
            ]);

            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->view('errors.ajax', [
                    'error' => "Category not found. The requested category (ID: {$id}) does not exist.",
                    'details' => 'Please check the category ID and try again.'
                ], 404);
            }

            return response()->view('errors.ajax', [
                'error' => 'An error occurred while loading the category data.',
                'details' => 'Please check server logs for more information.'
            ], 500);
        }
    }

    /**
     * Update voice progress via AJAX
     */
    public function updateProgress(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:voice,id',
            'progress' => 'required|integer|in:1,2,3,4',
        ]);

        try {
            $voice = Voice::find($request->id);
            $this->authorize('update', $voice);

            $voice->progress = $request->progress;
            $voice->save();

            return response()->json([
                'success' => true,
                'message' => 'Progress updated successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update progress: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getUserVoiceData(Request $request)
    {
        $userId = $request->input('user_id');
        $categoryId = $request->input('category_id');
        $folderType = $request->input('folder_type');

        /** @var User $currentUser */
        $currentUser = Auth::user();
        if (Auth::id() != $userId && !($currentUser->isAdmin() || $currentUser->isSuperAdmin())) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $query = Voice::byUser($userId)->byCategory($categoryId);

        switch ($folderType) {
            case 'issue':
                $query->issue();
                break;
            case 'followup':
                $query->followup();
                break;
            case 'closed':
                $query->closed();
                break;
        }

        $voices = $query->get();
        return response()->json($voices);
    }

    public function showVoiceDetails($id)
    {
        try {
            $voice = Voice::with(['user', 'category'])->findOrFail($id);
            $this->authorize('view', $voice);

            return view('voice.voice-details', compact('voice'));
        } catch (Exception $e) {
            return response()->view('errors.ajax', [
                'error' => 'Failed to load voice details',
                'details' => 'Please check server logs for more information.'
            ], 500);
        }
    }

private function getUsersQuery(Request $request, bool $hasAdminAccess)
    {
        $currentUserId = Auth::id();
        $monthYear = $request->month_year;
        $query = User::select('id', 'name', 'divisi', 'departemen', 'seksi', 'grp', 'line')
            ->withCount(['voices' => function ($query) use ($monthYear) {
                if ($monthYear) {
                    $query->whereYear('created_at', '=', substr($monthYear, 0, 4))
                        ->whereMonth('created_at', '=', substr($monthYear, 5, 2));
                }
            }]);

        if ($hasAdminAccess) {
            $query->orderByRaw("CASE WHEN id = ? THEN 0 ELSE 1 END", [$currentUserId])
                ->orderBy('voices_count', $request->input('direction', 'desc')); // Order by voices count

            if ($request->filled('divisi')) {
                $query->where('divisi', $request->divisi);
            }

            if ($request->filled('departemen')) {
                $query->where('departemen', $request->departemen);
            }

            if ($request->filled('seksi')) {
                $query->where('seksi', $request->seksi);
            }

            if ($request->filled('line')) {
                $query->where('line', $request->line);
            }

            if ($request->filled('grp')) {
                $query->where('grp', $request->grp);
            }
            if ($request->filled('seksi')) {
                $query->where('seksi', $request->seksi);
            }
        } else {
            $query->where('id', $currentUserId)
                ->orderBy('voices_count', $request->input('direction', 'desc')); // Order by voices count
        }

        return $query;
    }

    private function getFilteredVoices(bool $hasAdminAccess, $users, Request $request)
    {
        $voicesQuery = Voice::with(['user:id,name', 'category:id,name']);

        // Apply month filter (created_at) when month_year is provided (format YYYY-MM)
        $monthYear = $request->input('month_year');
        if (!empty($monthYear) && strlen($monthYear) >= 7) {
            $year = substr($monthYear, 0, 4);
            $month = substr($monthYear, 5, 2);
            $voicesQuery->whereYear('created_at', '=', $year)
                        ->whereMonth('created_at', '=', $month);
        }

        if (!$hasAdminAccess) {
            // Regular users can only see their own voices
            $voicesQuery->byUser(Auth::id());
        } else if ($users->isNotEmpty() && $request->filled('user_filter')) {
            // Admins can filter by user
            $voicesQuery->whereIn('id_user', $users->pluck('id'));
        }

        return $voicesQuery->get();
    }

    private function getVoiceCounts($categories, bool $hasAdminAccess, $users, Request $request)
    {
        $voiceCountsQuery = DB::table('voice')
            ->select('id_user', 'id_category')
            ->selectRaw('
                SUM(CASE WHEN progress IN (1, 2) THEN 1 ELSE 0 END) as issue_count,
                SUM(CASE WHEN progress = 3 THEN 1 ELSE 0 END) as followup_count,
                SUM(CASE WHEN progress = 4 THEN 1 ELSE 0 END) as closed_count,
                COUNT(*) as total
            ')
            ->whereIn('id_category', $categories->pluck('id'))
            ->groupBy('id_user', 'id_category');

        // Apply month filter (created_at) when month_year is provided
        $monthYear = $request->input('month_year');
        if (!empty($monthYear) && strlen($monthYear) >= 7) {
            $year = substr($monthYear, 0, 4);
            $month = substr($monthYear, 5, 2);
            $voiceCountsQuery->whereYear('created_at', '=', $year)
                              ->whereMonth('created_at', '=', $month);
        }

        if (!$hasAdminAccess) {
            // Regular users can only see counts for their own voices
            $voiceCountsQuery->where('id_user', Auth::id());
        } else if ($request->filled('user_filter') && $users->isNotEmpty()) {
            // Admins can filter counts by user
            $voiceCountsQuery->whereIn('id_user', $users->pluck('id'));
        }

        return $voiceCountsQuery->get()->groupBy('id_user');
    }
    private function buildDataStructure($users, $categories, $voiceCounts, $voices)
    {
        $data = [];

        foreach ($users as $user) {
            $categoryData = [];

            foreach ($categories as $category) {
                $countRow = $voiceCounts[$user->id] ?? collect([]);
                $categoryCount = $countRow->firstWhere('id_category', $category->id);

                $userVoices = $voices->where('id_user', $user->id)
                    ->where('id_category', $category->id);

                $categoryData[$category->id] = [
                    'issue_count' => $categoryCount->issue_count ?? 0,
                    'followup_count' => $categoryCount->followup_count ?? 0,
                    'closed_count' => $categoryCount->closed_count ?? 0,
                    'voices' => $userVoices,
                ];
            }

            $data[] = [
                'user' => $user,
                'categoryData' => $categoryData,
            ];
        }

        return $data;
    }

    private function getFilterOptions()
    {
        return [
            'divisions' => User::select('divisi')->whereNotNull('divisi')->distinct()->pluck('divisi'),
            'departments' => User::select('departemen')->whereNotNull('departemen')->distinct()->pluck('departemen'),
            'sections' => User::select('seksi')->whereNotNull('seksi')->distinct()->pluck('seksi'),
            'lines' => User::select('line')->whereNotNull('line')->distinct()->pluck('line'),
            'groups' => User::select('grp')->whereNotNull('grp')->distinct()->pluck('grp')
        ];
    }

    /**
     * Search for users by name or employee number and return their organizational hierarchy
     *
     * This endpoint is used by the voice index page to automatically update filter dropdowns
     * when a user searches by name or employee number (noreg). It returns the organizational
     * hierarchy (division, department, section, line, group) for the found user(s).
     *
     * @param Request $request The request containing the search parameter
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchUserHierarchy(Request $request)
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

    /**
     * Get search suggestions for users by name or employee number with organizational hierarchy
     *
     * This endpoint provides autocomplete suggestions as users type in the search field.
     * It returns user information along with their organizational hierarchy for display
     * in the suggestions dropdown.
     *
     * @param Request $request The request containing the search parameter
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSearchSuggestions(Request $request)
    {
        $search = $request->input('search');
        $limit = $request->input('limit', 10); // Default to 10 suggestions

        if (!$search || strlen($search) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Search term must be at least 2 characters'
            ]);
        }

        // Search for users using the search scope with limit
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

        // Format suggestions with hierarchy display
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
    public function updateScore(Request $request, $id)
    {
        $voice = Voice::findOrFail($id);
        $voice->score = $request->score;
        $voice->save();

        return redirect()->back()->with('success', 'Score updated successfully');
    }

    public function updateReward(Request $request, $id)
    {
        $voice = Voice::findOrFail($id);
        $voice->Reward = $request->reward;
        $voice->save();

        return redirect()->back()->with('success', 'Reward updated successfully');
    }

    public function updateResponse(Request $request, $id)
    {
        $voice = Voice::findOrFail($id);
        $voice->response = $request->response;
        $voice->save();

        return redirect()->back()->with('success', 'Response updated successfully');
    }
}
