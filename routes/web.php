<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanApplicationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DocumentController;
use App\Models\LoanApplication;


// Default welcome route
Route::get('/', function () {
    return view('welcome'); });

// Login Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);

// Registration Routes
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Home route for authenticated users
Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

// Logout route
Route::post('logout', [LoginController::class, 'logout'])->name('logout');


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\BankController;

Route::group(['middleware' => 'auth'], function () {
    // Bank Partner Portal Routes
    Route::get('/bank/dashboard', [BankController::class, 'dashboard'])->name('bank.dashboard');
    Route::get('/bank/export', [BankController::class, 'exportCsv'])->name('bank.export');
    Route::post('/bank/bulk-action', [BankController::class, 'bulkUpdate'])->name('bank.bulkUpdate');
    
    Route::get('/bank/application/{id}/assessment', [BankController::class, 'assessment'])->name('bank.assessment');
    Route::post('/bank/application/{id}/assessment', [BankController::class, 'updateAssessment'])->name('bank.updateAssessment');
    Route::post('/bank/application/{id}/decision', [BankController::class, 'updateDecision'])->name('bank.updateDecision');
    Route::get('/bank/disbursements', [BankController::class, 'disbursements'])->name('bank.disbursements');
    Route::post('/bank/disbursement/{id}/release', [BankController::class, 'releaseDisbursement'])->name('bank.releaseDisbursement');

    // University Portal Routes
    Route::get('/university/dashboard', [UniversityController::class, 'dashboard'])->name('university.dashboard');
    Route::get('/university/student/{id}', [UniversityController::class, 'studentDetail'])->name('university.student');
    Route::post('/university/student/{id}/admission', [UniversityController::class, 'updateAdmission'])->name('university.admission');
    Route::post('/university/student/{id}/recommendation', [UniversityController::class, 'updateRecommendation'])->name('university.recommendation');
    Route::post('/university/document/{id}/verify', [UniversityController::class, 'verifyDocument'])->name('university.verifyDocument');
    Route::post('/university/student/{id}/enrollment', [UniversityController::class, 'updateEnrollment'])->name('university.enrollment');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications', [NotificationController::class, 'store'])->name('notifications.store');

    // Disbursement Routes
    Route::get('/disbursement', [DisbursementController::class, 'index'])->name('disbursement.index');
    Route::post('/disbursement/bank/{id}', [DisbursementController::class, 'updateBankDetails'])->name('disbursement.bank');

    // Loan Offer Routes
    Route::post('/application/{id}/issue-offer', [LoanApplicationController::class, 'issueOffer'])->name('loan.issueOffer');
    Route::post('/application/{id}/respond-offer', [LoanApplicationController::class, 'respondOffer'])->name('loan.respondOffer');

    // Loan Routes for Admin and Student
    Route::get('/application', [LoanApplicationController::class, 'index'])->name('loan.index'); // Show all applications for both Admin and Student
    Route::get('/application/create', [LoanApplicationController::class, 'create'])->name('loan.create'); // Show form to create a new application
    Route::post('/application', [LoanApplicationController::class, 'store'])->name('loan.store'); // Submit the loan application
    Route::get('/application/{id}', [LoanApplicationController::class, 'show'])->name('loan.show'); // Show loan application details
    Route::put('/application/{loan}', [LoanApplicationController::class, 'update'])->name('loan.update'); // Update loan application status
    Route::get('/email-preview', function () {
        // Fetch the latest application from the database
        $application = LoanApplication::latest()->first();

        if (!$application) {
            return "No loan application found in the database.";
        }

        // Prepare the data for the email template
        $applicationData = [
            'id' => $application->id,
            'title' => $application->title ?? 'N/A',
            'firstname' => $application->firstname ?? 'N/A',
            'surname' => $application->surname ?? 'N/A',
            'course' => $application->course ?? 'N/A',
            'email' => $application->email ?? 'N/A',
            'mobile' => $application->mobile ?? 'N/A',
        ];

        // Render the email template with the application data
        return view('emails.loan_application_submitted', ['applicationData' => $applicationData]);
    });

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents/upload', [DocumentController::class, 'upload'])->name('documents.upload');
    Route::get('/documents/view/{id}', [DocumentController::class, 'view'])->name('documents.view');
    Route::delete('/documents/delete/{id}', [DocumentController::class, 'delete'])->name('documents.delete');
    // routes/web.php
    Route::get('/admin/documents/application/{applicationId}', [DocumentController::class, 'showUserDocumentsForAdmin'])->name('documents.admin.user');


    // Admin User Management Routes
    Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
        Route::get('/users/{role}', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{role}/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
        Route::post('/users/{role}', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::get('/users/{role}/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{role}/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{role}/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/documents', [\App\Http\Controllers\Admin\DocumentVerificationController::class, 'index'])->name('documents.index');
        Route::put('/documents/{document}', [\App\Http\Controllers\Admin\DocumentVerificationController::class, 'update'])->name('documents.update');
        
        Route::resource('cms', \App\Http\Controllers\Admin\CmsController::class);
        
        Route::get('/audit-logs', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit_logs.index');

        Route::resource('universities', \App\Http\Controllers\Admin\UniversityController::class);
    });

});


