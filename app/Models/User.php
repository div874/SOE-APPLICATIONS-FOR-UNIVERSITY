<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'university',
        'role',
        'is_admin',  // Ensure 'is_admin' is in the fillable properties
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',  // Casting 'is_admin' to boolean
    ];

    // Relationship to LoanApplications
    public function loanApplications()
    {
        return $this->hasMany(LoanApplication::class);
    }
}
