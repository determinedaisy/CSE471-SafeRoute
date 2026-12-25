
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SafeRoute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html, body {
            margin: 0;
            min-height: 100%;
        }

        body {
            background: #F5F8F9;
            color: #344b50;
        }

        /* TOPBAR */
        .topbar {
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            padding: 0 25px;
            gap: 20px;
            border-bottom: 1px solid #e8eeee;
            position: sticky;
            top: 0;
            z-index: 300;
        }

        .menu-toggle {
            border: none;
            background: #e8f7f7;
            color: #087f83;
            font-size: 23px;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            cursor: pointer;
        }

        .menu-toggle:hover {
            background: #d5eeee;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: #087f83;
            text-decoration: none;
        }

        .topbar-right {
            margin-left: auto;
            color: #657a7e;
            font-size: 14px;
        }

        /* APP CONTAINER */
        .app-container {
            display: flex;
            min-height: calc(100vh - 70px);
            align-items: flex-start;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-width: 250px;
            height: calc(100vh - 70px);
            position: sticky;
            top: 70px;
            background: white;
            padding: 18px 15px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #e8eeee;
            transition: margin-left 0.3s ease;
            overflow: hidden;
        }

        .sidebar-heading {
            color: #9aabad;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.2px;
            padding: 5px 13px 12px;
            flex-shrink: 0;
        }

        /* ONLY THIS SECTION SCROLLS */
        .sidebar-nav {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #cbdada transparent;
            padding-right: 3px;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #cbdada;
            border-radius: 10px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #607579;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #eaf7f7;
            color: #087f83;
        }

        .sidebar a.active {
            background: #e1f4f4;
            color: #087f83;
            font-weight: bold;
        }

        .nav-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 18px;
        }

        /* LOGOUT STAYS AT THE BOTTOM */
        .sidebar-bottom {
            flex-shrink: 0;
            margin-top: 10px;
            border-top: 1px solid #edf1f1;
            padding-top: 10px;
            background: white;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            color: #bd5555;
            font-size: 14px;
            border-radius: 8px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #fff0f0;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 35px;
            background: #F5F8F9;
        }

        /* DESKTOP SIDEBAR TOGGLE */
        body.sidebar-hidden .sidebar {
            margin-left: -250px;
        }

        .mobile-overlay {
            display: none;
        }

        /* MOBILE RESPONSIVENESS */
        @media (max-width: 768px) {

            .topbar {
                padding: 0 15px;
            }

            .sidebar {
                position: fixed;
                top: 70px;
                bottom: 0;
                left: 0;
                height: calc(100dvh - 70px);
                width: 250px;
                min-width: 250px;
                z-index: 200;
                margin-left: 0;
                transition: transform 0.3s ease;
                box-shadow: 5px 0 20px rgba(0,0,0,0.08);
            }

            body.sidebar-hidden .sidebar {
                margin-left: 0;
                transform: translateX(-100%);
            }

            body:not(.sidebar-hidden) .mobile-overlay {
                display: block;
                position: fixed;
                inset: 70px 0 0;
                background: rgba(0,0,0,0.25);
                z-index: 150;
            }

            .main-content {
                width: 100%;
                padding: 22px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="sidebar-hidden">

    <header class="topbar">

        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Toggle navigation"
            aria-expanded="false">
            &#9776;
        </button>

        <a href="{{ route('home') }}" class="brand">
            SafeRoute
        </a>

        <div class="topbar-right">
            @auth
                {{ Auth::user()->name }}
            @else
                Your journey, your safety.
            @endauth
        </div>

    </header>

    @auth

        <div class="app-container">

            <aside class="sidebar" id="sidebar">

                <div class="sidebar-heading">
                    MAIN MENU
                </div>

                <nav class="sidebar-nav">

                    {{-- Dashboard --}}
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="nav-icon">&#9635;</span>
                        Dashboard
                    </a>

                    {{-- Trusted Contacts --}}
                    <a href="{{ route('trusted-contacts.index') }}"
                       class="{{ request()->routeIs('trusted-contacts.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9825;</span>
                        Trusted Contacts
                    </a>

                    {{-- SOS Preferences --}}
                    <a href="{{ route('sos-preferences.index') }}"
                       class="{{ request()->routeIs('sos-preferences.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9881;</span>
                        SOS Preferences
                    </a>


    @if(auth()->user()->role === 'admin')

        <a href="{{ route('admin.trip-statistics') }}"
           class="nav-link {{ request()->routeIs('admin.trip-statistics') ? 'active' : '' }}">
            <span class="nav-icon">▥</span>
            <span>Trip Statistics</span>
        </a>

    @else

        <a href="{{ route('trips.index') }}"
           class="nav-link {{ request()->routeIs('trips.index') ? 'active' : '' }}">
            <span class="nav-icon">✈</span>
            <span>Trip Planner</span>
        </a>

        <a href="{{ route('trips.history') }}"
           class="nav-link {{ request()->routeIs('trips.history') ? 'active' : '' }}">
            <span class="nav-icon">✉</span>
            <span>Trip History</span>
        </a>

    @endif



                    

                    {{-- Report Unsafe Area --}}
                    <a href="{{ route('safety.report') }}"
                       class="{{ request()->routeIs('safety.report') && ! in_array(request('tab'), ['requests', 'rank']) ? 'active' : '' }}">
                        <span class="nav-icon">&#9873;</span>
                        Report Unsafe Area
                    </a>

                    {{-- Report Verification --}}
                    <a href="{{ route('safety.report', ['tab' => 'requests']) }}"
                       class="{{ request()->routeIs('safety.report') && in_array(request('tab'), ['requests', 'rank']) ? 'active' : '' }}">
                        <span class="nav-icon">&#9733;</span>
                        Report Verification
                    </a>
                    @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('safety.admin.reports') }}"
                       class="{{ request()->routeIs('safety.admin.reports') ? 'active' : '' }}">
                        <span class="nav-icon">&#10003;</span>
                        Review Reports
                    </a>
                    @endif

                    {{-- Safety Heatmap --}}
                    <a href="{{ route('safety.heatmap') }}"
                       class="{{ request()->routeIs('safety.heatmap') ? 'active' : '' }}">
                        <span class="nav-icon">&#9728;</span>
                        Safety Heatmap
                    </a>

                    {{-- Safer Routes --}}
                    <a href="{{ route('safety.safer-routes') }}"
                       class="{{ request()->routeIs('safety.safer-routes') ? 'active' : '' }}">
                        <span class="nav-icon">&#10148;</span>
                        Safer Routes
                    </a>

                    {{-- Area Risk Summary --}}
                    <a href="{{ route('risk-summary.index') }}"
                       class="{{ request()->routeIs('risk-summary.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9888;</span>
                        Area Risk Summary
                    </a>

                    {{-- Safe Places --}}
                    <a href="{{ route('safe-places.index') }}"
                       class="{{ request()->routeIs('safe-places.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9962;</span>
                        Safe Places
                    </a>

                    {{-- My Alert History --}}
                    @if(auth()->user()?->role !== 'admin')
                        <a href="{{ route('my-alerts.index') }}"
                           class="{{ request()->routeIs('my-alerts.*') ? 'active' : '' }}">
                            <span class="nav-icon">&#128203;</span>
                            My Alert History
                        </a>
                    @endif
                    {{-- AI Backup Agent --}}
                    @if(auth()->user()?->role === 'admin')
                        <a href="{{ route('admin.ai-backup') }}"
                           class="{{ request()->routeIs('admin.ai-backup*') ? 'active' : '' }}">
                            <span class="nav-icon">✦</span>
                            AI Backup Agent
                        </a>
                    @endif

                    {{-- Alert Log & Analytics --}}
                    @if(auth()->user()?->role === 'admin')
                        <a href="{{ route('alerts.index') }}"
                           class="{{ request()->routeIs('alerts.*') ? 'active' : '' }}">
                            <span class="nav-icon">&#9776;</span>
                            Alert Log & Analytics
                        </a>
                    @endif

                </nav>

                {{-- LOGOUT --}}
                <div class="sidebar-bottom">

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-button">
                            <span class="nav-icon">&#8617;</span>
                            Logout
                        </button>
                    </form>

                </div>

            </aside>

            <div class="mobile-overlay" id="mobileOverlay"></div>

            <main class="main-content">
                @yield('content')
            </main>

        </div>

    @else

        <main class="main-content">
            @yield('content')
        </main>

    @endauth

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const mobileOverlay = document.getElementById('mobileOverlay');

        if (menuToggle) {
            menuToggle.addEventListener('click', function () {

                document.body.classList.toggle('sidebar-hidden');

                const isOpen =
                    !document.body.classList.contains('sidebar-hidden');

                menuToggle.setAttribute('aria-expanded', isOpen);
            });
        }

        if (mobileOverlay && menuToggle) {
            mobileOverlay.addEventListener('click', function () {

                document.body.classList.add('sidebar-hidden');

                menuToggle.setAttribute('aria-expanded', 'false');
            });
        }
    </script>

    @include('partials.popups')
    @stack('scripts')

</body>
</html>
