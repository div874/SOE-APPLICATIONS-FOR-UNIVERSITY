<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\University;
use App\Models\LoanApplication;
use App\Models\Document;
use App\Models\Disbursement;
use App\Models\Notification;
use App\Models\CmsPage;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@btcs.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_admin' => true,
            ]
        );

        // 2. Create Universities
        $uni1 = University::firstOrCreate(['name' => 'Mander Portman Woodward (MPW)'], ['address' => 'London, UK']);
        $uni2 = University::firstOrCreate(['name' => 'DG College'], ['address' => 'Birmingham, UK']);
        
        $uniUser1 = User::updateOrCreate(['email' => 'mpw@btcs.com'], ['name' => 'MPW Admissions', 'password' => Hash::make('password'), 'role' => 'university', 'university' => $uni1->name]);
        $uniUser2 = User::updateOrCreate(['email' => 'dgcollege@btcs.com'], ['name' => 'DG College Admin', 'password' => Hash::make('password'), 'role' => 'university', 'university' => $uni2->name]);

        // 3. Create Banks
        $bank1 = User::updateOrCreate(['email' => 'barclays@btcs.com'], ['name' => 'Barclays Education Partner', 'password' => Hash::make('password'), 'role' => 'bank']);
        $bank2 = User::updateOrCreate(['email' => 'hsbc@btcs.com'], ['name' => 'HSBC Student Loans', 'password' => Hash::make('password'), 'role' => 'bank']);

        // 4. Create Students
        $students = collect([
            ['name' => 'Kiran More', 'email' => 'kiran@example.com'],
            ['name' => 'Divya Sharma', 'email' => 'divya@example.com'],
            ['name' => 'Aisha Khan', 'email' => 'aisha@example.com'],
            ['name' => 'John Smith', 'email' => 'john@example.com'],
            ['name' => 'Liam O\'Connor', 'email' => 'liam@example.com'],
        ])->map(function ($s) {
            return User::updateOrCreate(
                ['email' => $s['email']],
                ['name' => $s['name'], 'password' => Hash::make('password'), 'role' => 'student']
            );
        });

        // 5. Create CMS Pages
        CmsPage::truncate();
        CmsPage::insert([
            ['title' => 'Terms & Conditions', 'slug' => 'terms-and-conditions', 'content' => '<p>Terms of service.</p>', 'is_published' => true],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => '<p>Privacy policy.</p>', 'is_published' => true],
            ['title' => 'FAQ', 'slug' => 'faq', 'content' => '<p>Frequently Asked Questions.</p>', 'is_published' => true],
        ]);

        // 6. Create Loan Applications
        // Student 1: Under Review by Bank
        $app1 = LoanApplication::create([
            'user_id' => $students[0]->id, 'title' => 'Mr', 'firstname' => 'Kiran', 'surname' => 'More',
            'course' => 'MSc Computer Science', 'email' => $students[0]->email, 'mobile' => '07123456789',
            'status' => 'pending', 'admission_status' => 'Confirmed', 'bank_status' => 'Under Review',
            'credit_score' => 720, 'eligibility_rating' => 'High', 'co_signer_name' => 'Ravi More', 'co_signer_income' => 50000
        ]);

        // Student 2: Approved
        $app2 = LoanApplication::create([
            'user_id' => $students[1]->id, 'title' => 'Ms', 'firstname' => 'Divya', 'surname' => 'Sharma',
            'course' => 'MBA', 'email' => $students[1]->email, 'mobile' => '07987654321',
            'status' => 'Approved', 'admission_status' => 'Confirmed', 'bank_status' => 'Approved',
            'credit_score' => 780, 'eligibility_rating' => 'High', 'offer_amount' => 45000, 'interest_rate' => 5.5,
            'repayment_months' => 120, 'emi_amount' => 488.37, 'offer_status' => 'Accepted'
        ]);

        // Student 3: Pending Admin/University
        $app3 = LoanApplication::create([
            'user_id' => $students[2]->id, 'title' => 'Ms', 'firstname' => 'Aisha', 'surname' => 'Khan',
            'course' => 'BSc Nursing', 'email' => $students[2]->email, 'mobile' => '07444555666',
            'status' => 'pending', 'admission_status' => 'Pending Verification', 'bank_status' => 'Pending',
        ]);

        // Student 4: Rejected
        $app4 = LoanApplication::create([
            'user_id' => $students[3]->id, 'title' => 'Mr', 'firstname' => 'John', 'surname' => 'Smith',
            'course' => 'BA History', 'email' => $students[3]->email, 'mobile' => '07111222333',
            'status' => 'Rejected', 'admission_status' => 'Confirmed', 'bank_status' => 'Rejected',
            'credit_score' => 450, 'eligibility_rating' => 'Ineligible', 'bank_decision_notes' => 'Low credit score.'
        ]);

        // 7. Create Documents
        Document::create(['user_id' => $students[0]->id, 'filename' => 'passport_kiran.pdf', 'filepath' => 'docs/passport.pdf', 'status' => 'verified', 'verified_by' => $admin->id]);
        Document::create(['user_id' => $students[1]->id, 'filename' => 'transcripts_divya.pdf', 'filepath' => 'docs/transcript.pdf', 'status' => 'verified', 'verified_by' => $admin->id]);
        Document::create(['user_id' => $students[2]->id, 'filename' => 'id_aisha.pdf', 'filepath' => 'docs/id.pdf', 'status' => 'pending']);

        // 8. Create Disbursements for Approved App
        Disbursement::create([
            'loan_application_id' => $app2->id, 'tranche_name' => 'Tuition Fee - Sem 1',
            'amount' => 22500, 'scheduled_date' => now()->addDays(5), 'status' => 'Scheduled'
        ]);

        // 9. Create Notifications
        Notification::create(['user_id' => $students[0]->id, 'title' => 'Bank Review Started', 'message' => 'Your application is under review.', 'type' => 'info']);
        Notification::create(['user_id' => $students[1]->id, 'title' => 'Loan Approved!', 'message' => 'Your loan of £45,000 has been sanctioned.', 'type' => 'success']);
    }
}
