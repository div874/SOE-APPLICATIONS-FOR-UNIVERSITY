<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\Disbursement;
use App\Models\Document;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BankController extends Controller
{
    // Bank Partner Dashboard
    public function dashboard(Request $request)
    {
        $query = LoanApplication::with('user', 'disbursements');

        // Filtering
        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            })->orWhere('id', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('bank_status', $request->status);
        }

        if ($request->filled('course')) {
            $query->where('course', 'like', '%' . $request->course . '%');
        }

        $applications = $query->orderBy('created_at', 'desc')->get();

        // Calculate KPIs
        $stats = [
            'total_applications' => LoanApplication::count(),
            'pending_reviews' => LoanApplication::whereNull('bank_status')->orWhere('bank_status', 'Under Review')->count(),
            'total_sanctioned' => LoanApplication::where('bank_status', 'Approved')->sum('offer_amount') ?? 0,
            'avg_processing_time' => '3 Days', // Mock logic for display
        ];

        return view('bank.dashboard', compact('applications', 'stats'));
    }

    public function exportCsv(Request $request)
    {
        $applications = LoanApplication::with('user')->get();
        $csvData = "App No.,Applicant Name,Course,Bank Status,Offer Amount\n";
        foreach ($applications as $app) {
            $csvData .= "BTCS" . str_pad($app->id, 5, '0', STR_PAD_LEFT) . "," .
                        ($app->firstname . ' ' . $app->surname) . "," .
                        $app->course . "," .
                        $app->bank_status . "," .
                        $app->offer_amount . "\n";
        }

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="loan_applications.csv"');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'application_ids' => 'required|array',
            'bulk_status' => 'required|string',
        ]);

        LoanApplication::whereIn('id', $request->application_ids)->update([
            'bank_status' => $request->bulk_status
        ]);

        return redirect()->back()->with('success', 'Bulk update applied successfully!');
    }

    // Assessment & Sanction Details View
    public function assessment($id)
    {
        $application = LoanApplication::with('user', 'disbursements')->findOrFail($id);
        $documents = Document::where('user_id', $application->user_id)->get();

        return view('bank.assessment', compact('application', 'documents'));
    }

    // Update Eligibility Assessment (Credit score, Co-signer, Rating)
    public function updateAssessment(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);

        $validated = $request->validate([
            'credit_score' => 'nullable|integer|min:300|max:900',
            'co_signer_name' => 'nullable|string|max:255',
            'co_signer_income' => 'nullable|numeric|min:0',
            'eligibility_rating' => 'required|in:Under Assessment,High,Moderate,Low,Ineligible',
        ]);

        $application->update([
            'credit_score' => $validated['credit_score'],
            'co_signer_name' => $validated['co_signer_name'],
            'co_signer_income' => $validated['co_signer_income'],
            'eligibility_rating' => $validated['eligibility_rating'],
        ]);

        return redirect()->back()->with('success', 'Eligibility assessment details saved successfully!');
    }

    // Update Approval/Rejection & Calculate EMI & Sanction Letter
    public function updateDecision(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);

        $validated = $request->validate([
            'bank_status' => 'required|in:Under Review,Pre-Approved,Approved,Rejected,More Info Needed',
            'offer_amount' => 'required_if:bank_status,Approved|nullable|numeric|min:0',
            'interest_rate' => 'required_if:bank_status,Approved|nullable|numeric|min:0',
            'repayment_months' => 'required_if:bank_status,Approved|nullable|integer|min:1',
            'repayment_start_date' => 'nullable|date',
            'bank_decision_notes' => 'nullable|string',
        ]);

        $emi = null;
        if ($validated['bank_status'] === 'Approved' && $validated['offer_amount'] > 0 && $validated['interest_rate'] > 0 && $validated['repayment_months'] > 0) {
            $p = $validated['offer_amount'];
            $r = ($validated['interest_rate'] / 12) / 100;
            $n = $validated['repayment_months'];
            $emi = ($p * $r * pow(1 + $r, $n)) / (pow(1 + $r, $n) - 1);
        }

        $application->update([
            'bank_status' => $validated['bank_status'],
            'offer_status' => $validated['bank_status'] === 'Approved' ? 'Offered' : ($validated['bank_status'] === 'Rejected' ? 'Declined' : 'Pending'),
            'offer_amount' => $validated['offer_amount'] ?? $application->offer_amount,
            'interest_rate' => $validated['interest_rate'] ?? $application->interest_rate,
            'repayment_months' => $validated['repayment_months'] ?? $application->repayment_months,
            'emi_amount' => $emi ?? $application->emi_amount,
            'repayment_start_date' => $validated['repayment_start_date'] ?? $application->repayment_start_date,
            'bank_decision_notes' => $validated['bank_decision_notes'],
            'status' => $validated['bank_status'] === 'Approved' ? 'Approved' : ($validated['bank_status'] === 'Rejected' ? 'Rejected' : $application->status),
        ]);

        Notification::create([
            'user_id' => $application->user_id,
            'title' => 'Bank Loan Decision: ' . $validated['bank_status'] . ' 🏦',
            'message' => 'Your loan application decision has been updated to ' . $validated['bank_status'] . '. ' . ($validated['bank_status'] === 'Approved' ? 'Loan Sanction Letter issued for £' . number_format($validated['offer_amount'], 2) . '!' : ''),
            'type' => 'offer',
        ]);

        return redirect()->back()->with('success', 'Bank decision updated and Loan Sanction Letter issued!');
    }

    // Disbursement Payout Manager View
    public function disbursements()
    {
        $disbursements = Disbursement::with('loanApplication.user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('bank.disbursements', compact('disbursements'));
    }

    // Release Disbursement Tranche
    public function releaseDisbursement(Request $request, $id)
    {
        $disbursement = Disbursement::findOrFail($id);

        $validated = $request->validate([
            'transaction_ref' => 'required|string|max:255',
            'status' => 'required|in:Scheduled,In Progress,Disbursed',
            'bank_payout_notes' => 'nullable|string',
        ]);

        $disbursement->update([
            'transaction_ref' => $validated['transaction_ref'],
            'status' => $validated['status'],
            'released_at' => $validated['status'] === 'Disbursed' ? now() : null,
            'bank_payout_notes' => $validated['bank_payout_notes'],
        ]);

        if ($validated['status'] === 'Disbursed') {
            $disbursement->loanApplication->update([
                'disbursement_status' => 'Disbursed',
            ]);

            Notification::create([
                'user_id' => $disbursement->loanApplication->user_id,
                'title' => 'Disbursement Released 💸',
                'message' => $disbursement->tranche_name . ' of £' . number_format($disbursement->amount, 2) . ' has been released! Ref: ' . $validated['transaction_ref'],
                'type' => 'system',
            ]);
        }

        return redirect()->back()->with('success', 'Disbursement tranche payout updated successfully!');
    }
}
