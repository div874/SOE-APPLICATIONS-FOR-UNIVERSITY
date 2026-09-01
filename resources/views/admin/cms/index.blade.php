@extends('layouts.app')

@section('title', 'CMS & Content Management')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title">CMS Pages</h4>
                        <a href="{{ route('admin.cms.create') }}" class="btn btn-primary-btcs btn-sm"><i class="ti-plus"></i> Add Page</a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Last Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pages as $page)
                                <tr>
                                    <td class="font-weight-bold">{{ $page->title }}</td>
                                    <td>{{ $page->slug }}</td>
                                    <td>
                                        @if($page->is_published)
                                            <label class="badge badge-success">Published</label>
                                        @else
                                            <label class="badge badge-secondary">Draft</label>
                                        @endif
                                    </td>
                                    <td>{{ $page->updated_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.cms.edit', $page->id) }}" class="btn btn-sm btn-outline-info">Edit</a>
                                        <form action="{{ route('admin.cms.destroy', $page->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this page?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No CMS pages found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


