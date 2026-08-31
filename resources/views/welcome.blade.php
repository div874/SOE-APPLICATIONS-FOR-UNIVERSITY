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
            color: #1e293b;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #2563eb 100%);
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
            max-width: 580px;
            width: 90%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .btn-btcs-primary {
            background: linear-gradient(135deg, #1e1b4b 0%, #2563eb 100%);
            color: white !important;
            border-radius: 10px;
            padding: 14px 32px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.3s ease;
            margin: 8px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        .btn-btcs-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45);
        }
        .btn-btcs-outline {
            background: transparent;
            color: #1e1b4b !important;
            border: 2px solid #1e1b4b;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.3s ease;
            margin: 8px;
            display: inline-block;
        }
        .btn-btcs-outline:hover {
            background: #1e1b4b;
            color: #ffffff !important;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="overlay">
        <!-- BTCS Text Badge Logo -->
        <div class="d-inline-flex align-items-center bg-dark text-white px-4 py-3 rounded-lg shadow-sm mb-4">
            <span class="badge badge-light text-dark font-weight-bold p-2 mr-3" style="font-size: 22px; border-radius: 8px;">BTCS</span>
            <div class="text-left">
                <h4 class="font-weight-bold text-white mb-0" style="letter-spacing: 0.5px;">BTCS Portal</h4>
                <small class="text-white-50" style="font-size: 11px; display: block; line-height: 1.2;">Bubere Technology Consulting Services</small>
            </div>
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
