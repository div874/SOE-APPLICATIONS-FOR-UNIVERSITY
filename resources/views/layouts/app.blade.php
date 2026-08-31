<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'BTCS - Bubere Technology Consulting Services')</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    
    <!-- BTCS Modern Theme & Layout Styles -->
    <style>
        :root {
            --btcs-primary: #1e1b4b;
            --btcs-accent: #2563eb;
            --btcs-gradient: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #2563eb 100%);
            --btcs-bg-light: #f8fafc;
        }

        body {
            background-color: var(--btcs-bg-light);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .navbar {
            background: var(--btcs-gradient) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .navbar .navbar-brand-wrapper {
            background: transparent !important;
        }

        .btcs-brand-logo {
            font-size: 22px;
            font-weight: 900;
            color: #ffffff !important;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            text-decoration: none !important;
        }

        .btcs-brand-logo span.badge-btcs {
            background: #ffffff;
            color: #1e1b4b;
            padding: 3px 10px;
            border-radius: 8px;
            margin-right: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .btcs-brand-sub {
            font-size: 10px;
            font-weight: 500;
            color: rgba(255,255,255,0.75);
            display: block;
            margin-top: -2px;
        }

        .card {
            border-radius: 14px !important;
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        /* Modern Rounded Pill Buttons */
        .btn {
            border-radius: 8px !important;
            font-weight: 600 !important;
            letter-spacing: 0.3px;
            padding: 10px 20px;
            transition: all 0.25s ease-in-out !important;
        }

        .btn-primary {
            background: #1e1b4b !important;
            background-image: none !important;
            border: none !important;
            box-shadow: 0 3px 8px rgba(30, 27, 75, 0.2) !important;
        }

        .btn-primary:hover {
            background: #312e81 !important;
            background-image: none !important;
            transform: translateY(-1px);
        }

        .btn-success {
            background: #059669 !important;
            background-image: none !important;
            border: none !important;
            box-shadow: 0 3px 8px rgba(5, 150, 105, 0.2) !important;
        }

        .btn-success:hover {
            background: #047857 !important;
            background-image: none !important;
        }

        .btn-dark {
            background: #1f2937 !important;
            border: none !important;
        }

        .sidebar {
            background: #ffffff !important;
            box-shadow: 2px 0 15px rgba(0,0,0,0.03);
        }

        .sidebar .nav .nav-item.active > .nav-link {
            background: rgba(37, 99, 235, 0.08) !important;
            color: var(--btcs-accent) !important;
            border-radius: 8px;
            font-weight: 700;
        }

        .table thead th {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        .badge-pill {
            border-radius: 20px !important;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        @include('layouts.header')

        <div class="main-panel">
            @yield('content')
            @include('layouts.footer')
        </div>
    </div>

    <!-- plugins:js -->
    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('js/template.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/todolist.js') }}"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>

</html>