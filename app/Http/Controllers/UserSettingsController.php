<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class UserSettingsController extends Controller
{
    /**
     * Display user password management page.
     */
    public function index(Request $request)
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }

        // Get all roles for dropdown
        $roles = Role::orderBy('name')->get();

        // Get all unique departments and divisions for dropdowns
        $departments = User::select('departemen')
            ->whereNotNull('departemen')
            ->distinct()
            ->pluck('departemen')
            ->sort();

        $divisions = User::select('divisi')
            ->whereNotNull('divisi')
            ->distinct()
            ->pluck('divisi')
            ->sort();

        // Apply filters
        $users = User::with('role')
            ->when($request->search, function ($query) use ($request) {
                $query->search($request->search);
            })
            ->when($request->role_id, function ($query) use ($request) {
                $query->byRole($request->role_id);
            })
            ->when($request->department, function ($query) use ($request) {
                $query->byDepartment($request->department);
            })
            ->when($request->divisi, function ($query) use ($request) {
                $query->byDivision($request->divisi);
            })
            ->orderBy('name')
            ->get();  // Get all results - DataTables will handle pagination

        return view('settings.users', compact('users', 'roles', 'departments', 'divisions'));
    }

    /**
     * Update a user's password.
     */
    public function updatePassword(Request $request, $id)
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        // Validate request
        $validated = $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::min(6)
                    ->letters()
                    ->mixedCase()
                    ->numbers(),
            ],
            'confirm_action' => 'required|accepted'
        ]);

        try {
            $user = User::findOrFail($id);
            $user->password = Hash::make($validated['password']);
            $user->save();

            \Log::info('Password updated for user', [
                'target_user_id' => $user->id,
                'target_user_name' => $user->name,
                'admin_id' => Auth::id()
            ]);

            return redirect()->route('user.settings')
                ->with('success', "Password for {$user->name} has been reset successfully.");
        } catch (\Exception $e) {
            Log::error('Error resetting user password', [
                'user_id' => $id,
                'admin_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to reset password. Please try again.');
        }
    }

    /**
     * Get user details for AJAX requests.
     */
    public function getUserDetails($id)
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $user = User::with('role')->findOrFail($id);

            return response()->json([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'noreg' => $user->noreg,
                'role' => $user->role ? $user->role->name : null,
                'department' => $user->departemen,
                'division' => $user->divisi
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching user details', [
                'user_id' => $id
            ]);

            return response()->json(['error' => 'User not found'], 404);
        }
    }
}
