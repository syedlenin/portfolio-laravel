<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        :root {
            --accent: #6C63FF;
            --accent2: #43CBFF;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #0A0A0F;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
            position: relative;
            z-index: 1;
        }
        .brand-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            margin: 0 auto 1.5rem;
        }
        .form-control {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.12);
            color: #fff;
            border-radius: 10px;
            padding: .75rem 1rem;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.1);
            border-color: var(--accent);
            color: #fff;
            box-shadow: 0 0 0 3px rgba(108,99,255,.2);
        }
        .btn-auth {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            padding: .75rem;
            width: 100%;
            transition: opacity .2s;
        }
        .btn-auth:hover { opacity: .85; color: #fff; }
        .input-prefix {
            background: transparent;
            border-color: rgba(255,255,255,.12) !important;
            color: #9ca3af;
        }
        .dots {
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(108,99,255,.15) 0%, transparent 70%);
            top: -200px; left: -200px;
            pointer-events: none;
        }
        .dots2 {
            position: fixed;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(67,203,255,.1) 0%, transparent 70%);
            bottom: -100px; right: -100px;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="dots"></div>
    <div class="dots2"></div>

    <div class="auth-card">
        <div class="brand-logo">P</div>

        @yield('content')

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-muted small text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>Back to Portfolio
            </a>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
