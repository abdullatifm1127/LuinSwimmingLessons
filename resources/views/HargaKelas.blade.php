<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harga Kelas - Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #eef4fb; color: #1a2e44; }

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

        /* ---- HARGA SECTION ---- */
        .harga-section {
            padding: 64px 60px 72px;
            background-color: #eef4fb;
        }

        /* Header */
        .harga-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 40px;
            gap: 40px;
        }

        .harga-header-left { flex: 1; }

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

        .harga-header-right {
            flex: 0 0 260px;
            padding-top: 6px;
            text-align: right;
        }

        .harga-header-right .tarif-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .harga-header-right p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        /* Pricing cards grid */
        .harga-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .harga-card {
            background: #ffffff;
            border: 1px solid #dde6f0;
            border-radius: 16px;
            padding: 28px 28px 32px;
            display: flex;
            flex-direction: column;
            gap: 0;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .harga-card:hover {
            box-shadow: 0 8px 32px rgba(26,46,68,0.10);
            transform: translateY(-3px);
        }

        .harga-card-title {
            font-size: 17px;
            font-weight: 700;
            color: #1a2e44;
            margin-bottom: 16px;
        }

        .harga-price-row {
            display: flex;
            align-items: baseline;
            gap: 6px;
            margin-bottom: 20px;
        }

        .harga-price {
            font-size: 32px;
            font-weight: 800;
            color: #1d4ed8;
            line-height: 1;
        }

        .harga-per {
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
        }

        .harga-features {
            list-style: none;
            margin-bottom: 28px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .harga-features li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 14px;
            color: #374151;
            line-height: 1.5;
        }

        .harga-features li .check {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 2px;
            color: #2563eb;
        }

        .harga-divider {
            border: none;
            border-top: 1px solid #e8edf2;
            margin-bottom: 24px;
        }

        .harga-card-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 12px 18px;
            background: #ffffff;
            border: 1.5px solid #d1d9e0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #1a2e44;
            cursor: pointer;
            text-decoration: none;
            transition: border-color 0.2s, background 0.2s;
            margin-top: auto;
        }

        .harga-card-btn:hover {
            border-color: #2563eb;
            background: #f0f6ff;
            color: #2563eb;
        }

        .harga-card-btn .btn-arrow {
            font-size: 16px;
            color: #64748b;
        }

        .harga-card-btn:hover .btn-arrow {
            color: #2563eb;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 1024px) {
            .harga-grid { grid-template-columns: repeat(2, 1fr); }
            .harga-header { flex-direction: column; gap: 12px; }
            .harga-header-right { flex: 1; text-align: left; }
        }

        @media (max-width: 700px) {
            .navbar { padding: 0 24px; }
            .navbar-nav { display: none; }
            .harga-section { padding: 40px 24px 56px; }
            .section-title { font-size: 28px; }
            .harga-grid { grid-template-columns: 1fr; }
            .harga-price { font-size: 26px; }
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
            <li><a href="{{ route('program') }}">Program</a></li>
            <li><a href="{{ route('harga-kelas') }}" class="active">Harga Kelas</a></li>
            <li><a href="{{ route('cara-mulai') }}">Cara mulai</a></li>
            <li><a href="{{ route('faq') }}">FAQ</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>

        <a href="#" class="btn-primary">
            Daftar kelas
            <span class="arrow">→</span>
        </a>
    </nav>

    {{-- ===================== HARGA KELAS SECTION ===================== --}}
    <section class="harga-section">

        {{-- Header --}}
        <div class="harga-header">
            <div class="harga-header-left">
                <span class="section-label">02 / Harga Kelas</span>
                <h1 class="section-title">Daftar harga kelas</h1>
            </div>
            <div class="harga-header-right">
                <span class="tarif-label">Contoh Tarif</span>
                <p>Harga di bawah ini belum resmi.</p>
            </div>
        </div>

        {{-- Pricing Cards --}}
        <div class="harga-grid">

            {{-- Card: Renang Anak --}}
            <div class="harga-card">
                <div class="harga-card-title">Renang Anak</div>
                <div class="harga-price-row">
                    <span class="harga-price">Rp350.000</span>
                    <span class="harga-per">/ 4 sesi</span>
                </div>
                <ul class="harga-features">
                    <li>
                        <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Adaptasi dan percaya diri di air
                    </li>
                    <li>
                        <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Dasar mengapung dan meluncur
                    </li>
                </ul>
                <hr class="harga-divider">
                <a href="#" class="harga-card-btn">
                    Tanya kelas
                    <span class="btn-arrow">→</span>
                </a>
            </div>

            {{-- Card: Renang Remaja --}}
            <div class="harga-card">
                <div class="harga-card-title">Renang Remaja</div>
                <div class="harga-price-row">
                    <span class="harga-price">Rp400.000</span>
                    <span class="harga-per">/ 4 sesi</span>
                </div>
                <ul class="harga-features">
                    <li>
                        <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Koordinasi napas dan gerak
                    </li>
                    <li>
                        <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Latihan teknik gaya renang
                    </li>
                </ul>
                <hr class="harga-divider">
                <a href="#" class="harga-card-btn">
                    Tanya kelas
                    <span class="btn-arrow">→</span>
                </a>
            </div>

            {{-- Card: Renang Dewasa --}}
            <div class="harga-card">
                <div class="harga-card-title">Renang Dewasa</div>
                <div class="harga-price-row">
                    <span class="harga-price">Rp450.000</span>
                    <span class="harga-per">/ 4 sesi</span>
                </div>
                <ul class="harga-features">
                    <li>
                        <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Dasar renang untuk pemula
                    </li>
                    <li>
                        <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Latihan teknik sesuai level
                    </li>
                </ul>
                <hr class="harga-divider">
                <a href="#" class="harga-card-btn">
                    Tanya kelas
                    <span class="btn-arrow">→</span>
                </a>
            </div>

        </div>
    </section>

</body>
</html>
