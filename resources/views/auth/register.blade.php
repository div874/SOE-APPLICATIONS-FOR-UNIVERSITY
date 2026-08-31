<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SOEIBC</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <!-- endinject -->
        <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                            <div class="brand-logo">
                                <img src="{{ asset('images/logo.jpg') }}" alt="logo"
                                    style="width:200px;">
                            </div>
                            <h4>Hello! let's get started</h4>
                            <h6 class="font-weight-light">Register and continue for apply loan.</h6>
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="form-group">
                                    <input id="name" type="text"
                                        class="form-control @error('name') is-invalid @enderror" name="name"
                                        value="{{ old('name') }}" placeholder="Your name" required autocomplete="name" autofocus>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                <div class="form-group">
                                    <input id="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" placeholder="Email Id" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                <div class="form-group">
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
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password"
                                        required autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                <div class="form-group">
                                    <input id="password-confirm" type="password" class="form-control"
                                        name="password_confirmation" placeholder="Re-enter Password" required autocomplete="new-password">
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        {{ __('REGISTER') }}
                                    </button>

                                </div>

                                <div class="text-center mt-4 font-weight-light">
                                    Allready have an account? <a href="{{ url('/login') }}" class="text-primary">Login</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
   <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('js/template.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/todolist.js') }}"></script>
    <!-- endinject -->
    <!-- endinject -->
</body>

</html>