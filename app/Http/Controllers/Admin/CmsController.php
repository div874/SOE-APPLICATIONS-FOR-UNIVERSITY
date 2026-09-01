<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CmsPage;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    public function index()
    {
        $pages = CmsPage::latest()->get();
        return view('admin.cms.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.cms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'is_published' => 'boolean',
        ]);

        $page = CmsPage::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'is_published' => $request->has('is_published'),
        ]);

        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CMS Page Created',
            'model' => 'CmsPage',
            'details' => "Created page: {$page->title}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.cms.index')->with('success', 'Page created successfully.');
    }

    public function edit(CmsPage $cm)
    {
        return view('admin.cms.edit', compact('cm'));
    }

    public function update(Request $request, CmsPage $cm)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $cm->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('admin.cms.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(CmsPage $cm)
    {
        $cm->delete();
        return redirect()->route('admin.cms.index')->with('success', 'Page deleted successfully.');
    }
}
