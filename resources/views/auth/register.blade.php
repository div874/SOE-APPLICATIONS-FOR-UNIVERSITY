<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SOEIBC - Register Account</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-5 mx-auto">
                        <div class="auth-form-light text-left py-5 px-4 px-sm-5 shadow-sm rounded">
                            <div class="brand-logo text-center">
                                <img src="{{ asset('images/logo.jpg') }}" alt="logo" style="width:180px;">
                            </div>
                            <h4 class="font-weight-bold">Create New Account</h4>
                            <h6 class="font-weight-light text-muted mb-4">Select your role and enter details to register.</h6>
                            
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <!-- Role Selection -->
                                <div class="form-group">
                                    <label class="small font-weight-bold">Register Account Role</label>
                                    <select id="role" class="form-control form-control-lg @error('role') is-invalid @enderror" name="role" required style="color: #495057;">
                                        <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>👨‍🎓 Student Applicant</option>
                                        <option value="university" {{ old('role') == 'university' ? 'selected' : '' }}>🏫 University Representative</option>
                                        <option value="bank" {{ old('role') == 'bank' ? 'selected' : '' }}>🏦 Bank / Lender Partner</option>
                                    </select>
                                    @error('role')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold">Full Name</label>
                                    <input id="name" type="text"
                                        class="form-control form-control-lg @error('name') is-invalid @enderror" name="name"
                                        value="{{ old('name') }}" placeholder="Enter Full Name" required autocomplete="name" autofocus>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold">Email Address</label>
                                    <input id="email" type="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" placeholder="Enter Email Id" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold">Associated University</label>
                                    <select id="university" class="form-control form-control-lg @error('university') is-invalid @enderror" name="university" required style="color: #495057;">
                                        <option value="" disabled {{ old('university') ? '' : 'selected' }}>Select University</option>
                                        <option value="IBC Manchester" {{ old('university') == 'IBC Manchester' ? 'selected' : '' }}>IBC Manchester</option>
                                        <option value="University 1" {{ old('university') == 'University 1' ? 'selected' : '' }}>University 1</option>
                                        <option value="University 2" {{ old('university') == 'University 2' ? 'selected' : '' }}>University 2</option>
                                        <option value="University 3" {{ old('university') == 'University 3' ? 'selected' : '' }}>University 3</option>
                                        <option value="University 4" {{ old('university') == 'University 4' ? 'selected' : '' }}>University 4</option>
                                        <option value="University 5" {{ old('university') == 'University 5' ? 'selected' : '' }}>University 5</option>
                                        <option value="University 6" {{ old('university') == 'University 6' ? 'selected' : '' }}>University 6</option>
                                        <option value="University 7" {{ old('university') == 'University 7' ? 'selected' : '' }}>University 7</option>
                                        <option value="University 8" {{ old('university') == 'University 8' ? 'selected' : '' }}>University 8</option>
                                        <option value="University 9" {{ old('university') == 'University 9' ? 'selected' : '' }}>University 9</option>
                                        <option value="University 10" {{ old('university') == 'University 10' ? 'selected' : '' }}>University 10</option>
                                    </select>

                                    @error('university')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold">Password</label>
                                    <input id="password" type="password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" placeholder="Password"
                                        required autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold">Confirm Password</label>
                                    <input id="password-confirm" type="password" class="form-control form-control-lg"
                                        name="password_confirmation" placeholder="Re-enter Password" required autocomplete="new-password">
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        {{ __('CREATE ACCOUNT') }}
                                    </button>
                                </div>

                                <div class="text-center mt-4 font-weight-light">
                                    Already have an account? <a href="{{ url('/login') }}" class="text-primary font-weight-bold">Login</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('js/template.js') }}"></script>
</body>
</html>