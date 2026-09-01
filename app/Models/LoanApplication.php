<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', // The ID of the user applying for the loan
        'title',
        'firstname',
        'surname',
        'previous_surname',
        'preferred_name',
        'dob',
        'sex',
        'application_source',
        'how_hear',
        'manchester',  // Added field
        'last_school',  // Added field
        'house_no',  // Added field
        'street',  // Added field
        'town_city',  // Added field
        'post_code',  // Added field
        'country',  // Added field
        'email',  // Added field
        'mobile',  // Added field
        'phone',  // Added field
        'term_time_address',  // Added field
        'course',  // Added field
        'course_start',  // Added field
        'university',    // Target University for this application
        'university_id',
        'country_birth',  // Added field
        'nationality',  // Added field
        'dual_nationality',  // Added field
        'dateofentry',  // Added field
        'reside',  // Added field
        'current_passport',  // Added field
        'first_degree',  // Added field
        'gcses',  // Added field
        'english_language',  // Added field
        'last_attended',  // Added field
        'attend_street',  // Added field
        'attend_city',  // Added field
        'attend_country',  // Added field
        'attend_postcode',  // Added field
        'qualification',  // Added field
        'awarding',  // Added field
        'subject',  // Added field
        'grade',  // Added field
        'qualif_year',  // Added field
        'qualification_2',  // Added field
        'awarding_2',  // Added field
        'subject_2',  // Added field
        'grade_2',  // Added field
        'qualif_year_2',  // Added field
        'add_qualif_3',  // Added field
        'ref_title',  // Added field
        'ref_firstname',  // Added field
        'ref_surname',  // Added field
        'ref_email',  // Added field
        'ref_phone',  // Added field
        'ref_position',  // Added field
        'ref_role',  // Added field
        'ref_other',  // Added field
        'hard_disability',  // Added field
        'disabled_allowance',  // Added field
        'tution_fees_from',  // Added field
        'working',  // Added field
        'last_college',  // Added field
        'ethnicity',  // Added field
        'country_residence',  // Added field
        'been_care',  // Added field
        'signature',  // Added field
        'today_date',  // Added field
        'status',   // The status of the application (e.g., pending, approved, rejected)
        'offer_amount',
        'interest_rate',
        'repayment_months',
        'offer_status',
        'disbursement_status',
        'bank_name',
        'account_no',
        'ifsc_code',
    ];

     /**
     * Get the user that owns the loan application.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get disbursements for this loan application.
     */
    public function disbursements()
    {
        return $this->hasMany(Disbursement::class);
    }

    public function universityModel()
    {
        return $this->belongsTo(University::class, 'university_id');
    }
}

