<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Mulai - Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #e4f4f4; color: #1a2e44; }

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

        /* ---- CARA MULAI SECTION ---- */
        .cara-section {
            padding: 64px 60px 72px;
            background-color: #e4f4f4;
        }

        /* Header */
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
            margin-bottom: 40px;
        }

        /* Steps grid */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .step-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px 28px 36px;
            border: 1px solid #d6eaea;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .step-card:hover {
            box-shadow: 0 8px 32px rgba(26,46,68,0.09);
            transform: translateY(-3px);
        }

        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background-color: #dbeafe;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #1d4ed8;
            margin-bottom: 20px;
        }

        .step-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a2e44;
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .step-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.65;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 1024px) {
            .steps-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 700px) {
            .navbar { padding: 0 24px; }
            .navbar-nav { display: none; }
            .cara-section { padding: 40px 24px 56px; }
            .section-title { font-size: 28px; }
            .steps-grid { grid-template-columns: 1fr; }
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
            <li><a href="{{ route('harga-kelas') }}">Harga Kelas</a></li>
            <li><a href="{{ route('cara-mulai') }}" class="active">Cara mulai</a></li>
            <li><a href="{{ route('faq') }}">FAQ</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>

        <a href="#" class="btn-primary">
            Daftar kelas
            <span class="arrow">→</span>
        </a>
    </nav>

    {{-- ===================== CARA MULAI SECTION ===================== --}}
    <section class="cara-section">

        <span class="section-label">03 / Cara Mulai</span>
        <h1 class="section-title">Tiga langkah menuju kolam</h1>

        <div class="steps-grid">

            {{-- Step 1 --}}
            <div class="step-card">
                <div class="step-number">01</div>
                <h2 class="step-title">Pilih program</h2>
                <p class="step-desc">Cari kelas yang sesuai dengan usia dan pengalaman berenangmu.</p>
            </div>

            {{-- Step 2 --}}
            <div class="step-card">
                <div class="step-number">02</div>
                <h2 class="step-title">Tanyakan jadwal</h2>
                <p class="step-desc">Hubungi klub untuk menanyakan jadwal dan ketersediaan kelas.</p>
            </div>

            {{-- Step 3 --}}
            <div class="step-card">
                <div class="step-number">03</div>
                <h2 class="step-title">Siap latihan</h2>
                <p class="step-desc">Siapkan baju renang, kacamata, dan handuk untuk sesi pertamamu.</p>
            </div>

        </div>
    </section>

</body>
</html>
