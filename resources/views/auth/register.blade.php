<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
        }

        .card-box {
            max-width: 400px;
            margin: 80px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            /* Added small black border and tightened shadow */
            border: 1px solid #000; 
            box-shadow: 4px 4px 0px rgba(0,0,0,0.1);
        }

        .form-control {
            border: 1px solid #000;
            border-radius: 8px;
            padding: 10px;
        }

        .form-control:focus {
            border-color: #000;
            box-shadow: 0 0 0 2px rgba(0,0,0,0.05);
        }

        /* Match the primary button style from login */
        .btn-primary {
            background: #000;
            border: 1px solid #000;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #333;
            border-color: #000;
            /* Using a subtle black hover shadow */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            transform: translateY(-1px);
        }

        a {
            color: #000;
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="card-box">

    <h3 class="text-center mb-4">Register</h3>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <input type="text" name="name" class="form-control mb-3" placeholder="Name">

        <input type="email" name="email" class="form-control mb-3" placeholder="Email">

        <input type="password" name="password" class="form-control mb-3" placeholder="Password">

        <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirm Password">

        <button class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center mt-3">
        Already have an account?
        <a href="/login">Login</a>
    </p>

</div>

</body>
</html>
