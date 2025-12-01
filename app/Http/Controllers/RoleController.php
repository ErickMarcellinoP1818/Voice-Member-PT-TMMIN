<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }

        $roles = Role::orderBy('name')->get();
        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        return view('roles.create');
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request)
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Validate request
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name'
        ]);

        try {
            $role = Role::create([
                'name' => $validated['name']
            ]);

            Log::info('Role created', [
                'role_id' => $role->id,
                'role_name' => $role->name,
                'created_by' => Auth::id()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Role created successfully',
                    'role' => $role
                ]);
            }

            return redirect()->route('roles.index')
                ->with('success', 'Role created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating role', [
                'name' => $validated['name'],
                'created_by' => Auth::id()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create role'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to create role');
        }
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('roles.edit', compact('role'));
    }

    /**
     * Update the specified role.
     */
    public function update(Request $request, $id)
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Validate request
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id
        ]);

        try {
            $role = Role::findOrFail($id);
            $oldName = $role->name;
            $role->name = $validated['name'];
            $role->save();

            Log::info('Role updated', [
                'role_id' => $role->id,
                'old_name' => $oldName,
                'new_name' => $role->name,
                'updated_by' => Auth::id()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Role updated successfully',
                    'role' => $role
                ]);
            }

            return redirect()->route('roles.index')
                ->with('success', 'Role updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating role', [
                'role_id' => $id,
                'name' => $validated['name'],
                'updated_by' => Auth::id()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update role'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to update role');
        }
    }

    /**
     * Remove the specified role.
     */
    public function destroy($id)
    {
        // Check if user has permission
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $role = Role::findOrFail($id);

            // Check if the role has users
            $usersCount = User::where('role_id', $id)->count();
            if ($usersCount > 0) {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot delete role: {$role->name} is assigned to {$usersCount} users."
                    ], 422);
                }

                return redirect()->back()
                    ->with('error', "Cannot delete role: {$role->name} is assigned to {$usersCount} users.");
            }

            // Check if it's a protected role (Super Admin or Admin)
            if ($role->name === 'Super Admin' || $role->name === 'Admin') {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot delete protected role: {$role->name}."
                    ], 422);
                }

                return redirect()->back()
                    ->with('error', "Cannot delete protected role: {$role->name}.");
            }

            $roleName = $role->name;
            $role->delete();

            Log::info('Role deleted', [
                'role_id' => $id,
                'role_name' => $roleName,
                'deleted_by' => Auth::id()
            ]);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Role deleted successfully'
                ]);
            }

            return redirect()->route('roles.index')
                ->with('success', 'Role deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting role', [
                'role_id' => $id,
                'deleted_by' => Auth::id()
            ]);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete role'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to delete role');
        }
    }
}
