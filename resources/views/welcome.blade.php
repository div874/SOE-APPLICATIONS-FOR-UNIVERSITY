<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <title>Loan Processing Application</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            color: #333;
            background: url("{{ asset('images/background.webp') }}") no-repeat center center fixed;
            background-size: cover; /* Full-screen background */
            padding: 0;
            margin: 0;
        }
        .overlay {
            background: rgba(255, 255, 255, 0.9); /* White background with opacity */
            padding: 60px;
            border-radius: 15px;
            text-align: center;
            max-width: 600px;
            margin: 100px auto; /* Centered vertically and horizontally */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Soft shadow for depth */
        }
        .logo {
            height: 80px; /* Increased logo size */
            margin-bottom: 30px;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #007bff;
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: #555;
        }
        .btn-custom {
            background: linear-gradient(45deg, #007bff, #0056b3); /* Gradient background */
            color: white;
            border-radius: 25px; /* Rounded edges */
            padding: 12px 30px; /* Larger padding for better click area */
            text-decoration: none;
            transition: background 0.3s, transform 0.3s, box-shadow 0.3s; /* Added box-shadow transition */
            margin: 5px; /* Add margin between buttons */
            border: none; /* No border for a cleaner look */
            box-shadow: 0 2px 10px rgba(0, 123, 255, 0.5); /* Subtle shadow effect */
        }
        .btn-custom:hover {
            background: linear-gradient(45deg, #0056b3, #004085); /* Darker gradient on hover */
            transform: translateY(-2px); /* Slight lift effect on hover */
            box-shadow: 0 4px 20px rgba(0, 123, 255, 0.5); /* Increased shadow on hover */
        }
    </style>
</head>
<body>

    <div class="overlay">
        <img src="{{ asset('images/logo.jpg') }}" alt="Company Logo" class="logo"> <!-- Replace with your logo URL -->
        <h2>WELCOME</h2>
        <p>Expert guidance for your educational journey abroad. International Business College Manchester.</p>
        <a href="{{ route('login') }}" class="btn btn-custom">Login</a>
        <a href="{{ route('register') }}" class="btn btn-custom">Register</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
