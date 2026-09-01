<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request, $role)
    {
        $users = User::where('role', $role)->get();
        
        $title = ucfirst($role) . ' Management';
        if ($role == 'bank') $title = 'Loan Partner Management';

        return view('admin.users.index', compact('users', 'role', 'title'));
    }

    public function create(Request $request, $role)
    {
        $universities = \App\Models\University::where('status', 'active')->get();
        return view('admin.users.create', compact('role', 'universities'));
    }

    public function store(Request $request, $role)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:student,university,bank,admin',
            'university_id' => 'nullable|exists:universities,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'university_id' => $request->university_id,
            'is_admin' => $request->role === 'admin',
        ]);

        return redirect()->route('admin.users.index', ['role' => $request->role])->with('success', 'User created successfully.');
    }

    public function edit(Request $request, $role, User $user)
    {
        $universities = \App\Models\University::where('status', 'active')->get();
        return view('admin.users.edit', compact('user', 'universities'));
    }

    public function update(Request $request, $role, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'university_id' => 'nullable|exists:universities,id',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->university_id = $request->university_id;

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index', ['role' => $user->role])->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, $role, User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index', ['role' => $role])->with('success', 'User deleted successfully.');
    }
}
