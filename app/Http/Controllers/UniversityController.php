<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\Document;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UniversityController extends Controller
{
    // University Dashboard - List all applicants for this university
    public function dashboard()
    {
        $user = Auth::user();

        // Get university name assigned to logged in rep or default to IBC Manchester
        $universityName = $user->university ?? 'IBC Manchester';

        // Retrieve all applications submitted to this university
        $applications = LoanApplication::where(function ($query) use ($universityName) {
            $query->where('university', $universityName)
                  ->orWhereHas('user', function ($q) use ($universityName) {
                      $q->where('university', $universityName);
                  });
        })->with('user', 'disbursements')->orderBy('created_at', 'desc')->get();

        return view('university.dashboard', compact('applications', 'universityName'));
    }

    // Detailed verification view for a student
    public function studentDetail($id)
    {
        $application = LoanApplication::with('user', 'disbursements')->findOrFail($id);
        $documents = Document::where('user_id', $application->user_id)->get();

        return view('university.student_detail', compact('application', 'documents'));
    }

    // Update Admission Status & Fee Structure
    public function updateAdmission(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);

        $validated = $request->validate([
            'admission_status' => 'required|in:Confirmed,Conditional Offer,Pending Verification,Rejected',
            'tuition_fee' => 'nullable|numeric|min:0',
            'living_expenses' => 'nullable|numeric|min:0',
        ]);

        $application->update([
            'admission_status' => $validated['admission_status'],
            'tuition_fee' => $validated['tuition_fee'] ?? $application->tuition_fee,
            'living_expenses' => $validated['living_expenses'] ?? $application->living_expenses,
        ]);

        // Notify student
        Notification::create([
            'user_id' => $application->user_id,
            'title' => 'Admission Confirmation Updated 🏫',
            'message' => 'Your university (' . ($application->user->university ?? 'IBC Manchester') . ') updated your admission confirmation status to: ' . $validated['admission_status'],
            'type' => 'application',
        ]);

        return redirect()->back()->with('success', 'Admission status & fee structure updated successfully!');
    }

    // Update University Recommendation & Official Notes
    public function updateRecommendation(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);

        $validated = $request->validate([
            'university_recommendation' => 'required|in:Highly Recommended,Recommended,Under Review,Not Recommended',
            'university_notes' => 'nullable|string',
        ]);

        $application->update([
            'university_recommendation' => $validated['university_recommendation'],
            'university_notes' => $validated['university_notes'],
        ]);

        return redirect()->back()->with('success', 'University recommendation & notes saved successfully!');
    }

    // Verify student document
    public function verifyDocument(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        $validated = $request->validate([
            'verification_status' => 'required|in:Verified,Rejected,Action Required',
            'verification_notes' => 'nullable|string',
        ]);

        $document->update([
            'verification_status' => $validated['verification_status'],
            'verification_notes' => $validated['verification_notes'],
        ]);

        return redirect()->back()->with('success', 'Document verification status updated!');
    }

    // Update Student Enrollment Lifecycle Status
    public function updateEnrollment(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);

        $validated = $request->validate([
            'enrollment_status' => 'required|in:Not Enrolled,Enrolled,Pending Fee Payment,Graduated,Withdrawn',
        ]);

        $application->update([
            'enrollment_status' => $validated['enrollment_status'],
        ]);

        Notification::create([
            'user_id' => $application->user_id,
            'title' => 'Enrollment Status Updated 🎓',
            'message' => 'Your enrollment status has been updated to: ' . $validated['enrollment_status'],
            'type' => 'application',
        ]);

        return redirect()->back()->with('success', 'Student enrollment status updated successfully!');
    }
}
