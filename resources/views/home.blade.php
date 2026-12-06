
<main>
    @guest
        <div class="welcome">
            <h2>Welcome to SafeRoute!</h2>

            <p>Your journey, your safety.</p>

            <p>
                Discover a safer and smarter way to plan your journeys.
                Join SafeRoute and make your travel experience safer.
            </p>

            <a href="{{ route('register') }}" class="primary-btn">
                Get Started
            </a>
        </div>
    @else
        <div class="welcome">
            <h2>Welcome back, {{ Auth::user()->name }}!</h2>
            <p>Your journey, your safety.</p>

            <a href="{{ route('dashboard') }}" class="primary-btn">
                Open Dashboard
            </a>
        </div>
    @endguest
</main>
