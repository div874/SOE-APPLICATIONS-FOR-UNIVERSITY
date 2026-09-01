@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title">{{ $title }}</h4>
                        <a href="{{ route('admin.users.create', ['role' => $role]) }}" class="btn btn-primary-btcs btn-sm"><i class="ti-plus"></i> Add {{ ucfirst($role) }}</a>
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
                                    <th>Email</th>
                                    @if($role == 'university' || $role == 'student')
                                    <th>University</th>
                                    @endif
                                    <th>Joined At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td class="font-weight-bold">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    @if($role == 'university' || $role == 'student')
                                    <td>{{ $user->universityModel ? $user->universityModel->name : ($user->university ?? '-') }}</td>
                                    @endif
                                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.edit', ['role' => $role, 'user' => $user->id]) }}" class="btn btn-sm btn-outline-info">Edit</a>
                                        <form action="{{ route('admin.users.destroy', ['role' => $role, 'user' => $user->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No users found for this role.</td>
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
