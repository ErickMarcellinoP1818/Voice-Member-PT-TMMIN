<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoiceController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RolePrivilageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\UserSettingsController;
use App\Http\Controllers\ThemeController;

// Public routes (no auth required)
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'loginProcess'])->name('login.process');

// Theme routes (can be accessed without auth for guest users)
Route::get('/api/theme', [ThemeController::class, 'getTheme'])->name('theme.get');
Route::post('/api/theme', [ThemeController::class, 'setTheme'])->name('theme.set');
Route::post('/api/theme/toggle', [ThemeController::class, 'toggleTheme'])->name('theme.toggle');

// All other routes require authentication
Route::middleware(['auth'])->group(function () {
    // Update logout route to accept both GET and POST methods
    Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard (home) route
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/home', [HomeController::class, 'index'])->name('dashboard');

    // User settings routes
    Route::get('/settings', [LoginController::class, 'showSettings'])->name('settings');
    Route::post('/settings/update-password', [LoginController::class, 'updatePassword'])->name('update.password');

    // Voice routes
    Route::get('/voice', [VoiceController::class, 'index'])->name('voice.index');
    Route::resource('voice', VoiceController::class);
    Route::get('/voice/category/{id}/{status?}/{user_id?}', [VoiceController::class, 'showByCategory'])->name('voice.showByCategory');
    Route::post('/voice/update-progress', [VoiceController::class, 'updateProgress'])->name('voice.updateProgress');
    Route::get('/voice/ajax/category/{id}/{status}/{user_id?}', [VoiceController::class, 'ajaxShowByCategory'])->name('voice.ajaxShowByCategory');
    Route::get('/voice/get-user-data', [VoiceController::class, 'getUserVoiceData'])->name('voice.getUserData');
    Route::get('/voice/filter', [VoiceController::class, 'filterList'])->name('voice.filter');
    Route::get('/voice/{id}/details', [VoiceController::class, 'showVoiceDetails'])->name('voice.details');

    // Voice detail route (alternative URL)
    Route::get('/voice-details/{id}', [App\Http\Controllers\VoiceController::class, 'showVoiceDetails'])->name('voice.details.alt');

    // Add route alias for backward compatibility
    Route::get('/list-hasil', [VoiceController::class, 'index'])->name('listHasil');

    // Categories routes
    Route::resource('categories', CategoriesController::class)->except(['show']);
    Route::post('/categories/{id}/status', [CategoriesController::class, 'updateStatus'])->name('categories.updateStatus');

    // Role management routes
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::get('/roles/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Privilege routes
    Route::get('/privileges', function () {
        return view('privileges.disabled');
    })->name('privileges.index');

    Route::post('/privileges', function () {
        return redirect()->route('home')->with('info', 'Role privileges functionality has been disabled.');
    })->name('privileges.storeOrUpdate');

    // Role Privileges Routes
    Route::get('/api/roles/{role}/privileges', [RolePrivilageController::class, 'getRolePrivileges'])->name('api.role.privileges');

    // User role management routes (Super Admin only)
    Route::get('/users/roles', [UserRoleController::class, 'index'])->name('users.roles');
    Route::post('/users/{id}/role', [UserRoleController::class, 'updateRole'])->name('users.role.update');
    Route::post('/users/roles/batch', [UserRoleController::class, 'batchUpdate'])->name('users.roles.batch');

    // User settings routes (super admin only)
    Route::get('/users/settings', [UserSettingsController::class, 'index'])->name('user.settings');
    Route::post('/users/{id}/password', [UserSettingsController::class, 'updatePassword'])->name('user.password.update');
    Route::get('/users/{id}/details', [UserSettingsController::class, 'getUserDetails'])->name('user.details');

    // Regular user password change
    Route::post('/update-password', [LoginController::class, 'updatePassword'])->name('settings.update.password');

    // Dashboard API routes
    Route::get('/dashboard/daily-data', [HomeController::class, 'getDailyChartData'])->name('dashboard.daily.data');
    Route::get('/dashboard/progress-breakdown', [HomeController::class, 'getProgressBreakdownData'])->name('dashboard.progress.breakdown');
    Route::get('/dashboard/category-breakdown', [HomeController::class, 'getCategoryBreakdownData'])->name('dashboard.category.breakdown');
    Route::get('/dashboard/card-data', [HomeController::class, 'getCardData'])->name('dashboard.card.data');

    // Search API routes
    Route::get('/api/search-user-hierarchy', [VoiceController::class, 'searchUserHierarchy'])->name('api.search.user.hierarchy');
    Route::get('/api/search-suggestions', [VoiceController::class, 'getSearchSuggestions'])->name('api.search.suggestions');

    // Dashboard specific API routes
    Route::get('/api/dashboard/search-suggestions', [HomeController::class, 'getDashboardSearchSuggestions'])->name('api.dashboard.search.suggestions');
    Route::get('/api/dashboard/search-user-hierarchy', [HomeController::class, 'searchDashboardUserHierarchy'])->name('api.dashboard.search.user.hierarchy');
    Route::get('/api/dashboard/filter-data', [HomeController::class, 'getFilterData'])->name('api.dashboard.filter.data');

    // Test route for URL debugging
    Route::get('/test-urls', function() {
        return view('test-urls');
    })->name('test.urls');

    // Test route for authentication and API testing
    Route::get('/auth-api-test', function() {
        return view('auth-api-test');
    })->name('auth.api.test');
});
Route::post('/voices/{id}/update-score', [VoiceController::class, 'updateScore'])->name('voices.updateScore');
Route::post('/voices/{id}/update-reward', [VoiceController::class, 'updateReward'])->name('voices.updateReward');
Route::post('/voices/{id}/update-response', [VoiceController::class, 'updateResponse'])->name('voices.updateResponse');

