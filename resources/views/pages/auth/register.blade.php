<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Molemi Link — Register</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|display=swap" rel="stylesheet" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: #FEFCF5;
            color: #2C2A24;
            min-height: 100vh;
        }

        /* Header (same style as welcome) */
        .site-header {
            padding: 1rem 0;
            border-bottom: 1px solid #E8E2D4;
            background: #FEFCF5;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 0 1.25rem;
        }

        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2B5E2B;
            text-decoration: none;
            display: flex;
            gap: 0.4rem;
            align-items: center;
        }

        .logo span {
            color: #D98C2B;
        }

        /* Page layout */
        .page {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3rem 1rem;
        }

        .card {
            width: 100%;
            max-width: 520px;
            background: white;
            border: 1.5px solid #E8E2D4;
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        h2 {
            font-size: 1.6rem;
            color: #1A3A1A;
            margin-bottom: 0.4rem;
        }

        p {
            color: #5C5748;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #2C2A24;
            display: block;
            margin-bottom: 0.3rem;
        }

        input, select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #E8E2D4;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            outline: none;
            transition: 0.2s;
            background: #FEFCF5;
        }

        input:focus, select:focus {
            border-color: #2B5E2B;
        }

        .error {
            color: #D9534F;
            font-size: 0.75rem;
            margin-top: -0.7rem;
            margin-bottom: 0.8rem;
        }

        /* Button */
        .btn {
            width: 100%;
            padding: 0.85rem;
            border-radius: 9999px;
            border: none;
            background: #2B5E2B;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            font-size: 0.95rem;
        }

        .btn:hover {
            background: #1F451F;
            transform: translateY(-1px);
        }

        .footer-text {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.85rem;
        }

        .footer-text a {
            color: #2B5E2B;
            font-weight: 600;
            text-decoration: none;
        }

        .footer-text a:hover {
            color: #D98C2B;
        }

    </style>
</head>

<body>

<!-- HEADER -->
<header class="site-header">
    <div class="container header-inner">
        <a href="/" class="logo">
            🌿 MOLEMI <span>LINK</span>
        </a>

        <a href="{{ route('login') }}" style="color:#2B5E2B; font-weight:600; text-decoration:none;">
            Login
        </a>
    </div>
</header>

<!-- REGISTER FORM -->
<div class="page">
    <div class="card">

        <h2>Create Account</h2>
        <p>Join Molemi Link and connect to Botswana’s fresh farm network</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <!-- Email -->
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <!-- User Type -->
            <label>User Type</label>
            <select name="user_type" required>
                <option value="">Select type</option>
                <option value="buyer">Buyer</option>
            </select>
            @error('user_type') <div class="error">{{ $message }}</div> @enderror

            <!-- Phone -->
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required>
            @error('phone') <div class="error">{{ $message }}</div> @enderror

            <!-- District -->
            <label>District</label>
            <input type="text" name="district" value="{{ old('district') }}" required>
            @error('district') <div class="error">{{ $message }}</div> @enderror

            <!-- Password -->
            <label>Password</label>
            <input type="password" name="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <!-- Confirm -->
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <div class="footer-text">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </div>

    </div>
</div>

</body>
</html>