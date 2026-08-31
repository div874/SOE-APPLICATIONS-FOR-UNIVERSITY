<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LoanApplication;
use App\Models\User; // Make sure to import the User model

class LoanApplicationSeeder extends Seeder
{
    public function run()
    {
        // Create sample loan applications for existing users
        $users = User::all(); // Retrieve all users

        foreach ($users as $user) {
            LoanApplication::create([
                'user_id' => $user->id,
                'title' => 'Mr',
                'firstname' => 'Kiran',
                'surname' => 'More',
                'previous_surname' => 'More',
                'preferred_name' => 'Kiran',
                'dob' => '1996-01-10',  // Format YYYY-MM-DD for date
                'sex' => 'Male',
                'application_source' => 'Skillsoft Overseas Education',
                'how_hear' => 'Agent',
                'manchester' => 'Manchester',  // Added field
                'last_school' => 'ABC High School',  // Added field
                'house_no' => '123',  // Added field
                'street' => 'Main Street',  // Added field
                'town_city' => 'Manchester',  // Added field
                'post_code' => 'M1 3HU',  // Added field
                'country' => 'UK',  // Added field
                'email' => 'kiran@example.com',  // Ensure unique emails for each user
                'mobile' => '07123456789',  // Added field
                'phone' => '0161 123 4567',  // Added field
                'term_time_address' => '456 Another St, Manchester',  // Added field
                'course' => 'Software Engineering',  // Added field
                'course_start' => '2024-09-01',  // Added field
                'country_birth' => 'India',  // Added field
                'nationality' => 'Indian',  // Added field
                'dual_nationality' => 'N/A',  // Added field
                'dateofentry' => '2024-01-01',  // Added field
                'reside' => 'Yes',  // Added field
                'current_passport' => '123456789',  // Added field
                'first_degree' => 'B.Sc. Computer Science',  // Added field
                'gcses' => 'Maths, English',  // Added field
                'english_language' => 'IELTS',  // Added field
                'last_attended' => 'XYZ University',  // Added field
                'attend_street' => 'College Road',  // Added field
                'attend_city' => 'London',  // Added field
                'attend_country' => 'UK',  // Added field
                'attend_postcode' => 'EC1A 1BB',  // Added field
                'qualification' => 'A Level',  // Added field
                'awarding' => 'Edexcel',  // Added field
                'subject' => 'Mathematics',  // Added field
                'grade' => 'A',  // Added field
                'qualif_year' => '2014',  // Added field
                'qualification_2' => 'BTEC',  // Added field
                'awarding_2' => 'City & Guilds',  // Added field
                'subject_2' => 'IT',  // Added field
                'grade_2' => 'Distinction',  // Added field
                'qualif_year_2' => '2016',  // Added field
                'add_qualif_3' => 'N/A',  // Added field
                'ref_title' => 'Dr',  // Added field
                'ref_firstname' => 'John',  // Added field
                'ref_surname' => 'Doe',  // Added field
                'ref_email' => 'john.doe@example.com',  // Added field
                'ref_phone' => '07123456780',  // Added field
                'ref_position' => 'Professor',  // Added field
                'ref_role' => 'Advisor',  // Added field
                'ref_other' => 'N/A',  // Added field
                'hard_disability' => 'No',  // Added field
                'disabled_allowance' => 'None',  // Added field
                'tution_fees_from' => '2024-09-01',  // Added field
                'working' => 'Part-time',  // Added field
                'last_college' => 'XYZ College',  // Added field
                'ethnicity' => 'Asian',  // Added field
                'country_residence' => 'UK',  // Added field
                'been_care' => 'No',  // Added field
                'signature' => 'Kiran More',  // Added field
                'today_date' => now(),  // Added field with current date
                'status' => 'Application Received', // Default status
            ]);
        }
    }
}
