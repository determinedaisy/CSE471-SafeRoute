
<!DOCTYPE html>
<html>
<head>
    <title>SafeRoute Login</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background: white;
            width: 400px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 {
            color: #087f83;
            text-align: center;
            margin-bottom: 8px;
        }

        p {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #087f83;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #06696d;
        }

        a {
            color: #087f83;
            text-decoration: none;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        .register-link {
            margin-top: 22px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-container">

        <h1>SafeRoute</h1>
        <p>Your journey, your safety.</p>

        <h2>Welcome Back</h2>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <label>Email Address</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <div class="register-link">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </div>

    </div>

</body>
</html>
