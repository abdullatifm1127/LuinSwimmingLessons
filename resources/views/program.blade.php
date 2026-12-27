<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program - Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #ffffff; color: #1a2e44; }

        /* ---- NAVBAR ---- */
        .navbar { display: flex; align-items: center; justify-content: space-between; padding: 0 60px; height: 68px; background-color: #ffffff; box-shadow: 0 1px 4px rgba(0,0,0,0.07); position: sticky; top: 0; z-index: 100; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .navbar-logo { width: 40px; height: 40px; background-color: #3b82f6; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .navbar-logo svg { width: 24px; height: 24px; }
        .navbar-brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .navbar-brand-text .brand-name { font-size: 17px; font-weight: 700; color: #1a2e44; letter-spacing: 0.01em; }
        .navbar-brand-text .brand-sub { font-size: 9px; font-weight: 600; color: #64748b; letter-spacing: 0.12em; text-transform: uppercase; }
        .navbar-nav { display: flex; align-items: center; gap: 36px; list-style: none; }
        .navbar-nav a { text-decoration: none; font-size: 14px; font-weight: 500; color: #64748b; transition: color 0.2s; }
        .navbar-nav a:hover { color: #1a2e44; }
        .navbar-nav a.active { font-weight: 700; color: #1a2e44; }
        .btn-primary { background-color: #f4622a; color: #ffffff; border: none; border-radius: 8px; padding: 11px 22px; font-size: 14px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: background-color 0.2s, transform 0.1s; }
        .btn-primary:hover { background-color: #e0531e; transform: translateY(-1px); }
        .btn-primary .arrow { font-size: 16px; }

        /* ---- PROGRAM SECTION ---- */
        .program-section { padding: 64px 60px 72px; background-color: #ffffff; }

        .program-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 40px; gap: 40px; }
        .program-header-left { flex: 1; }
        .section-label { font-size: 11px; font-weight: 700; color: #2563eb; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 12px; display: block; }
        .section-title { font-size: 38px; font-weight: 800; color: #1a2e44; line-height: 1.1; }
        .program-header-right { flex: 0 0 320px; padding-top: 48px; }
        .program-header-right p { font-size: 14px; color: #64748b; line-height: 1.65; }

        /* ---- CARDS ---- */
        .program-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }

        .program-card { background: #ffffff; border: 1px solid #e8edf2; border-radius: 16px; overflow: hidden; transition: box-shadow 0.2s, transform 0.2s; }
        .program-card:hover { box-shadow: 0 8px 32px rgba(26,46,68,0.12); transform: translateY(-3px); }

        .program-card-img { width: 100%; height: 220px; display: block; background-size: cover; background-position: center; background-repeat: no-repeat; }
        .program-card-img.anak   { background-image: url('https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?w=600&q=80'); }
        .program-card-img.remaja { background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?w=600&q=80'); }
        .program-card-img.dewasa { background-image: url('https://images.unsplash.com/photo-1530549387789-4c1017266635?w=600&q=80'); }

        .program-card-body { padding: 24px 24px 28px; }

        .program-card-tag { display: inline-block; font-size: 10px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; border-radius: 20px; padding: 4px 12px; margin-bottom: 14px; }
        .program-card-tag.anak   { background-color: #e0f2fe; color: #0369a1; }
        .program-card-tag.remaja { background-color: #ede9fe; color: #6d28d9; }
        .program-card-tag.dewasa { background-color: #fff3e0; color: #c2410c; }

        .program-card-title { font-size: 22px; font-weight: 800; color: #1a2e44; margin-bottom: 10px; line-height: 1.2; }
        .program-card-desc  { font-size: 14px; color: #64748b; line-height: 1.65; margin-bottom: 24px; }

        .program-card-link { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 600; color: #2563eb; text-decoration: none; transition: gap 0.2s; }
        .program-card-link:hover { gap: 10px; }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 1024px) {
            .program-grid { grid-template-columns: repeat(2, 1fr); }
            .program-header { flex-direction: column; gap: 12px; }
            .program-header-right { flex: 1; padding-top: 0; }
        }
        @media (max-width: 700px) {
            .navbar { padding: 0 24px; }
            .navbar-nav { display: none; }
            .program-section { padding: 40px 24px 56px; }
            .section-title { font-size: 28px; }
            .program-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    {{-- ===================== NAVBAR ===================== --}}
    <nav class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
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
            <li><a href="{{ route('home') }}">Beranda</a></li>
            <li><a href="{{ route('program') }}" class="active">Program</a></li>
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

    {{-- ===================== PROGRAM SECTION ===================== --}}
    <section class="program-section">

        {{-- Header --}}
        <div class="program-header">
            <div class="program-header-left">
                <span class="section-label">01 / Program Renang</span>
                <h1 class="section-title">Kelas yang pas untukmu</h1>
            </div>
            <div class="program-header-right">
                <p>Pilih program sesuai usia dan kemampuan, baik untuk belajar dari nol maupun memperbaiki teknik.</p>
            </div>
        </div>

        {{-- Cards --}}
        <div class="program-grid">

            {{-- Card: Anak --}}
            <div class="program-card">
                <div class="program-card-img anak" role="img" aria-label="Anak-anak belajar renang dengan pelatih"></div>
                <div class="program-card-body">
                    <span class="program-card-tag anak">Anak</span>
                    <h2 class="program-card-title">Renang Anak</h2>
                    <p class="program-card-desc">Kenali air lewat latihan yang menyenangkan sambil belajar mengapung, bernapas, dan meluncur.</p>
                    <a href="#" class="program-card-link">Lihat kelas &nbsp;→</a>
                </div>
            </div>

            {{-- Card: Remaja --}}
            <div class="program-card">
                <div class="program-card-img remaja" role="img" aria-label="Remaja berlatih gaya renang di kolam"></div>
                <div class="program-card-body">
                    <span class="program-card-tag remaja">Remaja</span>
                    <h2 class="program-card-title">Renang Remaja</h2>
                    <p class="program-card-desc">Latih teknik gaya renang, koordinasi gerak, dan daya tahan dengan latihan bertahap.</p>
                    <a href="#" class="program-card-link">Lihat kelas &nbsp;→</a>
                </div>
            </div>

            {{-- Card: Dewasa --}}
            <div class="program-card">
                <div class="program-card-img dewasa" role="img" aria-label="Dewasa berlatih renang dengan pelatih"></div>
                <div class="program-card-body">
                    <span class="program-card-tag dewasa">Dewasa</span>
                    <h2 class="program-card-title">Renang Dewasa</h2>
                    <p class="program-card-desc">Mulai dari dasar atau perbaiki teknik agar lebih nyaman dan efisien saat berenang.</p>
                    <a href="#" class="program-card-link">Lihat kelas &nbsp;→</a>
                </div>
            </div>

        </div>
    </section>

</body>
</html>
