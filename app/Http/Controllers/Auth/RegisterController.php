<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'university' => 'nullable|string',
            'role' => 'nullable|string|in:student,university,bank',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'university' => $validated['university'] ?? 'IBC Manchester',
            'role' => $validated['role'] ?? 'student',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        if ($user->role === 'university') {
            return redirect()->route('university.dashboard');
        } elseif ($user->role === 'bank') {
            return redirect()->route('bank.dashboard');
        }

        return redirect('/home');
    }
}
