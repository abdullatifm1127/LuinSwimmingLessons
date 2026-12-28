<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background-color: #dff0f0;
            color: #1a2e44;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ---- TOPBAR ---- */
        .topbar {
            height: 60px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 48px;
            flex-shrink: 0;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .topbar-logo {
            width: 38px; height: 38px;
            background: #3b82f6;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .topbar-logo svg { width: 22px; height: 22px; }
        .topbar-brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .topbar-brand-name { font-size: 16px; font-weight: 700; color: #1a2e44; }
        .topbar-brand-sub  { font-size: 8px;  font-weight: 600; color: #64748b; letter-spacing: 0.12em; text-transform: uppercase; }

        .topbar-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
            transition: gap .15s;
        }
        .topbar-back:hover { gap: 10px; }
        .topbar-back svg { width: 16px; height: 16px; }

        /* ---- MAIN CONTENT ---- */
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 48px;
        }

        .login-card {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 460px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 48px rgba(26,46,68,0.13);
        }

        /* ---- LEFT PANEL (image) ---- */
        .login-left {
            flex: 0 0 420px;
            position: relative;
            background: linear-gradient(135deg, #1e6fa8, #0ea5e9);
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1560090995-01632a28895b?w=800&q=80') center/cover no-repeat;
        }
        /* dark gradient overlay at bottom */
        .login-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.05) 0%, rgba(10,30,60,0.72) 100%);
        }

        .login-left-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px;
            padding: 5px 14px;
        }
        .login-left-badge svg { width: 14px; height: 14px; color: #fff; }
        .login-left-badge span {
            font-size: 10px; font-weight: 700;
            color: #fff; letter-spacing: 0.1em; text-transform: uppercase;
        }

        .login-left-text {
            position: absolute;
            bottom: 32px;
            left: 28px;
            right: 28px;
            z-index: 2;
        }
        .login-left-text h2 {
            font-size: 36px;
            font-weight: 800;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 12px;
        }
        .login-left-text p {
            font-size: 14px;
            color: rgba(255,255,255,0.80);
            line-height: 1.6;
        }

        /* ---- RIGHT PANEL (form) ---- */
        .login-right {
            flex: 1;
            background: #ffffff;
            padding: 48px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-eyebrow {
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .form-title {
            font-size: 30px;
            font-weight: 800;
            color: #1a2e44;
            margin-bottom: 8px;
            line-height: 1.15;
        }
        .form-subtitle {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        /* Form fields */
        .field { margin-bottom: 20px; }
        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1a2e44;
            margin-bottom: 7px;
        }

        .input-wrap { position: relative; }
        .input-wrap input {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid #d1d9e0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: #1a2e44;
            background: #fff;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-wrap input::placeholder { color: #94a3b8; }
        .input-wrap input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }

        /* Password toggle */
        .pwd-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 2px;
            color: #94a3b8;
            display: flex; align-items: center;
            transition: color .2s;
        }
        .pwd-toggle:hover { color: #2563eb; }
        .pwd-toggle svg { width: 18px; height: 18px; }
        .input-wrap input[type="password"] { padding-right: 44px; }

        /* Remember + forgot */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .remember input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: #2563eb;
            cursor: pointer;
        }
        .remember span { font-size: 13px; color: #4a5568; }

        .forgot-link {
            font-size: 13px;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
            transition: color .2s;
        }
        .forgot-link:hover { color: #1d4ed8; }

        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #f4622a;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .2s, transform .1s;
            margin-bottom: 24px;
        }
        .btn-submit:hover { background: #e0531e; transform: translateY(-1px); }

        /* Register link */
        .register-row {
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }
        .register-row a {
            font-weight: 700;
            color: #2563eb;
            text-decoration: none;
            transition: color .2s;
        }
        .register-row a:hover { color: #1d4ed8; }

        /* ---- FOOTER ---- */
        .footer {
            height: 52px;
            background: #1a2e44;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 48px;
            flex-shrink: 0;
        }
        .footer-copy { font-size: 12px; color: #64748b; }
        .footer-help {
            font-size: 13px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .footer-help a {
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: color .2s;
        }
        .footer-help a:hover { color: #93c5fd; }
        .footer-help a svg { width: 14px; height: 14px; }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 820px) {
            .topbar { padding: 0 24px; }
            .main { padding: 24px; }
            .login-card { flex-direction: column; max-width: 480px; }
            .login-left { flex: 0 0 220px; }
            .login-left-text h2 { font-size: 26px; }
            .login-right { padding: 36px 28px; }
            .footer { padding: 0 24px; }
        }
    </style>
</head>
<body>

    {{-- ==================== TOPBAR ==================== --}}
    <header class="topbar">
        <a href="{{ route('home') }}" class="topbar-brand">
            <div class="topbar-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M12 3s-3 2-3 5 3 5 3 5 3-2 3-5-3-5-3-5z"/>
                </svg>
            </div>
            <div class="topbar-brand-text">
                <span class="topbar-brand-name">Luin</span>
                <span class="topbar-brand-sub">Swimming Lessons</span>
            </div>
        </a>

        <a href="{{ route('home') }}" class="topbar-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali ke beranda
        </a>
    </header>

    {{-- ==================== MAIN ==================== --}}
    <main class="main">
        <div class="login-card">

            {{-- Left panel --}}
            <div class="login-left">
                <div class="login-left-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                        <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    </svg>
                    <span>Klub Renang untuk Semua Level</span>
                </div>
                <div class="login-left-text">
                    <h2>Kembali<br>ke kolam.</h2>
                    <p>Siap lanjut latihan? Masuk untuk melihat jadwal dan mengelola pendaftaran kelas renangmu.</p>
                </div>
            </div>

            {{-- Right panel: form --}}
            <div class="login-right">
                <div class="form-eyebrow">Akun Anggota</div>
                <h1 class="form-title">Masuk ke akun</h1>
                <p class="form-subtitle">Masukkan email dan kata sandi untuk mengakses akunmu.</p>

                <form method="POST" action="#" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="field">
                        <label for="email">Alamat email</label>
                        <div class="input-wrap">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="nama@contoh.com"
                                autocomplete="email"
                                required
                            >
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="pwd-toggle" onclick="togglePassword()" aria-label="Tampilkan kata sandi">
                                <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Remember + Forgot --}}
                    <div class="form-meta">
                        <label class="remember">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        <a href="#" class="forgot-link">Lupa kata sandi?</a>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-submit">
                        Masuk &nbsp;→
                    </button>
                </form>

                <div class="register-row">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            </div>

        </div>
    </main>

    {{-- ==================== FOOTER ==================== --}}
    <footer class="footer">
        <span class="footer-copy">© Luin Swimming Lessons</span>
        <div class="footer-help">
            Butuh bantuan?&nbsp;
            <a href="{{ route('kontak') }}">
                Hubungi kami
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        </div>
    </footer>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                `;
            } else {
                input.type = 'password';
                icon.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        }
    </script>

</body>
</html>
