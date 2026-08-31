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
            --btcs-primary: #1e293b;
            --btcs-accent: #be123c;
            --btcs-cyan: #0284c7;
            --btcs-bg-light: #f8fafc;
        }

        body {
            background-color: var(--btcs-bg-light);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }

        .navbar {
            background: #ffffff !important;
            border-bottom: 2px solid #e2e8f0 !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .navbar .navbar-brand-wrapper {
            background: #ffffff !important;
        }

        .card {
            border-radius: 12px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03) !important;
        }

        /* Solid Color Buttons matching Logo */
        .btn {
            border-radius: 8px !important;
            font-weight: 600 !important;
            letter-spacing: 0.3px;
            padding: 10px 20px;
            transition: all 0.25s ease-in-out !important;
        }

        .btn-primary {
            background: #1e293b !important;
            background-image: none !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 3px 8px rgba(30, 41, 59, 0.2) !important;
        }

        .btn-primary:hover {
            background: #334155 !important;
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