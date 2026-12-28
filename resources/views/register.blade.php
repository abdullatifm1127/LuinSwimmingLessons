<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #dff0f0; color: #1a2e44; min-height: 100vh; display: flex; flex-direction: column; }

        /* ---- TOPBAR ---- */
        .topbar { height: 60px; background: #ffffff; display: flex; align-items: center; justify-content: space-between; padding: 0 48px; flex-shrink: 0; }
        .topbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .topbar-logo { width: 38px; height: 38px; background: #3b82f6; border-radius: 9px; display: flex; align-items: center; justify-content: center; }
        .topbar-logo svg { width: 22px; height: 22px; }
        .topbar-brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .topbar-brand-name { font-size: 16px; font-weight: 700; color: #1a2e44; }
        .topbar-brand-sub  { font-size: 8px; font-weight: 600; color: #64748b; letter-spacing: 0.12em; text-transform: uppercase; }
        .topbar-back { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 600; color: #2563eb; text-decoration: none; transition: gap 0.15s; }
        .topbar-back:hover { gap: 10px; }
        .topbar-back svg { width: 16px; height: 16px; }

        /* ---- MAIN ---- */
        .main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 48px; }

        .register-card { display: flex; width: 100%; max-width: 900px; min-height: 500px; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 48px rgba(26,46,68,0.13); }

        /* Left panel */
        .reg-left { flex: 0 0 420px; position: relative; background: linear-gradient(135deg, #1e6fa8, #0ea5e9); overflow: hidden; }
        .reg-left::before { content: ''; position: absolute; inset: 0; background: url('https://images.unsplash.com/photo-1560090995-01632a28895b?w=800&q=80') center/cover no-repeat; }
        .reg-left::after  { content: ''; position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.05) 0%, rgba(10,30,60,0.72) 100%); }

        .reg-left-badge { position: absolute; top: 20px; left: 20px; z-index: 2; display: inline-flex; align-items: center; gap: 7px; background: rgba(255,255,255,0.18); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.3); border-radius: 20px; padding: 5px 14px; }
        .reg-left-badge svg { width: 14px; height: 14px; color: #fff; }
        .reg-left-badge span { font-size: 10px; font-weight: 700; color: #fff; letter-spacing: 0.1em; text-transform: uppercase; }

        .reg-left-text { position: absolute; bottom: 32px; left: 28px; right: 28px; z-index: 2; }
        .reg-left-text h2 { font-size: 36px; font-weight: 800; color: #fff; line-height: 1.1; margin-bottom: 12px; }
        .reg-left-text p  { font-size: 14px; color: rgba(255,255,255,0.80); line-height: 1.6; }

        /* Right panel */
        .reg-right { flex: 1; background: #ffffff; padding: 48px 52px; display: flex; flex-direction: column; justify-content: center; }

        .form-eyebrow  { font-size: 11px; font-weight: 700; color: #2563eb; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 10px; }
        .form-title    { font-size: 30px; font-weight: 800; color: #1a2e44; margin-bottom: 8px; line-height: 1.15; }
        .form-subtitle { font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 32px; }

        .field { margin-bottom: 20px; }
        .field label { display: block; font-size: 13px; font-weight: 600; color: #1a2e44; margin-bottom: 7px; }

        .input-wrap { position: relative; }
        .input-wrap input { width: 100%; padding: 13px 16px; border: 1.5px solid #d1d9e0; border-radius: 10px; font-size: 14px; font-family: inherit; color: #1a2e44; background: #fff; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
        .input-wrap input::placeholder { color: #94a3b8; }
        .input-wrap input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .input-wrap input[type="password"] { padding-right: 44px; }

        .pwd-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 2px; color: #94a3b8; display: flex; align-items: center; transition: color 0.2s; }
        .pwd-toggle:hover { color: #2563eb; }
        .pwd-toggle svg { width: 18px; height: 18px; }

        .field-hint { font-size: 12px; color: #94a3b8; margin-top: 6px; }

        .btn-submit { width: 100%; padding: 14px; background: #f4622a; color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; font-family: inherit; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.2s, transform 0.1s; margin-top: 8px; margin-bottom: 24px; }
        .btn-submit:hover { background: #e0531e; transform: translateY(-1px); }

        .login-row { text-align: center; font-size: 14px; color: #64748b; }
        .login-row a { font-weight: 700; color: #2563eb; text-decoration: none; transition: color 0.2s; }
        .login-row a:hover { color: #1d4ed8; }

        /* ---- FOOTER ---- */
        .footer { height: 52px; background: #1a2e44; display: flex; align-items: center; justify-content: space-between; padding: 0 48px; flex-shrink: 0; }
        .footer-copy { font-size: 12px; color: #64748b; }
        .footer-help { font-size: 13px; color: #94a3b8; display: flex; align-items: center; gap: 4px; }
        .footer-help a { font-weight: 700; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: color 0.2s; }
        .footer-help a:hover { color: #93c5fd; }
        .footer-help a svg { width: 14px; height: 14px; }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 820px) {
            .topbar { padding: 0 24px; }
            .main { padding: 24px; }
            .register-card { flex-direction: column; max-width: 480px; }
            .reg-left { flex: 0 0 220px; }
            .reg-left-text h2 { font-size: 26px; }
            .reg-right { padding: 36px 28px; }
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
        <div class="register-card">

            {{-- Left panel --}}
            <div class="reg-left">
                <div class="reg-left-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                        <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    </svg>
                    <span>Klub Renang untuk Semua Level</span>
                </div>
                <div class="reg-left-text">
                    <h2>Mulai dari<br>levelmu.</h2>
                    <p>Dari pertama kali masuk kolam sampai makin lancar berenang. Temukan kelas yang pas untukmu.</p>
                </div>
            </div>

            {{-- Right panel: form --}}
            <div class="reg-right">
                <div class="form-eyebrow">Akun Anggota</div>
                <h1 class="form-title">Buat akun</h1>
                <p class="form-subtitle">Buat akun untuk mendaftar kelas renang dan melihat jadwal latihanmu.</p>

                <form method="POST" action="#" novalidate>
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div class="field">
                        <label for="name">Nama lengkap</label>
                        <div class="input-wrap">
                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                required
                            >
                        </div>
                    </div>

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
                                placeholder="Buat kata sandi"
                                autocomplete="new-password"
                                required
                                minlength="8"
                            >
                            <button type="button" class="pwd-toggle" onclick="togglePassword()" aria-label="Tampilkan kata sandi">
                                <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <p class="field-hint">Gunakan minimal 8 karakter.</p>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-submit">
                        Buat akun &nbsp;→
                    </button>
                </form>

                <div class="login-row">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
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
