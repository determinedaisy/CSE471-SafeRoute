
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeRoute | Your Journey, Your Safety</title>

    <style>

        /* Global colours */

        :root {
            --primary: #397f83;
            --primary-dark: #286369;
            --background: #f2f8f8;
            --heading: #193f46;
            --muted: #64748b;
            --white: #ffffff;
            --border: #d4e5e5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--heading);
            line-height: 1.6;
        }

        /* Header */

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 6%;
            background: var(--white);
            border-bottom: 1px solid var(--border);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -1px;
        }

        .logo-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
        }

        .navbar p {
            margin: 0;
            font-size: 14px;
            color: var(--muted);
        }

        /* Main layout */

        main {
            flex: 1;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 25px 40px 45px;
        }

        /* Centred hero section */

        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 55px 20px 45px;
        }

        .hero-content {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
        }

        .tagline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #e0eeee;
            color: var(--primary-dark);
            border-radius: 30px;
            padding: 8px 18px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            margin: 0 0 22px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 64px);
            line-height: 1.15;
            letter-spacing: -2px;
            margin: 0 0 12px;
            font-weight: 800;
        }

        .hero h2 {
            font-size: clamp(22px, 3vw, 32px);
            color: var(--primary);
            font-weight: 600;
            margin: 0 0 22px;
        }

        .description {
            color: var(--muted);
            font-size: 17px;
            max-width: 620px;
            margin: 0 auto 30px;
            line-height: 1.8;
        }

        /* Authentication buttons */

        .auth-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .register-btn,
        .login-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            min-width: 160px;
            padding: 13px 28px;
            border: 2px solid var(--primary);
            border-radius: 10px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .register-btn {
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 15px rgba(57, 127, 131, 0.18);
        }

        .login-btn {
            background: transparent;
            color: var(--primary-dark);
        }

        .register-btn:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .login-btn:hover {
            background: #e0eeee;
            transform: translateY(-2px);
        }

        .register-btn:focus-visible,
        .login-btn:focus-visible {
            outline: 3px solid var(--primary-dark);
            outline-offset: 4px;
        }

        /* Features section */

        .features-section {
            margin-top: 20px;
        }

        .section-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 24px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 26px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(25, 63, 70, 0.04);
            transition: 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(25, 63, 70, 0.08);
        }

        .feature-icon {
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            background: #e4f1f1;
            color: var(--primary);
            border-radius: 14px;
        }

        .feature-icon svg {
            width: 28px;
            height: 28px;
        }

        .feature-card h3 {
            font-size: 18px;
            color: var(--heading);
            margin: 0 0 8px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        /* Footer */

        footer {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            padding: 18px;
            border-top: 1px solid var(--border);
        }

        footer p {
            margin: 0;
        }

        /* Responsive design */

        @media (max-width: 768px) {

            main {
                padding: 20px;
            }

            .navbar {
                justify-content: center;
                padding: 16px;
            }

            .navbar p {
                display: none;
            }

            .hero {
                padding: 40px 0;
            }

            .hero h1 {
                letter-spacing: -1px;
            }

            .description {
                font-size: 15px;
            }

            .features {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .tagline {
                font-size: 10px;
                letter-spacing: 1px;
            }
        }

        @media (max-width: 400px) {

            .register-btn,
            .login-btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .register-btn,
            .login-btn,
            .feature-card {
                transition: none;
            }

            .register-btn:hover,
            .login-btn:hover,
            .feature-card:hover {
                transform: none;
            }
        }

    </style>

</head>

<body>

    <!-- Header -->

    <header class="navbar">

        <div class="logo">

            <div class="logo-icon">
                <svg width="26" height="26"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>

                </svg>
            </div>

            SafeRoute

        </div>

        <p>Commute Safety &amp; Trip Sharing</p>

    </header>

    <main>

        <!-- Hero section -->

        <section class="hero">

            <div class="hero-content">

                <p class="tagline">
                    YOUR JOURNEY, YOUR SAFETY
                </p>

                <h1>Every journey matters.</h1>

                <h2>Travel smarter. Stay connected.</h2>

                <p class="description">
                    Plan your journeys, share your trips with
                    trusted contacts and explore your city
                    with greater awareness.
                </p>

                <div class="auth-buttons">

                    <a href="{{ route('register') }}"
                       class="register-btn">

                        Register

                        <svg width="18" height="18"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>

                        </svg>

                    </a>

                    <a href="{{ route('login') }}"
                       class="login-btn">
                        Log In
                    </a>

                </div>

            </div>

        </section>

        <!-- Features section -->

        <section class="features-section">

            <h2 class="section-title">
                A smarter way to commute
            </h2>

            <div class="features">

                <!-- Route planning -->

                <div class="feature-card">

                    <div class="feature-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <circle cx="6" cy="18" r="3"/>
                            <circle cx="18" cy="6" r="3"/>
                            <path d="M9 18h8a4 4 0 0 0 0-8H7a4 4 0 0 1 0-8h8"/>

                        </svg>

                    </div>

                    <h3>Smart Route Planning</h3>

                    <p>
                        Plan your routes and manage
                        your everyday journeys.
                    </p>

                </div>

                <!-- Commute safety -->

                <div class="feature-card">

                    <div class="feature-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                            <path d="m9 12 2 2 4-4"/>

                        </svg>

                    </div>

                    <h3>Commute Safety</h3>

                    <p>
                        Stay aware and connected
                        with your trusted contacts.
                    </p>

                </div>

                <!-- Travel insights -->

                <div class="feature-card">

                    <div class="feature-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M3 3v18h18"/>
                            <path d="M8 16v-3"/>
                            <path d="M13 16V8"/>
                            <path d="M18 16V4"/>

                        </svg>

                    </div>

                    <h3>Travel Insights</h3>

                    <p>
                        Review your trip history
                        and understand your travel habits.
                    </p>

                </div>

            </div>

        </section>

    </main>

    <!-- Footer -->

    <footer>
        <p>&copy; {{ date('Y') }} SafeRoute. Your journey, your safety.</p>
    </footer>

</body>

</html>
