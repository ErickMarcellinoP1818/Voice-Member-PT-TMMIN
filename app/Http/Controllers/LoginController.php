<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        } else {
            return view('auth.login');  // Changed from 'login' to 'auth.login'
        }
    }

    public function loginProcess(Request $request)
    {
        // Find the user by noreg (or email if that's what your application uses)
        $user = User::where('noreg', $request->noreg)->first();

        // If we found a user
        if ($user) {
            // For plaintext or non-bcrypt passwords, rehash them properly
            if (password_needs_rehash($user->password, PASSWORD_BCRYPT)) {
                // Update the user's password with a proper bcrypt hash
                $user->password = Hash::make($request->password);
                $user->save();
            }

            // Now attempt to login with credentials
            $credentials = [
                'noreg' => $request->noreg,
                'password' => $request->password
            ];

            if (Auth::attempt($credentials)) {
                $redirectTo = $user->hasAdminAccess() ? 'home' : 'voice.index';
                return redirect()->route($redirectTo)->with('success', 'Selamat datang ' . $user->name);
            }
        }

        // Failed login
        return redirect()->route('login')->with('error', 'Noreg atau password salah');
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect('/login')->with('success', 'Anda telah logout');
    }

    /**
     * Show the settings page for password change
     */
    public function showSettings()
    {
        // If not logged in, redirect to login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.settings');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6',
            'password_confirmation' => 'required|same:password'
        ]);

        try {
            Auth::user()->update([
                'password' => Hash::make($request->password)
            ]);

            // Return to the referring page with a success parameter
            return redirect()->back()->with('success', 'Password successfully updated');
        } catch (\Exception $e) {
            // Return to the referring page with an error parameter
            return redirect()->back()->with('error', 'Failed to update password: ' . $e->getMessage());
        }
    }
}
