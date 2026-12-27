<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #dff0f0; color: #1a2e44; }

        /* NAVBAR */
        .navbar { display: flex; align-items: center; justify-content: space-between; padding: 0 60px; height: 68px; background-color: #ffffff; box-shadow: 0 1px 4px rgba(0,0,0,0.07); position: sticky; top: 0; z-index: 100; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .navbar-logo { width: 40px; height: 40px; background-color: #3b82f6; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .navbar-logo svg { width: 24px; height: 24px; }
        .navbar-brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .navbar-brand-text .brand-name { font-size: 17px; font-weight: 700; color: #1a2e44; letter-spacing: 0.01em; }
        .navbar-brand-text .brand-sub { font-size: 9px; font-weight: 600; color: #64748b; letter-spacing: 0.12em; text-transform: uppercase; }
        .navbar-nav { display: flex; align-items: center; gap: 36px; list-style: none; }
        .navbar-nav a { text-decoration: none; font-size: 14px; font-weight: 500; color: #64748b; transition: color 0.2s; }
        .navbar-nav a:hover, .navbar-nav a.active { color: #1a2e44; }
        .navbar-nav a.active { font-weight: 700; }

        /* BUTTONS */
        .btn-primary { background-color: #f4622a; color: #ffffff; border: none; border-radius: 8px; padding: 11px 22px; font-size: 14px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: background-color 0.2s, transform 0.1s; }
        .btn-primary:hover { background-color: #e0531e; transform: translateY(-1px); }
        .btn-primary .arrow { font-size: 16px; }
        .btn-secondary { background: transparent; color: #1a2e44; border: none; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; padding: 11px 4px; transition: color 0.2s; }
        .btn-secondary:hover { color: #2563eb; }

        /* HERO */
        .hero { background-color: #dff0f0; padding: 60px 60px 0 60px; display: flex; align-items: flex-start; gap: 60px; min-height: 500px; overflow: hidden; }
        .hero-content { flex: 1; padding-top: 20px; max-width: 420px; }
        .hero-badge { display: inline-flex; align-items: center; gap: 7px; background-color: #c8e8e8; border-radius: 20px; padding: 5px 14px; margin-bottom: 24px; }
        .hero-badge .badge-icon { width: 16px; height: 16px; color: #2563eb; }
        .hero-badge span { font-size: 11px; font-weight: 700; color: #1a5c8a; letter-spacing: 0.08em; text-transform: uppercase; }
        .hero-title { font-size: 46px; font-weight: 800; line-height: 1.1; color: #1a2e44; margin-bottom: 20px; }
        .hero-title .highlight { color: #2563eb; }
        .hero-description { font-size: 15px; color: #4a6080; line-height: 1.65; margin-bottom: 36px; max-width: 340px; }
        .hero-actions { display: flex; align-items: center; gap: 20px; }

        /* HERO IMAGE */
        .hero-image-wrapper { flex: 1.1; position: relative; display: flex; justify-content: flex-end; align-items: flex-end; }
        .hero-image-placeholder { width: 100%; max-width: 480px; height: 360px; border-radius: 20px 20px 0 0; background: linear-gradient(135deg, #1e6fa8 0%, #0ea5e9 40%, #38bdf8 70%, #7dd3fc 100%); display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; }
        .hero-image-placeholder::before { content: ''; position: absolute; inset: 0; background: url('https://images.unsplash.com/photo-1560090995-01632a28895b?w=800&q=80') center/cover no-repeat; border-radius: inherit; }
        .hero-level-badge { position: absolute; bottom: 24px; left: 24px; background: rgba(255,255,255,0.92); backdrop-filter: blur(6px); border-radius: 50px; padding: 10px 18px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .hero-level-badge .badge-icon { width: 18px; height: 18px; color: #2563eb; }
        .hero-level-badge span { font-size: 13px; font-weight: 600; color: #1a2e44; }

        /* FEATURES BAR */
        .features-bar { background-color: #1a2e44; padding: 28px 60px; display: flex; align-items: center; justify-content: space-between; }
        .feature-item { display: flex; align-items: flex-start; gap: 14px; flex: 1; }
        .feature-item + .feature-item { border-left: 1px solid rgba(255,255,255,0.12); padding-left: 40px; margin-left: 10px; }
        .feature-icon { width: 36px; height: 36px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .feature-icon svg { width: 24px; height: 24px; color: #60a5fa; }
        .feature-text .feature-title { font-size: 14px; font-weight: 700; color: #ffffff; margin-bottom: 3px; }
        .feature-text .feature-desc { font-size: 12px; color: #94a3b8; }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .navbar { padding: 0 24px; }
            .navbar-nav { display: none; }
            .hero { flex-direction: column; padding: 40px 24px 0; gap: 32px; }
            .hero-content { max-width: 100%; }
            .hero-title { font-size: 32px; }
            .hero-image-placeholder { max-width: 100%; border-radius: 20px 20px 0 0; }
            .features-bar { flex-direction: column; padding: 28px 24px; gap: 20px; }
            .feature-item + .feature-item { border-left: none; border-top: 1px solid rgba(255,255,255,0.12); padding-left: 0; padding-top: 20px; margin-left: 0; }
        }
    </style>
</head>
<body>

    {{-- ===================== NAVBAR ===================== --}}
    <nav class="navbar">
        <a href="/" class="navbar-brand">
            <div class="navbar-logo">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1M2 16c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1M12 3c0 0-3 2-3 5s3 5 3 5 3-2 3-5-3-5-3-5z" stroke="white" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="navbar-brand-text">
                <span class="brand-name">Luin</span>
                <span class="brand-sub">Swimming Lessons</span>
            </div>
        </a>

        <ul class="navbar-nav">
            <li><a href="/" class="active">Beranda</a></li>
            <li><a href="{{ route('program') }}">Program</a></li>
            <li><a href="{{ route('harga-kelas') }}">Harga Kelas</a></li>
            <li><a href="{{ route('cara-mulai') }}">Cara mulai</a></li>
            <li><a href="{{ route('faq') }}">FAQ</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>

        <a href="#" class="btn-primary">
            Daftar kelas
            <span class="arrow">→</span>
        </a>
    </nav>

    {{-- ===================== HERO ===================== --}}
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M12 2c0 0-4 2.5-4 6s4 6 4 6 4-2.5 4-6-4-6-4-6z"/>
                </svg>
                <span>Klub Renang untuk Semua Level</span>
            </div>

            <h1 class="hero-title">
                Belajar renang,<br>
                <span class="highlight">makin berani.</span>
            </h1>

            <p class="hero-description">
                Dari pertama kali masuk kolam sampai makin lancar berenang.
                Temukan kelas yang pas untuk anak, remaja, dan dewasa.
            </p>

            <div class="hero-actions">
                <a href="#" class="btn-primary">
                    Daftar kelas
                    <span class="arrow">→</span>
                </a>
                <a href="#" class="btn-secondary">Lihat program</a>
            </div>
        </div>

        <div class="hero-image-wrapper">
            <div class="hero-image-placeholder" aria-label="Perenang di kolam renang">
                {{-- Background image set via CSS --}}
            </div>
            <div class="hero-level-badge">
                <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                </svg>
                <span>Mulai dari levelmu</span>
            </div>
        </div>
    </section>

    {{-- ===================== FEATURES BAR ===================== --}}
    <div class="features-bar">
        <div class="feature-item">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <div class="feature-text">
                <div class="feature-title">Belajar bertahap</div>
                <div class="feature-desc">Dari dasar hingga teknik gaya</div>
            </div>
        </div>

        <div class="feature-item">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <div class="feature-text">
                <div class="feature-title">Didampingi pelatih</div>
                <div class="feature-desc">Arahan selama latihan</div>
            </div>
        </div>

        <div class="feature-item">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
                    <path d="M16 11c2.2 0 4 1.8 4 4v2"/>
                    <path d="M19 7a2 2 0 1 1 0 4"/>
                </svg>
            </div>
            <div class="feature-text">
                <div class="feature-title">Untuk berbagai usia</div>
                <div class="feature-desc">Anak, remaja, dan dewasa</div>
            </div>
        </div>
    </div>

</body>
</html>
