<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CategoriesController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index()
    {
        // Check if user has Super Admin permission
        if (!Auth::user()->isSuperAdmin()) {
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }

        try {
            // Get all categories with proper ordering
            $categories = Category::orderBy('name', 'asc')->get();

            return view('categories.index', compact('categories'));
        } catch (Exception $e) {
            Log::error('Error fetching categories: ' . $e->getMessage(), [
                'user_id' => auth()->id()
            ]);
            return redirect()->route('home')->with('error', 'Failed to load categories.');
        }
    }

    /**
     * Show the form for creating a new category - Not used with modal approach
     */
    public function create()
    {
        // This method is no longer needed with modal approach but kept for backward compatibility
        return redirect()->route('categories.index');
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name',
            // Remove description and icon validations if not needed
        ]);

        if ($validator->fails()) {
            // Return validation errors for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $category = Category::create([
                'name' => $request->name,
                'status' => 'aktif', // Default to active
                // Remove description and icon fields
            ]);

            Log::info('Category created', [
                'id' => $category->id,
                'name' => $category->name,
                'created_by' => Auth::id() ?? 'Unknown'
            ]);

            // Return response based on request type
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Category created successfully',
                    'category' => $category
                ]);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Category created successfully');
        } catch (Exception $e) {
            Log::error('Error creating category: ' . $e->getMessage(), [
                'name' => $request->name,
                'user_id' => auth()->id()
            ]);

            // Return error response based on request type
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create category'
                ], 500);
            }

            return redirect()->route('categories.index')
                ->withInput()
                ->with('error', 'Failed to create category');
        }
    }

    /**
     * Show the form for editing a category - Not used with modal approach
     */
    public function edit($id)
    {
        // This method is no longer needed with modal approach but kept for backward compatibility
        return redirect()->route('categories.index');
    }

    /**
     * Update a category
     */
    public function update(Request $request, $id)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            // Remove description and icon validations if not needed
            'status' => 'nullable|in:aktif,non-aktif',
        ]);

        if ($validator->fails()) {
            // Return validation errors for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $category = Category::findOrFail($id);

            // Update category attributes
            $category->name = $request->name;
            // Remove description update

            if ($request->has('status')) {
                $category->status = $request->status;
            }

            $category->save();

            Log::info('Category updated', [
                'id' => $category->id,
                'name' => $category->name,
                'updated_by' => Auth::id() ?? 'Unknown'
            ]);

            // Return response based on request type
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Category updated successfully',
                    'category' => $category
                ]);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Category updated successfully');
        } catch (Exception $e) {
            Log::error('Error updating category: ' . $e->getMessage(), [
                'category_id' => $id,
                'user_id' => auth()->id()
            ]);

            // Return error response based on request type
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update category'
                ], 500);
            }

            return redirect()->route('categories.index')
                ->withInput()
                ->with('error', 'Failed to update category');
        }
    }

    /**
     * Update category status via AJAX
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:aktif,non-aktif',
        ]);

        try {
            $category = Category::findOrFail($id);
            $category->status = $request->status;
            $category->save();

            Log::info('Category status updated', [
                'id' => $category->id,
                'name' => $category->name,
                'status' => $request->status,
                'updated_by' => Auth::id() ?? 'Unknown'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category status updated successfully.'
            ]);
        } catch (Exception $e) {
            Log::error('Error updating category status: ' . $e->getMessage(), [
                'category_id' => $id,
                'user_id' => auth()->id()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update category status.'
            ], 500);
        }
    }

    /**
     * Delete a category
     */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);

            // Check if category has related voices
            if ($category->voices()->count() > 0) {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot delete category: It has associated voice records.'
                    ], 422);
                }

                return redirect()->route('categories.index')
                    ->with('error', 'Cannot delete category: It has associated voice records.');
            }

            $category->delete();

            Log::info('Category deleted', [
                'id' => $id,
                'name' => $category->name,
                'deleted_by' => Auth::id() ?? 'Unknown'
            ]);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Category deleted successfully'
                ]);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Category deleted successfully');
        } catch (Exception $e) {
            Log::error('Error deleting category: ' . $e->getMessage(), [
                'category_id' => $id,
                'user_id' => auth()->id()
            ]);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete category'
                ], 500);
            }

            return redirect()->route('categories.index')
                ->with('error', 'Failed to delete category');
        }
    }
}
