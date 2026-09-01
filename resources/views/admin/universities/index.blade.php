@extends('layouts.app')

@section('title', 'Universities Management')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title">Universities Management</h4>
                        <a href="{{ route('admin.universities.create') }}" class="btn btn-primary-btcs btn-sm"><i class="ti-plus"></i> Add University</a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email Domain</th>
                                    <th>Users</th>
                                    <th>Applications</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($universities as $university)
                                <tr>
                                    <td>{{ $university->id }}</td>
                                    <td class="font-weight-bold">{{ $university->name }}</td>
                                    <td>{{ $university->email_domain ?? '-' }}</td>
                                    <td><span class="badge badge-info">{{ $university->users_count }}</span></td>
                                    <td><span class="badge badge-primary">{{ $university->loan_applications_count }}</span></td>
                                    <td>
                                        @if($university->status == 'active')
                                            <label class="badge badge-success">Active</label>
                                        @else
                                            <label class="badge badge-danger">Inactive</label>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.universities.edit', $university->id) }}" class="btn btn-sm btn-outline-info">Edit</a>
                                        <form action="{{ route('admin.universities.destroy', $university->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this university?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No universities found.</td>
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
