
<!DOCTYPE html>
<html>
<head>
    <title>SafeRoute Homepage</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f7f7;
        }

        header {
            background: #087f83;
            color: white;
            padding: 22px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
        }

        nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            border: 1px solid white;
        }

        nav a:hover {
            background: white;
            color: #087f83;
        }

        main {
            padding: 60px 50px;
            text-align: center;
        }

        .welcome {
            background: white;
            padding: 45px;
            border-radius: 12px;
            max-width: 700px;
            margin: auto;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .welcome h2 {
            color: #087f83;
        }

        .welcome p {
            color: #555;
            line-height: 1.7;
        }

        .primary-btn {
            display: inline-block;
            background: #087f83;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 15px;
        }

        .primary-btn:hover {
            background: #066669;
        }
    </style>
</head>

<body>

    <header>
        <h1>SafeRoute</h1>

        <nav>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>

    <main>
        <div class="welcome">

            @auth
                <h2>Welcome to SafeRoute, {{ Auth::user()->name }}!</h2>

                <p>Your journey, your safety.</p>

                <p>You are successfully logged in.</p>

                <p>
                    Account type:
                    {{ ucfirst(Auth::user()->role) }}
                </p>

                <a href="{{ route('dashboard') }}" class="primary-btn">
                    Go to Dashboard
                </a>
            @else
                <h2>Welcome to SafeRoute!</h2>

                <p>Your journey, your safety.</p>

                <p>
                    Discover a safer and smarter way to plan your journeys.
                    Join SafeRoute and make your travel experience safer.
                </p>

                <a href="{{ route('register') }}" class="primary-btn">
                    Get Started
                </a>
            @endauth

        </div>
    </main>

</body>
</html>
