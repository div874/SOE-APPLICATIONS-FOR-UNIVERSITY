<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>BTCS - Register Account</title>
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <style>
        body {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #2563eb 100%);
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .auth-card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: #ffffff;
        }
        .btn-primary-btcs {
            background: #1e1b4b !important;
            background-image: none !important;
            border: none;
            color: #ffffff;
            font-weight: 700;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(30, 27, 75, 0.25);
        }
        .btn-primary-btcs:hover {
            background: #312e81 !important;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0 bg-transparent">
                <div class="row w-100 mx-0">
                    <div class="col-lg-5 mx-auto">
                        <div class="auth-card text-left py-5 px-4 px-sm-5">
                            
                            <!-- BTCS Text Logo Badge -->
                            <div class="brand-logo text-center mb-4">
                                <div class="d-inline-flex align-items-center bg-dark text-white px-3 py-2 rounded-lg shadow-sm">
                                    <span class="badge badge-light text-dark font-weight-bold p-2 mr-2" style="font-size: 16px; border-radius: 6px;">BTCS</span>
                                    <div class="text-left">
                                        <h5 class="font-weight-bold text-white mb-0" style="letter-spacing: 0.5px;">BTCS Portal</h5>
                                        <small class="text-white-50" style="font-size: 9px; display: block; line-height: 1;">Bubere Technology Consulting Services</small>
                                    </div>
                                </div>
                            </div>

                            <h4 class="font-weight-bold text-dark text-center mb-1">Create New Account</h4>
                            <p class="text-muted text-center small mb-4">Select your role and enter details to register.</p>
                            
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <!-- Role Selection -->
                                <div class="form-group">
                                    <label class="small font-weight-bold text-dark">Register Account Role</label>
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
                                    <label class="small font-weight-bold text-dark">Full Name</label>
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
                                    <label class="small font-weight-bold text-dark">Email Address</label>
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
                                    <label class="small font-weight-bold text-dark">Password</label>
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
                                    <label class="small font-weight-bold text-dark">Confirm Password</label>
                                    <input id="password-confirm" type="password" class="form-control form-control-lg"
                                        name="password_confirmation" placeholder="Re-enter Password" required autocomplete="new-password">
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-block btn-primary-btcs btn-lg py-3">
                                        CREATE BTCS ACCOUNT &rarr;
                                    </button>
                                </div>

                                <div class="text-center mt-4 font-weight-light">
                                    Already have an account? <a href="{{ url('/login') }}" class="text-primary font-weight-bold">Login Here</a>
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