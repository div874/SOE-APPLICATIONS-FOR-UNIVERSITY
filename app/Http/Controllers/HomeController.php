<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanApplication;
use App\Models\User;
use App\Models\University;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'university') {
            return redirect()->route('university.dashboard');
        }
        if (auth()->user()->role === 'bank') {
            return redirect()->route('bank.dashboard');
        }

        // Only admins and students will reach here, but for admins we show the main stats
        if (auth()->user()->is_admin) {
            $stats = [
                'total_applications' => LoanApplication::count(),
                'approved_applications' => LoanApplication::where('status', 'approved')->count(),
                'pending_applications' => LoanApplication::where('status', 'pending')->count(),
                'rejected_applications' => LoanApplication::where('status', 'rejected')->count(),
                
                'total_students' => User::where('role', 'student')->count(),
                'total_banks' => User::where('role', 'bank')->count(),
                'total_universities' => University::count(),
                
                'total_disbursed' => \App\Models\Disbursement::where('status', 'released')->sum('amount'),
            ];

            $recentApplications = LoanApplication::with('user')->latest()->take(5)->get();

            return view('admin.dashboard', compact('stats', 'recentApplications'));
        }

        // For Students
        $studentStats = [
            'total_applications' => LoanApplication::where('user_id', auth()->id())->count(),
            'pending_documents' => \App\Models\Document::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'unread_notifications' => \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count(),
            'profile_completion' => auth()->user()->course ? '100%' : '50%',
        ];

        return view('home', compact('studentStats'));
    }
}
