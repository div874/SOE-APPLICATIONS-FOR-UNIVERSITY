<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Dompdf\Dompdf;
use Dompdf\Options;



class LoanApplicationController extends Controller
{
    // Show form to create a loan application
    public function create()
    {
        $user = Auth::user();
        return view('loan.create', compact('user'));
    }

    // Store a new loan application
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'title' => 'required',
            'firstname' => 'required',
            'surname' => 'required',
            'previous_surname' => 'nullable',
            'preferred_name' => 'required',
            'dob' => 'required|date',
            'sex' => 'required',
            'application_source' => 'nullable',
            'how_hear' => 'required',
            'manchester' => 'required',
            'last_school' => 'nullable',
            'house_no' => 'required',
            'street' => 'required',
            'town_city' => 'required',
            'post_code' => 'required',
            'country' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'phone' => 'nullable',
            'term_time_address' => 'nullable',
            'course' => 'required',
            'course_start' => 'nullable',
            'university' => 'required|string',
            'country_birth' => 'required',
            'nationality' => 'required',
            'dual_nationality' => 'nullable',
            'dateofentry' => 'nullable',
            'reside' => 'nullable',
            'current_passport' => 'required',
            'first_degree' => 'nullable',
            'gcses' => 'nullable',
            'english_language' => 'nullable',
            'last_attended' => 'nullable',
            'attend_street' => 'nullable',
            'attend_city' => 'nullable',
            'attend_country' => 'nullable',
            'attend_postcode' => 'nullable',
            'qualification' => 'required',
            'awarding' => 'required',
            'subject' => 'required',
            'grade' => 'required',
            'qualif_year' => 'required',
            'qualification_2' => 'nullable',
            'awarding_2' => 'nullable',
            'subject_2' => 'nullable',
            'grade_2' => 'nullable',
            'qualif_year_2' => 'nullable',
            'add_qualif_3' => 'nullable',
            'ref_title' => 'nullable',
            'ref_firstname' => 'nullable',
            'ref_surname' => 'nullable',
            'ref_email' => 'nullable|email',
            'ref_phone' => 'nullable',
            'ref_position' => 'nullable',
            'ref_role' => 'nullable',
            'ref_other' => 'nullable',
            'hard_disability' => 'nullable',
            'disabled_allowance' => 'nullable',
            'tution_fees_from' => 'nullable',
            'working' => 'nullable',
            'last_college' => 'nullable',
            'ethnicity' => 'nullable',
            'country_residence' => 'nullable',
            'been_care' => 'nullable',
            'signature' => 'required',
            'today_date' => 'required|date',
        ]);


        // Create the new loan application
        $loanApplication = LoanApplication::create(array_merge($validated, [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]));

        // Auto-fill user profile with basic details if empty
        $user = Auth::user();
        if ($user) {
            $user->update(array_filter([
                'title' => $user->title ?? $validated['title'] ?? null,
                'firstname' => $user->firstname ?? $validated['firstname'] ?? null,
                'surname' => $user->surname ?? $validated['surname'] ?? null,
                'dob' => $user->dob ?? $validated['dob'] ?? null,
                'sex' => $user->sex ?? $validated['sex'] ?? null,
                'mobile' => $user->mobile ?? $validated['mobile'] ?? null,
                'house_no' => $user->house_no ?? $validated['house_no'] ?? null,
                'street' => $user->street ?? $validated['street'] ?? null,
                'town_city' => $user->town_city ?? $validated['town_city'] ?? null,
                'post_code' => $user->post_code ?? $validated['post_code'] ?? null,
                'country' => $user->country ?? $validated['country'] ?? null,
                'nationality' => $user->nationality ?? $validated['nationality'] ?? null,
                'country_birth' => $user->country_birth ?? $validated['country_birth'] ?? null,
            ]));
        }

        // Add the application ID to the email data
        $emailData = $validated;
        $emailData['id'] = $loanApplication->id;

        // Send the confirmation email to the applicant
        Mail::to($validated['email'])->send(new \App\Mail\LoanApplicationSubmittedMail($emailData));
        Mail::to('soeapplicationsall@gmail.com')->send(new \App\Mail\LoanApplicationSubmittedMail($emailData));

        // Return a success response
        return response()->json([
            'message' => 'Loan application submitted successfully!',
            'application_id' => $loanApplication->id
        ]);
    }


