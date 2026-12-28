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

/* ==============================================
   RESET & BASE
=============================================== */
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
    font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    color: #1a2e44;
    overflow-x: hidden;
}

/* ==============================================
   NAVBAR
=============================================== */
.navbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    height: 68px;
    background: #fff;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 60px;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    flex-shrink: 0;
}
.navbar-logo {
    width: 40px; height: 40px;
    background: #3b82f6;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
}
.navbar-logo svg { width: 24px; height: 24px; display: block; }
.brand-name { display: block; font-size: 17px; font-weight: 700; color: #1a2e44; }
.brand-sub  { display: block; font-size: 9px;  font-weight: 600; color: #64748b; letter-spacing: 0.12em; text-transform: uppercase; }

.navbar-nav {
    display: flex;
    align-items: center;
    gap: 36px;
    list-style: none;
}
.navbar-nav a {
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    color: #64748b;
    padding-bottom: 3px;
    border-bottom: 2px solid transparent;
    transition: color .2s, border-color .2s;
}
.navbar-nav a:hover { color: #1a2e44; }
.navbar-nav a.active { font-weight: 700; color: #1a2e44; border-bottom-color: #1a2e44; }

.btn-cta {
    background: #f4622a;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 11px 22px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    white-space: nowrap;
    flex-shrink: 0;
    transition: background .2s, transform .1s;
}
.btn-cta:hover { background: #e0531e; transform: translateY(-1px); }

/* ==============================================
   SHARED SECTION HELPERS
=============================================== */
section { scroll-margin-top: 68px; }

.section-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: #2563eb;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 10px;
}
.section-title {
    font-size: 38px;
    font-weight: 800;
    color: #1a2e44;
    line-height: 1.1;
}

/* ==============================================
   1. HERO
=============================================== */
#beranda {
    background: #dff0f0;
    padding-top: 68px; /* offset for fixed navbar */
}

.hero-inner {
    display: flex;
    align-items: flex-start;
    gap: 60px;
    padding: 60px 60px 0;
    min-height: 480px;
}

.hero-content {
    flex: 1;
    padding-top: 20px;
    max-width: 420px;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #c8e8e8;
    border-radius: 20px;
    padding: 5px 14px;
    margin-bottom: 24px;
}
.hero-badge svg { width: 16px; height: 16px; color: #2563eb; flex-shrink: 0; }
.hero-badge span {
    font-size: 11px;
    font-weight: 700;
    color: #1a5c8a;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.hero-title {
    font-size: 46px;
    font-weight: 800;
    line-height: 1.1;
    color: #1a2e44;
    margin-bottom: 20px;
}
.hero-title .highlight { color: #2563eb; }

.hero-desc {
    font-size: 15px;
    color: #4a6080;
    line-height: 1.65;
    margin-bottom: 36px;
    max-width: 340px;
}

.hero-actions { display: flex; align-items: center; gap: 20px; }

.btn-outline {
    background: transparent;
    border: none;
    font-size: 14px;
    font-weight: 600;
    color: #1a2e44;
    cursor: pointer;
    text-decoration: none;
    padding: 11px 4px;
    transition: color .2s;
}
.btn-outline:hover { color: #2563eb; }

/* Hero image column */
.hero-img-col {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    position: relative;
    min-height: 380px;
}

.hero-img-box {
    width: 100%;
    max-width: 480px;
    height: 380px;
    border-radius: 20px 20px 0 0;
    overflow: hidden;
    position: relative;
    background: linear-gradient(135deg, #1e6fa8, #38bdf8);
}
.hero-img-box::after {
    content: '';
    position: absolute;
    inset: 0;
    background: url('https://images.unsplash.com/photo-1560090995-01632a28895b?w=800&q=80') center/cover no-repeat;
}

.hero-level-pill {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(255,255,255,0.93);
    backdrop-filter: blur(6px);
    border-radius: 50px;
    padding: 10px 18px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    z-index: 2;
}
.hero-level-pill svg { width: 18px; height: 18px; color: #2563eb; flex-shrink: 0; }
.hero-level-pill span { font-size: 13px; font-weight: 600; color: #1a2e44; }

/* Features bar */
.features-bar {
    background: #1a2e44;
    padding: 28px 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0;
}
.feat-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    flex: 1;
}
.feat-item + .feat-item {
    border-left: 1px solid rgba(255,255,255,0.12);
    padding-left: 40px;
    margin-left: 10px;
}
.feat-icon { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.feat-icon svg { width: 24px; height: 24px; color: #60a5fa; }
.feat-title { font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 3px; }
.feat-desc  { font-size: 12px; color: #94a3b8; }

/* ==============================================
   2. PROGRAM
=============================================== */
#program {
    padding: 80px 60px 72px;
    background: #fff;
}

.sec-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 40px;
    margin-bottom: 40px;
}
.sec-header-left { flex: 1; }
.sec-header-right { flex: 0 0 320px; padding-top: 50px; }
.sec-header-right p { font-size: 14px; color: #64748b; line-height: 1.65; }

.prog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.prog-card {
    background: #fff;
    border: 1px solid #e8edf2;
    border-radius: 16px;
    overflow: hidden;
    transition: box-shadow .2s, transform .2s;
}
.prog-card:hover { box-shadow: 0 8px 32px rgba(26,46,68,.12); transform: translateY(-3px); }

.prog-img {
    width: 100%; height: 220px;
    display: block;
    background-size: cover;
    background-position: center;
}
.prog-img.anak   { background-image: url('https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?w=600&q=80'); }
.prog-img.remaja { background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?w=600&q=80'); }
.prog-img.dewasa { background-image: url('https://images.unsplash.com/photo-1530549387789-4c1017266635?w=600&q=80'); }

.prog-body { padding: 24px 24px 28px; }
.prog-tag {
    display: inline-block;
    font-size: 10px; font-weight: 700;
    letter-spacing: 0.1em; text-transform: uppercase;
    border-radius: 20px; padding: 4px 12px; margin-bottom: 14px;
}
.prog-tag.anak   { background: #e0f2fe; color: #0369a1; }
.prog-tag.remaja { background: #ede9fe; color: #6d28d9; }
.prog-tag.dewasa { background: #fff3e0; color: #c2410c; }

.prog-title { font-size: 22px; font-weight: 800; color: #1a2e44; margin-bottom: 10px; }
.prog-desc  { font-size: 14px; color: #64748b; line-height: 1.65; margin-bottom: 24px; }
.prog-link  { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 600; color: #2563eb; text-decoration: none; transition: gap .2s; }
.prog-link:hover { gap: 10px; }

/* ==============================================
   3. HARGA KELAS
=============================================== */
#harga-kelas {
    padding: 80px 60px 72px;
    background: #eef4fb;
}

.harga-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 40px;
    margin-bottom: 40px;
}
.harga-header-right { flex: 0 0 260px; text-align: right; }
.harga-tarif-label {
    display: block;
    font-size: 11px; font-weight: 700;
    color: #2563eb; letter-spacing: 0.1em; text-transform: uppercase;
    margin-bottom: 4px;
}
.harga-header-right p { font-size: 13px; color: #64748b; }

.harga-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.harga-card {
    background: #fff;
    border: 1px solid #dde6f0;
    border-radius: 16px;
    padding: 28px 28px 32px;
    display: flex;
    flex-direction: column;
    transition: box-shadow .2s, transform .2s;
}
.harga-card:hover { box-shadow: 0 8px 32px rgba(26,46,68,.10); transform: translateY(-3px); }

.harga-card-name { font-size: 17px; font-weight: 700; color: #1a2e44; margin-bottom: 16px; }
.harga-price-row { display: flex; align-items: baseline; gap: 6px; margin-bottom: 20px; }
.harga-price { font-size: 32px; font-weight: 800; color: #1d4ed8; line-height: 1; }
.harga-per   { font-size: 13px; font-weight: 500; color: #64748b; }

.harga-feats { list-style: none; display: flex; flex-direction: column; gap: 8px; margin-bottom: 28px; }
.harga-feats li { display: flex; align-items: flex-start; gap: 8px; font-size: 14px; color: #374151; line-height: 1.5; }
.harga-feats li svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px; color: #2563eb; }

.harga-divider { border: none; border-top: 1px solid #e8edf2; margin-bottom: 24px; }
.harga-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 12px 18px;
    background: #fff;
    border: 1.5px solid #d1d9e0;
    border-radius: 10px;
    font-size: 14px; font-weight: 600;
    color: #1a2e44;
    cursor: pointer;
    text-decoration: none;
    transition: border-color .2s, background .2s, color .2s;
    margin-top: auto;
}
.harga-btn:hover { border-color: #2563eb; background: #f0f6ff; color: #2563eb; }

/* ==============================================
   4. CARA MULAI
=============================================== */
#cara-mulai {
    padding: 80px 60px 72px;
    background: #e4f4f4;
}

.cara-title { margin-bottom: 40px; }

.steps-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.step-card {
    background: #fff;
    border: 1px solid #d6eaea;
    border-radius: 16px;
    padding: 28px 28px 36px;
    transition: box-shadow .2s, transform .2s;
}
.step-card:hover { box-shadow: 0 8px 32px rgba(26,46,68,.09); transform: translateY(-3px); }

.step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px; height: 36px;
    background: #dbeafe;
    border-radius: 10px;
    font-size: 12px; font-weight: 700;
    color: #1d4ed8;
    margin-bottom: 20px;
}
.step-title { font-size: 20px; font-weight: 700; color: #1a2e44; margin-bottom: 12px; }
.step-desc  { font-size: 14px; color: #64748b; line-height: 1.65; }

/* ==============================================
   5. FAQ
=============================================== */
#faq {
    padding: 80px 60px 72px;
    background: #fff;
    display: flex;
    gap: 80px;
    align-items: flex-start;
}

.faq-left { flex: 0 0 260px; }
.faq-sub { font-size: 14px; color: #64748b; line-height: 1.6; margin-top: 12px; }
.faq-right { flex: 1; }

.faq-item { border-top: 1px solid #e2e8f0; }
.faq-item:last-child { border-bottom: 1px solid #e2e8f0; }

.faq-btn {
    width: 100%;
    background: none;
    border: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 0;
    cursor: pointer;
    text-align: left;
}
.faq-btn span { font-size: 15px; font-weight: 600; color: #1a2e44; line-height: 1.4; }

.faq-icon {
    flex-shrink: 0;
    width: 22px; height: 22px;
    border-radius: 50%;
    border: 1.5px solid #2563eb;
    display: flex; align-items: center; justify-content: center;
    color: #2563eb;
    font-size: 18px; font-weight: 300; line-height: 1;
    transition: background .2s, color .2s;
}
.faq-item.open .faq-icon { background: #2563eb; color: #fff; }

.faq-answer {
    display: none;
    padding: 0 0 20px;
    font-size: 14px;
    color: #4a5568;
    line-height: 1.7;
    max-width: 680px;
}
.faq-item.open .faq-answer { display: block; }

/* CTA banner */
.cta-wrap { padding: 0 60px 72px; background: #fff; }
.cta-banner {
    background: #1d4ed8;
    border-radius: 20px;
    padding: 48px 56px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
}
.cta-eyebrow { display: block; font-size: 10px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: #93c5fd; margin-bottom: 10px; }
.cta-title   { font-size: 34px; font-weight: 800; color: #fff; line-height: 1.1; margin-bottom: 10px; }
.cta-desc    { font-size: 14px; color: #bfdbfe; line-height: 1.6; }
.cta-btn {
    background: #f4622a; color: #fff; border: none; border-radius: 10px;
    padding: 14px 28px; font-size: 15px; font-weight: 700; cursor: pointer;
    display: inline-flex; align-items: center; gap: 10px;
    text-decoration: none; white-space: nowrap; flex-shrink: 0;
    transition: background .2s, transform .1s;
}
.cta-btn:hover { background: #e0531e; transform: translateY(-1px); }

/* ==============================================
   6. KONTAK
=============================================== */
#kontak {
    padding: 80px 60px 72px;
    background: #e4f4f4;
    display: flex;
    gap: 72px;
    align-items: flex-start;
}

.kontak-left { flex: 0 0 220px; }
.kontak-icon-box {
    width: 44px; height: 44px;
    background: #cce8e8;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 20px;
}
.kontak-icon-box svg { width: 22px; height: 22px; color: #1d4ed8; }
.kontak-sub { font-size: 13px; color: #64748b; line-height: 1.65; margin-top: 12px; }

.kontak-right { flex: 1; }

.k-tabs { display: flex; border-bottom: 1px solid #d1dde8; margin-bottom: 24px; }
.k-tab {
    font-size: 13px; font-weight: 600; color: #94a3b8;
    padding: 0 0 10px; margin-right: 24px;
    cursor: pointer; border: none; background: none;
    border-bottom: 2px solid transparent;
    transition: color .2s, border-color .2s;
}
.k-tab.active { color: #1a2e44; border-bottom-color: #1a2e44; }

.contact-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}
.contact-card {
    background: #fff;
    border: 1px solid #dde6f0;
    border-radius: 14px;
    padding: 20px 22px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    text-decoration: none;
    transition: box-shadow .2s, transform .2s;
}
.contact-card:hover { box-shadow: 0 6px 24px rgba(26,46,68,.10); transform: translateY(-2px); }

.c-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: #e0f2fe;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.c-icon svg { width: 20px; height: 20px; color: #0369a1; }
.c-icon.ig  { background: #fce7f3; }
.c-icon.ig svg { color: #9d174d; }

.c-label { font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 4px; }
.c-value { font-size: 14px; font-weight: 600; color: #1a2e44; }

/* ==============================================
   FOOTER
=============================================== */
.footer {
    background: #1a2e44;
    padding: 22px 60px;
}
.footer p { font-size: 12px; color: #64748b; }

/* ==============================================
   RESPONSIVE
=============================================== */
@media (max-width: 1024px) {
    .prog-grid, .harga-grid, .steps-grid { grid-template-columns: repeat(2, 1fr); }
    .sec-header, .harga-header { flex-direction: column; gap: 12px; }
    .sec-header-right, .harga-header-right { flex: 1; padding-top: 0; text-align: left; }
}

@media (max-width: 768px) {
    .navbar { padding: 0 24px; }
    .navbar-nav { display: none; }

    .hero-inner { flex-direction: column; padding: 40px 24px 0; gap: 32px; min-height: auto; }
    .hero-content { max-width: 100%; padding-top: 0; }
    .hero-title { font-size: 32px; }
    .hero-img-col { min-height: 260px; }
    .hero-img-box { max-width: 100%; height: 260px; }

    .features-bar { flex-direction: column; padding: 28px 24px; gap: 20px; }
    .feat-item + .feat-item { border-left: none; border-top: 1px solid rgba(255,255,255,.12); padding-left: 0; padding-top: 20px; margin-left: 0; }

    #program, #harga-kelas, #cara-mulai { padding: 60px 24px 56px; }
    .prog-grid, .harga-grid, .steps-grid { grid-template-columns: 1fr; }

    #faq { flex-direction: column; gap: 36px; padding: 60px 24px 56px; }
    .faq-left { flex: 1; }

    .cta-wrap { padding: 0 24px 56px; }
    .cta-banner { flex-direction: column; align-items: flex-start; padding: 36px 28px; }
    .cta-title { font-size: 26px; }

    #kontak { flex-direction: column; gap: 36px; padding: 60px 24px 56px; }
    .kontak-left { flex: 1; }
    .contact-grid { grid-template-columns: 1fr; }

    .footer { padding: 20px 24px; }
}

    </style>
</head>
<body>

<!-- ==================== NAVBAR ==================== -->
<nav class="navbar">
    <a href="#beranda" class="navbar-brand">
        <div class="navbar-logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                <path d="M12 3s-3 2-3 5 3 5 3 5 3-2 3-5-3-5-3-5z"/>
            </svg>
        </div>
        <div>
            <span class="brand-name">Luin</span>
            <span class="brand-sub">Swimming Lessons</span>
        </div>
    </a>

    <ul class="navbar-nav" id="mainNav">
        <li><a href="#beranda"     data-section="beranda">Beranda</a></li>
        <li><a href="#program"     data-section="program">Program</a></li>
        <li><a href="#harga-kelas" data-section="harga-kelas">Harga Kelas</a></li>
        <li><a href="#cara-mulai"  data-section="cara-mulai">Cara mulai</a></li>
        <li><a href="#faq"         data-section="faq">FAQ</a></li>
        <li><a href="#kontak"      data-section="kontak">Kontak</a></li>
    </ul>

    <a href="{{ route('login') }}" class="btn-cta">Daftar kelas &nbsp;→</a>
</nav>

<!-- ==================== 1. HERO ==================== -->
<section id="beranda">
    <div class="hero-inner">
        <!-- Left: text -->
        <div class="hero-content">
            <div class="hero-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                </svg>
                <span>Klub Renang untuk Semua Level</span>
            </div>

            <h1 class="hero-title">
                Belajar renang,<br>
                <span class="highlight">makin berani.</span>
            </h1>

            <p class="hero-desc">
                Dari pertama kali masuk kolam sampai makin lancar berenang.
                Temukan kelas yang pas untuk anak, remaja, dan dewasa.
            </p>

            <div class="hero-actions">
                <a href="#kontak" class="btn-cta">Daftar kelas &nbsp;→</a>
                <a href="#program" class="btn-outline">Lihat program</a>
            </div>
        </div>

        <!-- Right: image -->
        <div class="hero-img-col">
            <div class="hero-img-box"></div>
            <div class="hero-level-pill">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                </svg>
                <span>Mulai dari levelmu</span>
            </div>
        </div>
    </div>

    <!-- Features bar -->
    <div class="features-bar">
        <div class="feat-item">
            <div class="feat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <div>
                <div class="feat-title">Belajar bertahap</div>
                <div class="feat-desc">Dari dasar hingga teknik gaya</div>
            </div>
        </div>
        <div class="feat-item">
            <div class="feat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <div>
                <div class="feat-title">Didampingi pelatih</div>
                <div class="feat-desc">Arahan selama latihan</div>
            </div>
        </div>
        <div class="feat-item">
            <div class="feat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
                    <path d="M16 11c2.2 0 4 1.8 4 4v2"/><path d="M19 7a2 2 0 1 1 0 4"/>
                </svg>
            </div>
            <div>
                <div class="feat-title">Untuk berbagai usia</div>
                <div class="feat-desc">Anak, remaja, dan dewasa</div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== 2. PROGRAM ==================== -->
<section id="program">
    <div class="sec-header">
        <div class="sec-header-left">
            <span class="section-label">01 / Program Renang</span>
            <h2 class="section-title">Kelas yang pas untukmu</h2>
        </div>
        <div class="sec-header-right">
            <p>Pilih program sesuai usia dan kemampuan, baik untuk belajar dari nol maupun memperbaiki teknik.</p>
        </div>
    </div>

    <div class="prog-grid">
        <div class="prog-card">
            <div class="prog-img anak"></div>
            <div class="prog-body">
                <span class="prog-tag anak">Anak</span>
                <h3 class="prog-title">Renang Anak</h3>
                <p class="prog-desc">Kenali air lewat latihan yang menyenangkan sambil belajar mengapung, bernapas, dan meluncur.</p>
                <a href="#harga-kelas" class="prog-link">Lihat kelas &nbsp;→</a>
            </div>
        </div>
        <div class="prog-card">
            <div class="prog-img remaja"></div>
            <div class="prog-body">
                <span class="prog-tag remaja">Remaja</span>
                <h3 class="prog-title">Renang Remaja</h3>
                <p class="prog-desc">Latih teknik gaya renang, koordinasi gerak, dan daya tahan dengan latihan bertahap.</p>
                <a href="#harga-kelas" class="prog-link">Lihat kelas &nbsp;→</a>
            </div>
        </div>
        <div class="prog-card">
            <div class="prog-img dewasa"></div>
            <div class="prog-body">
                <span class="prog-tag dewasa">Dewasa</span>
                <h3 class="prog-title">Renang Dewasa</h3>
                <p class="prog-desc">Mulai dari dasar atau perbaiki teknik agar lebih nyaman dan efisien saat berenang.</p>
                <a href="#harga-kelas" class="prog-link">Lihat kelas &nbsp;→</a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== 3. HARGA KELAS ==================== -->
<section id="harga-kelas">
    <div class="harga-header">
        <div class="sec-header-left">
            <span class="section-label">02 / Harga Kelas</span>
            <h2 class="section-title">Daftar harga kelas</h2>
        </div>
        <div class="harga-header-right">
            <span class="harga-tarif-label">Contoh Tarif</span>
            <p>Harga di bawah ini belum resmi.</p>
        </div>
    </div>

    <div class="harga-grid">
        <!-- Anak -->
        <div class="harga-card">
            <div class="harga-card-name">Renang Anak</div>
            <div class="harga-price-row">
                <span class="harga-price">Rp350.000</span>
                <span class="harga-per">/ 4 sesi</span>
            </div>
            <ul class="harga-feats">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Adaptasi dan percaya diri di air</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Dasar mengapung dan meluncur</li>
            </ul>
            <hr class="harga-divider">
            <a href="#kontak" class="harga-btn">Tanya kelas <span>→</span></a>
        </div>
        <!-- Remaja -->
        <div class="harga-card">
            <div class="harga-card-name">Renang Remaja</div>
            <div class="harga-price-row">
                <span class="harga-price">Rp400.000</span>
                <span class="harga-per">/ 4 sesi</span>
            </div>
            <ul class="harga-feats">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Koordinasi napas dan gerak</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Latihan teknik gaya renang</li>
            </ul>
            <hr class="harga-divider">
            <a href="#kontak" class="harga-btn">Tanya kelas <span>→</span></a>
        </div>
        <!-- Dewasa -->
        <div class="harga-card">
            <div class="harga-card-name">Renang Dewasa</div>
            <div class="harga-price-row">
                <span class="harga-price">Rp450.000</span>
                <span class="harga-per">/ 4 sesi</span>
            </div>
            <ul class="harga-feats">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Dasar renang untuk pemula</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Latihan teknik sesuai level</li>
            </ul>
            <hr class="harga-divider">
            <a href="#kontak" class="harga-btn">Tanya kelas <span>→</span></a>
        </div>
    </div>
</section>

<!-- ==================== 4. CARA MULAI ==================== -->
<section id="cara-mulai">
    <span class="section-label">03 / Cara Mulai</span>
    <h2 class="section-title cara-title">Tiga langkah menuju kolam</h2>

    <div class="steps-grid">
        <div class="step-card">
            <div class="step-num">01</div>
            <h3 class="step-title">Pilih program</h3>
            <p class="step-desc">Cari kelas yang sesuai dengan usia dan pengalaman berenangmu.</p>
        </div>
        <div class="step-card">
            <div class="step-num">02</div>
            <h3 class="step-title">Tanyakan jadwal</h3>
            <p class="step-desc">Hubungi klub untuk menanyakan jadwal dan ketersediaan kelas.</p>
        </div>
        <div class="step-card">
            <div class="step-num">03</div>
            <h3 class="step-title">Siap latihan</h3>
            <p class="step-desc">Siapkan baju renang, kacamata, dan handuk untuk sesi pertamamu.</p>
        </div>
    </div>
</section>

<!-- ==================== 5. FAQ ==================== -->
<section id="faq">
    <div class="faq-left">
        <span class="section-label">04 / FAQ</span>
        <h2 class="section-title">Pertanyaan umum</h2>
        <p class="faq-sub">Yang perlu kamu tahu sebelum sesi pertama.</p>
    </div>

    <div class="faq-right">
        <div class="faq-item open">
            <button class="faq-btn" onclick="toggleFaq(this)">
                <span>Apakah saya bisa ikut kalau belum bisa berenang?</span>
                <div class="faq-icon">−</div>
            </button>
            <div class="faq-answer">Bisa. Di kelas pemula, kamu akan belajar membiasakan diri di air, mengatur napas, dan mengapung dengan arahan pelatih.</div>
        </div>
        <div class="faq-item">
            <button class="faq-btn" onclick="toggleFaq(this)">
                <span>Apa yang perlu dibawa saat latihan?</span>
                <div class="faq-icon">+</div>
            </button>
            <div class="faq-answer">Siapkan baju renang, kacamata renang, handuk, dan sandal kolam. Tutup kepala (swim cap) bersifat opsional tapi disarankan.</div>
        </div>
        <div class="faq-item">
            <button class="faq-btn" onclick="toggleFaq(this)">
                <span>Bagaimana cara mengetahui jadwal dan biaya kelas?</span>
                <div class="faq-icon">+</div>
            </button>
            <div class="faq-answer">Hubungi kami lewat bagian Kontak di bawah. Tim kami akan membalas dalam 1×24 jam.</div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<div class="cta-wrap">
    <div class="cta-banner">
        <div>
            <span class="cta-eyebrow">Sampai jumpa di kolam</span>
            <h2 class="cta-title">Siap mulai berenang?</h2>
            <p class="cta-desc">Tanyakan jadwal dan temukan kelas yang cocok untukmu.</p>
        </div>
        <a href="#kontak" class="cta-btn">Daftar kelas &nbsp;→</a>
    </div>
</div>

<!-- ==================== 6. KONTAK ==================== -->
<section id="kontak">
    <div class="kontak-left">
        <div class="kontak-icon-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.1a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 15.5z"/>
            </svg>
        </div>
        <span class="section-label">05 / Kontak</span>
        <h2 class="section-title">Hubungi kami</h2>
        <p class="kontak-sub">Tanya jadwal, lokasi kolam, atau rekomendasi kelas lewat WhatsApp atau Instagram.</p>
    </div>

    <div class="kontak-right">
        <div class="k-tabs">
            <button class="k-tab active" onclick="switchTab(this,'langsung')">Kontak langsung</button>
            <button class="k-tab" onclick="switchTab(this,'data')">Data contoh</button>
        </div>

        <div id="tab-langsung" class="contact-grid">
            <a href="https://wa.me/628120000000" target="_blank" class="contact-card">
                <div class="c-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.1a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 15.5z"/>
                    </svg>
                </div>
                <div>
                    <div class="c-label">WhatsApp</div>
                    <div class="c-value">+62 812-XXXX-XXXX</div>
                </div>
            </a>
            <a href="https://instagram.com/luin.renang" target="_blank" class="contact-card">
                <div class="c-icon ig">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                    </svg>
                </div>
                <div>
                    <div class="c-label">Instagram</div>
                    <div class="c-value">@luin.renang</div>
                </div>
            </a>
        </div>

        <div id="tab-data" class="contact-grid" style="display:none;">
            <div class="contact-card">
                <div class="c-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>
                <div>
                    <div class="c-label">Lokasi Kolam</div>
                    <div class="c-value">Jl. Contoh No. 1, Jakarta</div>
                </div>
            </div>
            <div class="contact-card">
                <div class="c-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div>
                    <div class="c-label">Jam Operasional</div>
                    <div class="c-value">Senin – Sabtu, 07.00–18.00</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer class="footer">
    <p>© Luin Swimming Lessons</p>
</footer>

<!-- ==================== SCRIPTS ==================== -->
<script>
    /* Scroll-spy */
    const sections  = document.querySelectorAll('section[id]');
    const navLinks  = document.querySelectorAll('#mainNav a[data-section]');

    function onScroll() {
        let current = sections[0].id;
        sections.forEach(sec => {
            if (sec.getBoundingClientRect().top <= 80) current = sec.id;
        });
        navLinks.forEach(a => a.classList.toggle('active', a.dataset.section === current));
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* FAQ accordion */
    function toggleFaq(btn) {
        const item   = btn.closest('.faq-item');
        const icon   = btn.querySelector('.faq-icon');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(el => {
            el.classList.remove('open');
            el.querySelector('.faq-icon').textContent = '+';
        });
        if (!isOpen) { item.classList.add('open'); icon.textContent = '−'; }
    }

    /* Kontak tabs */
    function switchTab(btn, tabId) {
        document.querySelectorAll('.k-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.contact-grid').forEach(g => g.style.display = 'none');
        document.getElementById('tab-' + tabId).style.display = 'grid';
    }
</script>

</body>
</html>
