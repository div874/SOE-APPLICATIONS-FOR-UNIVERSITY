<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;

class DocumentVerificationController extends Controller
{
    public function index()
    {
        $documents = Document::with(['user'])->latest()->get();
        return view('admin.documents.index', compact('documents'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
        ]);

        $document->update([
            'status' => $request->status,
            'verified_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Document status updated successfully.');
    }
}
