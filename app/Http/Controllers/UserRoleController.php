<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserRoleController extends Controller
{
    /**
     * Display the user roles management page.
     */
    public function index(Request $request)
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }

        // Get all roles for dropdown
        $roles = Role::orderBy('name')->get();

        // Apply filters
        $users = User::with('role')
            ->when($request->search, function ($query) use ($request) {
                $query->search($request->search);
            })
            ->when($request->role, function ($query) use ($request) {
                $query->byRole($request->role);
            })
            ->when($request->department, function ($query) use ($request) {
                $query->byDepartment($request->department);
            })
            ->orderBy('name')
            ->get();

        return view('roles.users', compact('users', 'roles'));
    }

    /**
     * Update a specific user's role.
     */
    public function updateRole(Request $request, $id)
    {
        // Validate request
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id'
        ]);

        try {
            $user = User::findOrFail($id);
            $user->role_id = $validated['role_id'];
            $user->save();

            $role = Role::find($validated['role_id']);

            Log::info('User role updated', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'old_role_id' => $user->getOriginal('role_id'),
                'new_role_id' => $validated['role_id'],
                'updated_by' => Auth::id()
            ]);

            return redirect()->route('users.roles')
                ->with('success', "Role for {$user->name} updated to {$role->name}");
        } catch (\Exception $e) {
            Log::error('Error updating user role', [
                'user_id' => $id,
                'role_id' => $validated['role_id'],
                'updated_by' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update user role');
        }
    }

    /**
     * Batch update user roles.
     */
    public function batchUpdate(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'user_roles' => 'required|array',
            'user_roles.*' => 'exists:roles,id'
        ]);

        $successCount = 0;
        $errorCount = 0;

        foreach ($validated['user_roles'] as $userId => $roleId) {
            try {
                if (empty($roleId)) {
                    continue;
                }

                $user = User::find($userId);

                if ($user) {
                    $user->role_id = $roleId;
                    $user->save();
                    $successCount++;

                    Log::info('User role updated in batch', [
                        'user_id' => $userId,
                        'user_name' => $user->name,
                        'old_role_id' => $user->getOriginal('role_id'),
                        'new_role_id' => $roleId,
                        'updated_by' => Auth::id()
                    ]);
                } else {
                    $errorCount++;
                }
            } catch (\Exception $e) {
                $errorCount++;
                Log::error('Error in batch role update', [
                    'user_id' => $userId,
                    'role_id' => $roleId,
                    'updated_by' => Auth::id()
                ]);
            }
        }

        $message = "{$successCount} user roles updated successfully.";
        if ($errorCount > 0) {
            $message .= " {$errorCount} updates failed.";
        }

        return redirect()->route('users.roles')
            ->with('success', $message);
    }
}
