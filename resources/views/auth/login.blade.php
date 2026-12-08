<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Pengurus - Silih Asih</title>
    <meta name="robots" content="noindex, nofollow">
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #348E38;
            --secondary: #525368;
            --light: #E8F5E9;
            --dark: #0F4229;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Open Sans', sans-serif;
            background: #F4F6F5;
            position: relative;
            overflow-x: hidden;
        }

        .topbar-strip {
            background: var(--dark);
            height: 12px;
            position: relative;
            z-index: 2;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            padding: 0 48px;
            height: 64px;
            box-shadow: 0 0 30px rgba(0, 0, 0, .06);
            position: relative;
            z-index: 2;
        }

        .topbar .brand {
            font-family: 'Jost', sans-serif;
            font-weight: 700;
            font-size: 32px;
            color: var(--primary);
            text-decoration: none;
            margin: 0;
        }

        .topbar .portal-label {
            font-family: 'Jost', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: var(--dark);
        }

        /* Spark Admin Login Canvas & Ambient Shapes */
        .login-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .login-bg-shape {
            position: absolute;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(180, 241, 5, 0.14) 0%, rgba(52, 142, 56, 0.04) 55%, rgba(244, 246, 245, 0) 72%);
            z-index: 0;
            pointer-events: none;
        }

        .login-bg-shape-1 { top: -180px; right: -120px; }
        .login-bg-shape-2 { bottom: -200px; left: -140px; }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #FFFFFF;
            border-radius: 24px;
            border: 1px solid rgba(15, 66, 41, 0.08);
            padding: 2.5rem;
            box-shadow: 0 20px 45px rgba(5, 28, 18, 0.06);
            position: relative;
            z-index: 1;
        }

        .login-card h1 {
            font-family: 'Jost', sans-serif;
            font-weight: 700;
            font-size: 1.75rem;
            text-align: center;
            margin: 0 0 6px;
            color: #051C12;
        }

        .login-card .subtitle {
            text-align: center;
            color: #6C7E75;
            font-size: 0.9rem;
            margin: 0 0 1.75rem;
        }

        label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 0.45rem;
            color: #051C12;
        }

        .field { margin-bottom: 1.25rem; position: relative; }

        .field input {
            width: 100%;
            padding: 0.78rem 1rem;
            font-size: 0.92rem;
            font-family: inherit;
            border: 1px solid rgba(15, 66, 41, 0.14);
            border-radius: 12px;
            background: #F4F6F5;
            color: #051C12;
            outline: none;
            transition: all 0.2s ease;
        }

        .field input::placeholder {
            color: #8c9b93;
        }

        .field input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(52, 142, 56, 0.12);
            background: #FFFFFF;
        }

        .field.has-toggle input { padding-right: 46px; }

        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 39px;
            background: none;
            border: 0;
            color: #6C7E75;
            font-size: 18px;
            cursor: pointer;
            padding: 0;
        }

        .toggle-pass:hover { color: #051C12; }

        .btn-login {
            width: 100%;
            padding: 0.85rem 1.25rem;
            border: 0;
            border-radius: 12px;
            background: #072F1F;
            color: #FFFFFF;
            font-family: 'Jost', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 0.35rem;
        }

        .btn-login:hover {
            background: #051C12;
            box-shadow: 0 6px 18px rgba(5, 28, 18, 0.18);
        }

        .btn-login:active { transform: scale(0.99); }

        .alert {
            background: rgba(239, 68, 68, 0.1);
            color: #DC2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
        }

        .alert.info {
            background: rgba(52, 142, 56, 0.1);
            color: #072F1F;
            border-color: rgba(52, 142, 56, 0.2);
        }

        @media (max-width: 575.98px) {
            .topbar { padding: 0 20px; }
            .login-card { padding: 2rem 1.5rem; border-radius: 20px; }
        }
    </style>
</head>

<body>
    <div class="topbar-strip"></div>
    <header class="topbar">
        <span class="brand">Silih Asih</span>
        <span class="portal-label">Portal Login</span>
    </header>

    <div class="login-wrap">
    <div class="login-bg-shape login-bg-shape-1"></div>
    <div class="login-bg-shape login-bg-shape-2"></div>
    <main class="login-card">
        <h1>Selamat Datang</h1>
        <p class="subtitle">Silakan login ke Portal Pengurus Silih Asih.</p>

        @if (session('info'))
            <div class="alert info">{{ session('info') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('portal.login.submit') }}">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                    placeholder="Masukkan username Anda" autocomplete="username" required autofocus>
            </div>

            <div class="field has-toggle">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Masukkan password Anda" autocomplete="current-password" required>
                <button type="button" class="toggle-pass" id="togglePassword" aria-label="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn-login" id="btnLogin">Masuk</button>
        </form>
    </main>
    </div>

    <script>
        const pass = document.getElementById('password');
        const btn = document.getElementById('togglePassword');
        btn.addEventListener('click', () => {
            const show = pass.type === 'password';
            pass.type = show ? 'text' : 'password';
            btn.innerHTML = '<i class="bi bi-eye' + (show ? '-slash' : '') + '"></i>';
        });
    </script>
</body>

</html>
