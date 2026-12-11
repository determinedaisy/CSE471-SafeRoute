<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeRoute | Create Account</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f1f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .container {
            width: 100%;
            max-width: 950px;
            display: flex;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .left {
            width: 42%;
            background: #087f83;
            color: white;
            padding: 55px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left h1 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .left p {
            line-height: 1.7;
            color: #e1f5f3;
        }

        .right {
            width: 58%;
            padding: 45px;
        }

        .right h2 {
            color: #183b3d;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #334b4c;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5e1e1;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #087f83;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #087f83;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #06676a;
        }

        .login {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 14px;
        }

        .login a {
            color: #087f83;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 700px) {
            .container {
                flex-direction: column;
            }

            .left, .right {
                width: 100%;
            }

            .left {
                padding: 30px;
            }

            .right {
                padding: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="left">
            <h1>SafeRoute</h1>
            <p>
                Your journey, your safety.

                Plan your trips, share your live location
                with trusted contacts, and get help
                whenever you need it.
            </p>
        </div>

        <div class="right">

            <h2>Create Your Account</h2>
            <p class="subtitle">Join SafeRoute and travel with confidence.</p>

            <form action="{{ route('register.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit">Create Account</button>

            </form>

            <div class="login">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </div>

        </div>

    </div>

</body>
</html>
