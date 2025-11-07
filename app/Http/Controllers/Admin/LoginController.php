<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /**
     * Show the admin login page
     */
    public function showLoginForm()
    {
        // Return admin login view
        return view('admin.candidates.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Clear any existing session (voter/admin)
        Session::flush();

        // Static admin credentials
        $adminUsername = 'admin';
        $adminPassword = '12345';

        if ($request->username === $adminUsername && $request->password === $adminPassword) {
            // Create a new admin session
            Session::put('is_admin', true);
            Session::put('admin_name', $adminUsername);

            return redirect()->route('candidates.index')
                ->with('success', 'Welcome Admin!');
        }

        return back()->with('error', 'Invalid admin credentials.');
    }

    /**
     * Handle admin logout
     */
    public function logout()
    {
        // Destroy only admin session keys
        Session::forget(['is_admin', 'admin_name']);
        Session::save();

        return redirect()->route('admin.login')
            ->with('success', 'You have logged out successfully.');
    }
}
