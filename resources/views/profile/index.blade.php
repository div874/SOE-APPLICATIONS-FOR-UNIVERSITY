@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-10 grid-margin stretch-card mx-auto">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h4 class="card-title font-weight-bold text-dark mb-1"><i class="ti-user mr-2 text-primary"></i>Profile & Personal Application Details</h4>
                    <p class="card-description text-muted">Save your default personal information here to automatically pre-fill your loan applications.</p>
                    <hr>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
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

                        <h5 class="font-weight-bold text-primary mb-3">1. Account Credentials</h5>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="name" class="font-weight-bold">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="email" class="font-weight-bold">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            </div>
                        </div>

                        <hr class="my-3">
                        <h5 class="font-weight-bold text-primary mb-3">2. Default Personal Information (Auto-fills Application Form)</h5>

                        <div class="row">
                            <div class="col-md-2 form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $user->title) }}" placeholder="Mr/Mrs/Miss">
                            </div>
                            <div class="col-md-5 form-group">
                                <label for="firstname">First Name</label>
                                <input type="text" class="form-control" id="firstname" name="firstname" value="{{ old('firstname', $user->firstname) }}" placeholder="First Name">
                            </div>
                            <div class="col-md-5 form-group">
                                <label for="surname">Surname</label>
                                <input type="text" class="form-control" id="surname" name="surname" value="{{ old('surname', $user->surname) }}" placeholder="Surname">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="dob">Date of Birth</label>
                                <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob', $user->dob) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="sex">Sex</label>
                                <select class="form-control" id="sex" name="sex">
                                    <option value="" disabled selected>Select</option>
                                    <option value="Male" {{ old('sex', $user->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('sex', $user->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('sex', $user->sex) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="mobile">Mobile Number</label>
                                <input type="text" class="form-control" id="mobile" name="mobile" value="{{ old('mobile', $user->mobile) }}" placeholder="+44...">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="house_no">House / Flat No.</label>
                                <input type="text" class="form-control" id="house_no" name="house_no" value="{{ old('house_no', $user->house_no) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="street">Street Address</label>
                                <input type="text" class="form-control" id="street" name="street" value="{{ old('street', $user->street) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="town_city">Town / City</label>
                                <input type="text" class="form-control" id="town_city" name="town_city" value="{{ old('town_city', $user->town_city) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="post_code">Postcode</label>
                                <input type="text" class="form-control" id="post_code" name="post_code" value="{{ old('post_code', $user->post_code) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="country">Country</label>
                                <input type="text" class="form-control" id="country" name="country" value="{{ old('country', $user->country) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="nationality">Nationality</label>
                                <input type="text" class="form-control" id="nationality" name="nationality" value="{{ old('nationality', $user->nationality) }}">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5 class="font-weight-bold text-dark mb-3">3. Change Password (Optional)</h5>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="password">New Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Leave empty to keep current password">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2">
                                <i class="ti-save mr-1"></i> Save Profile Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
