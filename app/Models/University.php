<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email_domain',
        'address',
        'contact_number',
        'status',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function loanApplications()
    {
        return $this->hasMany(LoanApplication::class);
    }
}
