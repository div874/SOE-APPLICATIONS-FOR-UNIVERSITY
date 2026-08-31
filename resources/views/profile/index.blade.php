@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-8 grid-margin stretch-card mx-auto">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Profile Management & University Selection</h4>
                    <p class="card-description">View and update your profile information and active university preference.</p>
                    <hr>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="university">Selected University</label>
                            <select class="form-control" id="university" name="university" required>
                                <option value="IBC Manchester" {{ old('university', $user->university) == 'IBC Manchester' ? 'selected' : '' }}>IBC Manchester</option>
                                <option value="University 1" {{ old('university', $user->university) == 'University 1' ? 'selected' : '' }}>University 1</option>
                                <option value="University 2" {{ old('university', $user->university) == 'University 2' ? 'selected' : '' }}>University 2</option>
                                <option value="University 3" {{ old('university', $user->university) == 'University 3' ? 'selected' : '' }}>University 3</option>
                                <option value="University 4" {{ old('university', $user->university) == 'University 4' ? 'selected' : '' }}>University 4</option>
                                <option value="University 5" {{ old('university', $user->university) == 'University 5' ? 'selected' : '' }}>University 5</option>
                                <option value="University 6" {{ old('university', $user->university) == 'University 6' ? 'selected' : '' }}>University 6</option>
                                <option value="University 7" {{ old('university', $user->university) == 'University 7' ? 'selected' : '' }}>University 7</option>
                                <option value="University 8" {{ old('university', $user->university) == 'University 8' ? 'selected' : '' }}>University 8</option>
                                <option value="University 9" {{ old('university', $user->university) == 'University 9' ? 'selected' : '' }}>University 9</option>
                                <option value="University 10" {{ old('university', $user->university) == 'University 10' ? 'selected' : '' }}>University 10</option>
                            </select>
                            <small class="form-text text-muted">Select the university you wish to apply to or track applications for.</small>
                        </div>

                        <hr class="my-4">
                        <h5>Change Password (Optional)</h5>

                        <div class="form-group">
                            <label for="password">New Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Leave empty to keep current password">
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirm New Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">Save Profile Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
