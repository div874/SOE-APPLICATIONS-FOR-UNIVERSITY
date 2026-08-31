<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        // University Representative User
        User::create([
            'name' => 'IBC Manchester Representative',
            'email' => 'university@example.com',
            'password' => Hash::make('password123'),
            'university' => 'IBC Manchester',
            'role' => 'university',
            'is_admin' => false,
        ]);

        // Bank Partner User
        User::create([
            'name' => 'Barclays Education Bank Partner',
            'email' => 'bank@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bank',
            'is_admin' => false,
        ]);

        // Student user
        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('password123'),
            'university' => 'IBC Manchester',
            'role' => 'student',
            'is_admin' => false,
        ]);
    }
}

