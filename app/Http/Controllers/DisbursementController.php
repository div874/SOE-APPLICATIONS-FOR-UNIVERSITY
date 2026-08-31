<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\Disbursement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisbursementController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->is_admin) {
            $applications = LoanApplication::with('disbursements', 'user')->get();
            return view('disbursement.index', compact('applications'));
        }

        $application = LoanApplication::where('user_id', $user->id)
            ->with('disbursements')
            ->first();

        return view('disbursement.index', compact('application'));
    }

    public function updateBankDetails(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);

        if ($application->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_no' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:255',
        ]);

        $application->update([
            'bank_name' => $validated['bank_name'],
            'account_no' => $validated['account_no'],
            'ifsc_code' => $validated['ifsc_code'],
        ]);

        return redirect()->back()->with('success', 'Bank account details saved successfully!');
    }
}
