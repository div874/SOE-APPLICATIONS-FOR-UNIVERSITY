<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('auth.login'); // Make sure this view exists
    }

    // Handle the login request
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($credentials)) {
            \App\Models\AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'User Login',
                'details' => 'User logged into the system.',
                'ip_address' => $request->ip(),
            ]);
            return redirect()->intended('/home'); // Redirect after successful login
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ]);
    }

    // Logout the user
    public function logout(Request $request)
    {
        if (Auth::check()) {
            \App\Models\AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'User Logout',
                'details' => 'User logged out of the system.',
                'ip_address' => $request->ip(),
            ]);
        }
        
        Auth::logout();
        return redirect('/');
    }
}


