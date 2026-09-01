@extends('layouts.app')

@section('title', 'Edit ' . ucfirst($user->role))

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-8 mx-auto grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit {{ ucfirst($user->role) }}</h4>
                    <form class="forms-sample" method="POST" action="{{ route('admin.users.update', ['role' => $user->role, 'user' => $user->id]) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label>Email address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        @if($user->role == 'university' || $user->role == 'student')
                        <div class="form-group">
                            <label>University</label>
                            <select class="form-control @error('university_id') is-invalid @enderror" name="university_id">
                                <option value="">-- Select University --</option>
                                @foreach($universities as $uni)
                                    <option value="{{ $uni->id }}" {{ old('university_id', $user->university_id) == $uni->id ? 'selected' : '' }}>
                                        {{ $uni->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('university_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        @endif

                        <hr>
                        <p class="text-muted small">Leave password fields blank if you do not want to change it.</p>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                            @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>

                        <button type="submit" class="btn btn-primary-btcs mr-2">Update User</button>
                        <a href="{{ route('admin.users.index', ['role' => $user->role]) }}" class="btn btn-light">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
