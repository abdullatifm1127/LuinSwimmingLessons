<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Luin Swimming Lessons</title>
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

        /* ---- FAQ SECTION ---- */
        .faq-section {
            padding: 64px 60px 0;
            display: flex;
            gap: 80px;
            align-items: flex-start;
        }

        /* Left column */
        .faq-left {
            flex: 0 0 260px;
        }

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
            font-size: 36px;
            font-weight: 800;
            color: #1a2e44;
            line-height: 1.1;
            margin-bottom: 12px;
        }

        .section-sub {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
        }

        /* Right column — accordion */
        .faq-right {
            flex: 1;
        }

        .faq-item {
            border-top: 1px solid #e2e8f0;
        }

        .faq-item:last-child {
            border-bottom: 1px solid #e2e8f0;
        }

        .faq-question {
            width: 100%;
            background: none;
            border: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 0;
            cursor: pointer;
            text-align: left;
            gap: 16px;
        }

        .faq-question span {
            font-size: 15px;
            font-weight: 600;
            color: #1a2e44;
            line-height: 1.4;
        }

        .faq-icon {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 1.5px solid #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            font-size: 18px;
            font-weight: 300;
            line-height: 1;
            transition: background 0.2s, color 0.2s;
        }

        .faq-item.open .faq-icon {
            background: #2563eb;
            color: #ffffff;
        }

        .faq-answer {
            display: none;
            padding: 0 0 20px;
            font-size: 14px;
            color: #4a5568;
            line-height: 1.7;
            max-width: 680px;
        }

        .faq-item.open .faq-answer {
            display: block;
        }

        /* ---- CTA BANNER ---- */
        .cta-section {
            margin: 56px 60px 72px;
            background-color: #1d4ed8;
            border-radius: 20px;
            padding: 48px 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
        }

        .cta-left {
            flex: 1;
        }

        .cta-eyebrow {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #93c5fd;
            margin-bottom: 10px;
        }

        .cta-title {
            font-size: 34px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .cta-desc {
            font-size: 14px;
            color: #bfdbfe;
            line-height: 1.6;
        }

        .cta-btn {
            background-color: #f4622a;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.2s, transform 0.1s;
            flex-shrink: 0;
        }

        .cta-btn:hover {
            background-color: #e0531e;
            transform: translateY(-1px);
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 900px) {
            .navbar { padding: 0 24px; }
            .navbar-nav { display: none; }
            .faq-section { flex-direction: column; gap: 36px; padding: 40px 24px 0; }
            .faq-left { flex: 1; }
            .section-title { font-size: 28px; }
            .cta-section { flex-direction: column; align-items: flex-start; margin: 40px 24px 56px; padding: 36px 28px; }
            .cta-title { font-size: 26px; }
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
            <li><a href="{{ route('faq') }}" class="active">FAQ</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>

        <a href="#" class="btn-primary">
            Daftar kelas
            <span class="arrow">→</span>
        </a>
    </nav>

    {{-- ===================== FAQ SECTION ===================== --}}
    <section class="faq-section">

        {{-- Left: title --}}
        <div class="faq-left">
            <span class="section-label">04 / FAQ</span>
            <h1 class="section-title">Pertanyaan umum</h1>
            <p class="section-sub">Yang perlu kamu tahu sebelum sesi pertama.</p>
        </div>

        {{-- Right: accordion --}}
        <div class="faq-right">

            <div class="faq-item open">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Apakah saya bisa ikut kalau belum bisa berenang?</span>
                    <div class="faq-icon">−</div>
                </button>
                <div class="faq-answer">
                    Bisa. Di kelas pemula, kamu akan belajar membiasakan diri di air, mengatur napas, dan mengapung dengan arahan pelatih.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Apa yang perlu dibawa saat latihan?</span>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    Siapkan baju renang, kacamata renang, handuk, dan sandal kolam. Tutup kepala (swim cap) bersifat opsional tapi disarankan.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana cara mengetahui jadwal dan biaya kelas?</span>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    Kamu bisa menghubungi kami lewat halaman Kontak atau langsung klik tombol "Tanya kelas" di halaman Harga Kelas. Tim kami akan membalas dalam 1×24 jam.
                </div>
            </div>

        </div>
    </section>

    {{-- ===================== CTA BANNER ===================== --}}
    <div class="cta-section">
        <div class="cta-left">
            <span class="cta-eyebrow">Sampai jumpa di kolam</span>
            <h2 class="cta-title">Siap mulai berenang?</h2>
            <p class="cta-desc">Tanyakan jadwal dan temukan kelas yang cocok untukmu.</p>
        </div>
        <a href="#" class="cta-btn">
            Daftar kelas &nbsp;→
        </a>
    </div>

    {{-- ===================== ACCORDION SCRIPT ===================== --}}
    <script>
        function toggleFaq(btn) {
            const item = btn.closest('.faq-item');
            const icon = btn.querySelector('.faq-icon');
            const isOpen = item.classList.contains('open');

            // Close all
            document.querySelectorAll('.faq-item').forEach(el => {
                el.classList.remove('open');
                el.querySelector('.faq-icon').textContent = '+';
            });

            // Open clicked if it was closed
            if (!isOpen) {
                item.classList.add('open');
                icon.textContent = '−';
            }
        }
    </script>

</body>
</html>
