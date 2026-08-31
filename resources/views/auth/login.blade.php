<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SOEIBC - Portal Login</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <style>
        .role-btn-group .btn {
            font-size: 12px;
            padding: 8px 10px;
            margin-bottom: 5px;
            border-radius: 6px;
            font-weight: 600;
        }
    </style>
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
                            <h4 class="font-weight-bold">Welcome to SOEIBC Portal</h4>
                            <h6 class="font-weight-light text-muted mb-4">Select your role or enter credentials to log in.</h6>

                            <!-- Quick Role Selector Buttons -->
                            <div class="mb-4">
                                <label class="font-weight-bold small text-uppercase text-muted d-block mb-2">Quick Role Login Demo:</label>
                                <div class="row role-btn-group">
                                    <div class="col-6 col-md-3 px-1">
                                        <button type="button" class="btn btn-outline-primary btn-block" onclick="fillRole('student@example.com')">
                                            👨‍🎓 Student
                                        </button>
                                    </div>
                                    <div class="col-6 col-md-3 px-1">
                                        <button type="button" class="btn btn-outline-info btn-block" onclick="fillRole('university@example.com')">
                                            🏫 University
                                        </button>
                                    </div>
                                    <div class="col-6 col-md-3 px-1">
                                        <button type="button" class="btn btn-outline-dark btn-block" onclick="fillRole('bank@example.com')">
                                            🏦 Bank Partner
                                        </button>
                                    </div>
                                    <div class="col-6 col-md-3 px-1">
                                        <button type="button" class="btn btn-outline-danger btn-block" onclick="fillRole('admin@example.com')">
                                            🛠️ Admin
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group">
                                    <label class="small font-weight-bold">Email Address</label>
                                    <input id="exampleInputEmail1" type="email" placeholder="Enter Email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold">Password</label>
                                    <input id="exampleInputPassword1" type="password" placeholder="Enter Password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        name="password" required autocomplete="current-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        {{ __('LOG IN TO PORTAL') }}
                                    </button>
                                </div>

                                <div class="my-3 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <label class="form-check-label text-muted" for="remember">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            Keep me signed in
                                        </label>
                                    </div>

                                    @if (Route::has('password.request'))
                                        <a class="auth-link text-black small" href="{{ route('password.request') }}">
                                            Forgot Password?
                                        </a>
                                    @endif
                                </div>

                                <div class="text-center mt-4 font-weight-light">
                                    Don't have an account? <a href="{{ url('/register') }}" class="text-primary font-weight-bold">Register Here</a>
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

    <script>
        function fillRole(email) {
            document.getElementById('exampleInputEmail1').value = email;
            document.getElementById('exampleInputPassword1').value = 'password123';
        }
    </script>
</body>
</html>
