<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->string('firstname')->nullable();
            $table->string('surname')->nullable();
            $table->string('previous_surname')->nullable();
            $table->string('preferred_name')->nullable();
            $table->date('dob')->nullable();  // Changed to date for proper date handling
            $table->enum('sex', ['Male', 'Female', 'Other'])->nullable();
            $table->string('application_source')->nullable();
            $table->string('how_hear')->nullable();
            $table->string('manchester')->nullable();
            $table->string('last_school')->nullable();
            $table->string('house_no')->nullable();
            $table->string('street')->nullable();
            $table->string('town_city')->nullable();
            $table->string('post_code')->nullable();
            $table->string('country')->nullable();
            $table->string('email')->unique();
            $table->string('mobile')->nullable();
            $table->string('phone')->nullable();
            $table->string('term_time_address')->nullable();
            $table->string('course')->nullable();
            $table->string('course_start')->nullable();
            $table->string('country_birth')->nullable();
            $table->string('nationality')->nullable();
            $table->string('dual_nationality')->nullable();
            $table->date('dateofentry')->nullable();
            $table->string('reside')->nullable();
            $table->string('current_passport')->nullable();
            $table->string('first_degree')->nullable();
            $table->string('gcses')->nullable();
            $table->string('english_language')->nullable();
            $table->string('last_attended')->nullable();
            $table->string('attend_street')->nullable();
            $table->string('attend_city')->nullable();
            $table->string('attend_country')->nullable();
            $table->string('attend_postcode')->nullable();
            $table->string('qualification')->nullable();
            $table->string('awarding')->nullable();
            $table->string('subject')->nullable();
            $table->string('grade')->nullable();
            $table->string('qualif_year')->nullable();
            $table->string('qualification_2')->nullable();
            $table->string('awarding_2')->nullable();
            $table->string('subject_2')->nullable();
            $table->string('grade_2')->nullable();
            $table->string('qualif_year_2')->nullable();
            $table->string('add_qualif_3')->nullable();
            $table->string('ref_title')->nullable();
            $table->string('ref_firstname')->nullable();
            $table->string('ref_surname')->nullable();
            $table->string('ref_email')->nullable();
            $table->string('ref_phone')->nullable();
            $table->string('ref_position')->nullable();
            $table->string('ref_role')->nullable();
            $table->string('ref_other')->nullable();
            $table->string('hard_disability')->nullable();
            $table->string('disabled_allowance')->nullable();
            $table->string('tution_fees_from')->nullable();
            $table->string('working')->nullable();
            $table->string('last_college')->nullable();
            $table->string('ethnicity')->nullable();
            $table->string('country_residence')->nullable();
            $table->string('been_care')->nullable();
            $table->string('signature')->nullable();
            $table->date('today_date')->nullable();
            $table->enum('status', [
                'Application Received',
                'Initial Screening',
                'Pending Student Documentation',
                'Submitted to Loan Provider',
                'Awaiting Provider Feedback',
                'In Negotiation',
                'Pending Final Documentation',
                'Approved',
                'Disbursement in Progress',
                'Completed - Closed by Provider',
                'Application Withdrawn by Student',
                'Rejected',
                'Inactive'
            ])->default('Application Received');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('loan_applications');
    }
}
