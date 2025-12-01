<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ThemeController extends Controller
{
    /**
     * Get current user's theme preference
     */
    public function getTheme()
    {
        // Get from session regardless of auth status, default to 'light'
        $theme = Session::get('user_theme', 'light');

        return response()->json([
            'theme' => $theme,
            'success' => true
        ]);
    }

    /**
     * Set user's theme preference
     */
    public function setTheme(Request $request)
    {
        $validator = validator($request->all(), [
            'theme' => 'required|in:light,dark'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $theme = $request->input('theme');

        // Store in session for both authenticated and guest users
        Session::put('user_theme', $theme);

        if (Auth::check()) {
            // Optional: Store in database for persistent preference
            // Auth::user()->update(['theme_preference' => $theme]);
        }

        return response()->json([
            'success' => true,
            'theme' => $theme,
            'message' => 'Theme preference updated successfully'
        ]);
    }

    /**
     * Toggle between light and dark theme
     */
    public function toggleTheme()
    {
        $currentTheme = Session::get('user_theme', 'light');
        $newTheme = $currentTheme === 'light' ? 'dark' : 'light';

        // Store in session regardless of auth status
        Session::put('user_theme', $newTheme);

        return response()->json([
            'success' => true,
            'theme' => $newTheme,
            'message' => 'Theme toggled successfully'
        ]);
    }
}
