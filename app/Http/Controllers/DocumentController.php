<?php
// app/Http/Controllers/DocumentController.php
namespace App\Http\Controllers;

use App\Models\LoanApplication; // Import the LoanApplication model
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // Show uploaded documents and the upload form
    public function index()
    {
        $documents = Document::where('user_id', Auth::id())->get();
        return view('documents.index', compact('documents'));
    }



    // Handle document upload
    public function upload(Request $request)
    {
        // Validate with custom error messages
        $request->validate([
            'documents.*' => 'required|file|max:10240', // Validate each file in the array
        ], [
            'documents.*.max' => 'Each file must not exceed 10 MB.', // Custom error message
        ]);

        $uploadedFiles = $request->file('documents'); // Retrieve all uploaded files

        foreach ($uploadedFiles as $file) {
            $filename = $file->getClientOriginalName();
            $filepath = $file->storeAs('documents/' . Auth::id(), $filename);

            // Save each file's information to the database
            Document::create([
                'user_id' => Auth::id(),
                'filename' => $filename,
                'filepath' => $filepath,
            ]);
        }

        return redirect()->route('documents.index')->with('message', 'Documents uploaded successfully');
    }


    // View document
    public function view($id)
    {
        $document = Document::findOrFail($id);
        return response()->file(storage_path('app/private/' . $document->filepath));
    }

    // app/Http/Controllers/DocumentController.php
    // Show documents for a specific user based on application
    public function showUserDocumentsForAdmin($applicationId)
    {
        // Ensure only admins can access this route
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        // Retrieve the loan application to get the associated user_id
        $application = LoanApplication::findOrFail($applicationId); // Now it's correctly imported
        $userId = $application->user_id;

        // Get documents belonging to that user
        $documents = Document::where('user_id', $userId)->get();

        return view('documents.admin_user_documents', compact('documents', 'application'));
    }


    // Delete document
    public function delete($id)
    {
        $document = Document::findOrFail($id);
        Storage::delete($document->filepath);
        $document->delete();

        return redirect()->route('documents.index')->with('message', 'Document deleted successfully');
    }
}
