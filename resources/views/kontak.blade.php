<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #e4f4f4; color: #1a2e44; display: flex; flex-direction: column; min-height: 100vh; }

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

        /* ---- KONTAK SECTION ---- */
        .kontak-section {
            flex: 1;
            padding: 56px 60px 72px;
            display: flex;
            gap: 72px;
            align-items: flex-start;
        }

        /* Left column */
        .kontak-left {
            flex: 0 0 220px;
        }

        .kontak-icon-wrap {
            width: 44px;
            height: 44px;
            background-color: #cce8e8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .kontak-icon-wrap svg {
            width: 22px;
            height: 22px;
            color: #1d4ed8;
        }

        .section-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            color: #1a2e44;
            line-height: 1.1;
            margin-bottom: 14px;
        }

        .section-sub {
            font-size: 13px;
            color: #64748b;
            line-height: 1.65;
        }

        /* Right column */
        .kontak-right {
            flex: 1;
        }

        /* Tabs */
        .kontak-tabs {
            display: flex;
            gap: 0;
            border-bottom: 1px solid #d1dde8;
            margin-bottom: 24px;
        }

        .kontak-tab {
            font-size: 13px;
            font-weight: 600;
            color: #94a3b8;
            padding: 0 0 10px;
            margin-right: 24px;
            cursor: pointer;
            border: none;
            background: none;
            border-bottom: 2px solid transparent;
            transition: color 0.2s, border-color 0.2s;
        }

        .kontak-tab.active {
            color: #1a2e44;
            border-bottom-color: #1a2e44;
        }

        /* Contact cards grid */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .contact-card {
            background: #ffffff;
            border: 1px solid #dde6f0;
            border-radius: 14px;
            padding: 20px 22px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            transition: box-shadow 0.2s, transform 0.2s;
            text-decoration: none;
        }

        .contact-card:hover {
            box-shadow: 0 6px 24px rgba(26,46,68,0.10);
            transform: translateY(-2px);
        }

        .contact-card-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-card-icon svg {
            width: 20px;
            height: 20px;
            color: #0369a1;
        }

        .contact-card-icon.instagram {
            background-color: #fce7f3;
        }

        .contact-card-icon.instagram svg {
            color: #9d174d;
        }

        .contact-card-body {}

        .contact-card-label {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .contact-card-value {
            font-size: 14px;
            font-weight: 600;
            color: #1a2e44;
        }

        /* ---- FOOTER ---- */
        .footer {
            background-color: #1a2e44;
            padding: 22px 60px;
        }

        .footer p {
            font-size: 12px;
            color: #64748b;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 900px) {
            .navbar { padding: 0 24px; }
            .navbar-nav { display: none; }
            .kontak-section { flex-direction: column; gap: 36px; padding: 40px 24px 56px; }
            .kontak-left { flex: 1; }
            .section-title { font-size: 26px; }
            .contact-grid { grid-template-columns: 1fr; }
            .footer { padding: 20px 24px; }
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
            <li><a href="{{ route('cara-mulai') }}">Cara mulai</a></li>
            <li><a href="{{ route('faq') }}">FAQ</a></li>
            <li><a href="{{ route('kontak') }}" class="active">Kontak</a></li>
        </ul>

        <a href="#" class="btn-primary">
            Daftar kelas
            <span class="arrow">→</span>
        </a>
    </nav>

    {{-- ===================== KONTAK SECTION ===================== --}}
    <section class="kontak-section">

        {{-- Left: title --}}
        <div class="kontak-left">
            <div class="kontak-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.1a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 15.5z"/>
                </svg>
            </div>
            <span class="section-label">05 / Kontak</span>
            <h1 class="section-title">Hubungi kami</h1>
            <p class="section-sub">Tanya jadwal, lokasi kolam, atau rekomendasi kelas lewat WhatsApp, Instagram, atau formulir ini.</p>
        </div>

        {{-- Right: tabs + cards --}}
        <div class="kontak-right">

            {{-- Tabs --}}
            <div class="kontak-tabs">
                <button class="kontak-tab active" onclick="switchTab(this, 'langsung')">Kontak langsung</button>
                <button class="kontak-tab" onclick="switchTab(this, 'data')">Data contoh</button>
            </div>

            {{-- Tab: Kontak Langsung --}}
            <div id="tab-langsung" class="contact-grid">

                <a href="https://wa.me/628120000000" target="_blank" class="contact-card">
                    <div class="contact-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.1a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 15.5z"/>
                        </svg>
                    </div>
                    <div class="contact-card-body">
                        <div class="contact-card-label">WhatsApp</div>
                        <div class="contact-card-value">+62 812-XXXX-XXXX</div>
                    </div>
                </a>

                <a href="https://instagram.com/luin.renang" target="_blank" class="contact-card">
                    <div class="contact-card-icon instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                        </svg>
                    </div>
                    <div class="contact-card-body">
                        <div class="contact-card-label">Instagram</div>
                        <div class="contact-card-value">@luin.renang</div>
                    </div>
                </a>

            </div>

            {{-- Tab: Data Contoh (hidden by default) --}}
            <div id="tab-data" class="contact-grid" style="display:none;">

                <div class="contact-card">
                    <div class="contact-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <div class="contact-card-body">
                        <div class="contact-card-label">Lokasi Kolam</div>
                        <div class="contact-card-value">Jl. Contoh No. 1, Jakarta</div>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div class="contact-card-body">
                        <div class="contact-card-label">Jam Operasional</div>
                        <div class="contact-card-value">Senin – Sabtu, 07.00–18.00</div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="footer">
        <p>© Luin Swimming Lessons</p>
    </footer>

    {{-- ===================== TAB SCRIPT ===================== --}}
    <script>
        function switchTab(btn, tabId) {
            document.querySelectorAll('.kontak-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.contact-grid').forEach(g => g.style.display = 'none');
            document.getElementById('tab-' + tabId).style.display = 'grid';
        }
    </script>

</body>
</html>