// Display all applications based on the user's role
public function index()
{
    if (auth()->user()->is_admin) {
        // Admin sees all applications, sorted by latest first
        $applications = LoanApplication::with('user')->orderBy('created_at', 'desc')->get();
    } else {
        // Students see only their own applications, sorted by latest first
        $applications = LoanApplication::where('user_id', auth()->id())
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    return view('loan.index', compact('applications'));
}


    // Update the loan application status
    public function update(Request $request, LoanApplication $loan)
    {
        $request->validate([
            'status' => 'required|in:Application Received,Initial Screening,Pending Student Documentation,Submitted to Loan Provider,Awaiting Provider Feedback,In Negotiation,Pending Final Documentation,Approved,Disbursement in Progress,Completed - Closed by Provider,Application Withdrawn by Student,Rejected,Inactive'
        ]);

        $loan->update(['status' => $request->status]);

        return redirect()->route('loan.index')->with('success', 'Status updated!');
    }




    // Show details of a loan application
    public function show($id)
    {
        $application = LoanApplication::with('user')->findOrFail($id);
        return view('loan.show', compact('application'));
    }



    // Download the loan application as a PDF
    public function downloadPdf(Request $request, $id)
    {
        // Find the loan application by ID
        $application = LoanApplication::findOrFail($id);

        // Initialize DomPDF instance
        $dompdf = new Dompdf();

        // Set options (optional)
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $dompdf->setOptions($options);

        // Get the HTML content for the PDF (loan.show view)
        $pdfContent = view('loan.show', compact('application'))->render();

        // Use a DOM parser to extract the specific div content (if needed)
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true); // Suppress warnings for malformed HTML (Blade syntax)
        $dom->loadHTML('<?xml encoding="UTF-8">' . $pdfContent); // Load the HTML content

        // Extract content of <div id="download-form">...</div> (optional)
        $xpath = new \DOMXPath($dom);
        $downloadFormContent = $xpath->query('//div[@id="download-form"]')->item(0);

        if ($downloadFormContent) {
            // Extract the HTML content inside the div
            $pdfContent = $dom->saveHTML($downloadFormContent);
        } else {
            return response()->json(['error' => 'Download content not found.'], 404);
        }

        // Load the extracted HTML to DomPDF
        $dompdf->loadHtml($pdfContent);

        // Set Paper Size (A4 by default)
        $dompdf->setPaper('Letter', 'portrait');

        // Render the PDF (first pass)
        $dompdf->render();

        // Output the PDF to the browser for download
        return $dompdf->stream('application_details_SOEIBC0000' . $application->id . '.pdf');
    }

    // Admin issues loan offer
    public function issueOffer(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);

        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $validated = $request->validate([
            'offer_amount' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'repayment_months' => 'required|integer|min:1',
        ]);

        $application->update([
            'offer_amount' => $validated['offer_amount'],
            'interest_rate' => $validated['interest_rate'],
            'repayment_months' => $validated['repayment_months'],
            'offer_status' => 'Offered',
            'status' => 'Approved',
        ]);

        // Send notification to student
        \App\Models\Notification::create([
            'user_id' => $application->user_id,
            'title' => 'Loan Offer Issued 🎉',
            'message' => 'Congratulations! A loan offer of £' . number_format($validated['offer_amount'], 2) . ' at ' . $validated['interest_rate'] . '% interest has been issued. Please accept or decline your offer in My Applications.',
            'type' => 'offer',
        ]);

        return redirect()->back()->with('success', 'Loan offer issued successfully to the student!');
    }

    // Student accepts or declines loan offer
    public function respondOffer(Request $request, $id)
    {
        $application = LoanApplication::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'response' => 'required|in:Accepted,Declined',
        ]);

        $application->update([
            'offer_status' => $validated['response'],
            'disbursement_status' => $validated['response'] === 'Accepted' ? 'In Progress' : 'Not Started',
        ]);

        if ($validated['response'] === 'Accepted') {
            // Create default disbursement tranches
            $tranche1 = $application->offer_amount * 0.6;
            $tranche2 = $application->offer_amount * 0.4;

            \App\Models\Disbursement::create([
                'loan_application_id' => $application->id,
                'tranche_name' => 'Tranche 1 (Tuition Fees)',
                'amount' => $tranche1,
                'scheduled_date' => now()->addDays(14)->format('Y-m-d'),
                'status' => 'In Progress',
            ]);

            \App\Models\Disbursement::create([
                'loan_application_id' => $application->id,
                'tranche_name' => 'Tranche 2 (Living Expenses)',
                'amount' => $tranche2,
                'scheduled_date' => now()->addDays(90)->format('Y-m-d'),
                'status' => 'Scheduled',
            ]);
        }

        return redirect()->back()->with('success', 'You have successfully ' . strtolower($validated['response']) . ' the loan offer!');
    }
}
