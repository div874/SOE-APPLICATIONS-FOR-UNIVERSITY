<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>BTCS - Portal Login</title>
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <!-- BTCS Consistent Theme -->
    <link rel="stylesheet" href="{{ asset('css/theme-overrides.css') }}">
    <style>
        .auth-card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background: var(--pure-white);
            border: 1px solid var(--border-color);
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
                            
                            <!-- BTCS Official Logo Image -->
                            <div class="brand-logo text-center mb-4">
                                <img src="{{ asset('images/btcs_logo.png') }}" alt="Bubere Technology Consulting Services Logo" style="max-width: 300px; width: 100%; height: auto;" />
                            </div>

                            <h4 class="font-weight-bold text-dark text-center mb-1">Welcome to BTCS Portal</h4>
                            <p class="text-muted text-center small mb-4">Select your role or enter credentials to sign in.</p>



                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group">
                                    <label class="small font-weight-bold text-dark">Email Address</label>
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
                                    <label class="small font-weight-bold text-dark">Password</label>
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
                                    <button type="submit" class="btn btn-block btn-primary-btcs btn-lg py-3">
                                        LOG IN TO BTCS PORTAL &rarr;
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
                                        <a class="auth-link text-primary small font-weight-bold" href="{{ route('password.request') }}">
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


</body>
</html>


