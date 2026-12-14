<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'LaraQuiz') }} - The Best Quiz Platform</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
        <style>
            :root {
                --primary: #4f46e5;
                --primary-hover: #4338ca;
                --bg: #0f172a;
                --text: #f8fafc;
                --text-muted: #94a3b8;
            }
            body {
                font-family: 'Inter', sans-serif;
                background-color: var(--bg);
                color: var(--text);
                margin: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                overflow-x: hidden;
            }
            .navbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 2rem 4rem;
            }
            .navbar .logo {
                font-size: 1.5rem;
                font-weight: 800;
                color: white;
                text-decoration: none;
                letter-spacing: -0.5px;
            }
            .navbar .logo span {
                color: var(--primary);
            }
            .nav-links a {
                color: var(--text);
                text-decoration: none;
                margin-left: 2rem;
                font-weight: 600;
                transition: color 0.3s;
            }
            .nav-links a:hover {
                color: var(--primary);
            }
            .hero {
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
                padding: 4rem 2rem;
                position: relative;
            }
            .hero::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(79,70,229,0.15) 0%, rgba(15,23,42,0) 70%);
                z-index: -1;
                border-radius: 50%;
            }
            .hero h1 {
                font-size: 4rem;
                font-weight: 800;
                margin-bottom: 1rem;
                line-height: 1.1;
                letter-spacing: -1px;
            }
            .hero h1 span {
                background: linear-gradient(to right, #818cf8, #c084fc);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            .hero p {
                font-size: 1.25rem;
                color: var(--text-muted);
                max-width: 600px;
                margin-bottom: 3rem;
                line-height: 1.6;
            }
            .btn-primary {
                background-color: var(--primary);
                color: white;
                padding: 1rem 2.5rem;
                border-radius: 9999px;
                text-decoration: none;
                font-weight: 600;
                font-size: 1.125rem;
                transition: all 0.3s;
                box-shadow: 0 4px 14px 0 rgba(79, 70, 229, 0.39);
            }
            .btn-primary:hover {
                background-color: var(--primary-hover);
                transform: translateY(-2px);
                box-shadow: 0 6px 20px 0 rgba(79, 70, 229, 0.39);
            }
            .features {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
                padding: 4rem;
                max-width: 1200px;
                margin: 0 auto;
            }
            .feature-card {
                background: rgba(255,255,255,0.03);
                border: 1px solid rgba(255,255,255,0.05);
                padding: 2.5rem;
                border-radius: 1.5rem;
                text-align: center;
                transition: transform 0.3s;
            }
            .feature-card:hover {
                transform: translateY(-5px);
            }
            .feature-card h3 {
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            .feature-card p {
                color: var(--text-muted);
                line-height: 1.6;
            }
        </style>
    </head>
    <body>
        <nav class="navbar">
            <a href="/" class="logo">Lara<span>Quiz</span></a>
            <div class="nav-links">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/home') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <main class="hero">
            <h1>Master Your Knowledge<br>with <span>LaraQuiz</span></h1>
            <p>The ultimate platform to create, take, and manage quizzes. Track your progress, challenge yourself, and achieve mastery.</p>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="btn-primary">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">Get Started Now</a>
                @endauth
            @endif
        </main>

        <section class="features">
            <div class="feature-card">
                <h3>Create Custom Quizzes</h3>
                <p>Easily build engaging quizzes with multiple question types and topics.</p>
            </div>
            <div class="feature-card">
                <h3>Track Analytics</h3>
                <p>Get detailed insights into scores, completions, and average performance.</p>
            </div>
            <div class="feature-card">
                <h3>Manage Users</h3>
                <p>Effortlessly handle students, roles, and permissions in one place.</p>
            </div>
        </section>
    </body>
</html>
