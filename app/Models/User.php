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
        'university_id',
        'role',
        'is_admin',
        'title',
        'firstname',
        'surname',
        'dob',
        'sex',
        'mobile',
        'house_no',
        'street',
        'town_city',
        'post_code',
        'country',
        'nationality',
        'country_birth',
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

    public function universityModel()
    {
        return $this->belongsTo(University::class, 'university_id');
    }
}
