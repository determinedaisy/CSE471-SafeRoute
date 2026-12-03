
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

        button {
            background: white;
            color: #087f83;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <header>
        <h1>SafeRoute</h1>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </header>

    <main>
        <div class="welcome">
            <h2>Welcome to SafeRoute, {{ Auth::user()->name }}!</h2>

            <p>Your journey, your safety.</p>

            <p>You are successfully logged in.</p>

            <p>
                Account type: {{ ucfirst(Auth::user()->role) }}
            </p>
        </div>
    </main>

</body>
</html>
