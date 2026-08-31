<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <title>BTCS - Bubere Technology Consulting Services</title>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #2c3345;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .overlay {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 620px;
            width: 90%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        .btn-btcs-primary {
            background: #d92323 !important;
            background-image: none !important;
            color: white !important;
            border-radius: 10px;
            padding: 14px 32px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.3s ease;
            margin: 8px;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(217, 35, 35, 0.25);
        }
        .btn-btcs-primary:hover {
            background: #b91c1c !important;
            transform: translateY(-2px);
        }
        .btn-btcs-outline {
            background: transparent;
            color: #d92323 !important;
            border: 2px solid #d92323;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.3s ease;
            margin: 8px;
            display: inline-block;
        }
        .btn-btcs-outline:hover {
            background: #d92323;
            color: #ffffff !important;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="overlay">
        <!-- BTCS Official Logo Image -->
        <div class="brand-logo text-center mb-4">
            <img src="{{ asset('images/btcs_logo.png') }}" alt="Bubere Technology Consulting Services Logo" style="max-width: 380px; width: 100%; height: auto;" />
        </div>

        <h2 class="font-weight-bold text-dark mb-2">Welcome to BTCS Portal</h2>
        <p class="text-muted mb-4">Global Education & Technology Consulting Solutions. Seamless Loan Processing & University Admissions Management.</p>

        <div>
            <a href="{{ route('login') }}" class="btn-btcs-primary">Login to Portal &rarr;</a>
            <a href="{{ route('register') }}" class="btn-btcs-outline">Register Account</a>
        </div>
    </div>

</body>
</html>
