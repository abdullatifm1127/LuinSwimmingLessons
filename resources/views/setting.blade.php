<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan — Admin Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #f1f5f9; color: #1a2e44; display: flex; flex-direction: column; }

        /* TOP NAV */
        .topnav { height: 52px; background: #1a2e44; display: flex; align-items: center; justify-content: space-between; padding: 0 24px; flex-shrink: 0; position: sticky; top: 0; z-index: 200; }
        .topnav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .topnav-logo  { width: 34px; height: 34px; background: #3b82f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .topnav-logo svg { width: 20px; height: 20px; }
        .brand-col  { display: flex; flex-direction: column; line-height: 1.1; }
        .brand-name { font-size: 15px; font-weight: 700; color: #fff; }
        .brand-sub  { font-size: 8px; font-weight: 600; color: #94a3b8; letter-spacing: 0.1em; text-transform: uppercase; }
        .admin-pill { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14); border-radius: 8px; padding: 5px 12px; font-size: 13px; font-weight: 600; color: #fff; text-decoration: none; transition: background .2s; }
        .admin-pill:hover { background: rgba(255,255,255,0.14); }
        .admin-pill svg { width: 16px; height: 16px; color: #60a5fa; }

        /* SHELL */
        .shell { display: flex; flex: 1; overflow: hidden; min-height: 0; }

        /* SIDEBAR */
        .sidebar { width: 200px; flex-shrink: 0; background: #1e293b; display: flex; flex-direction: column; padding: 20px 0 16px; overflow-y: auto; }
        .sidebar-label { font-size: 10px; font-weight: 700; color: #64748b; letter-spacing: 0.1em; text-transform: uppercase; padding: 0 20px; margin-bottom: 10px; }
        .sidebar-nav { list-style: none; display: flex; flex-direction: column; gap: 2px; padding: 0 10px; flex: 1; }
        .sidebar-nav a { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px; font-size: 13px; font-weight: 500; color: #94a3b8; text-decoration: none; transition: background .15s, color .15s; }
        .sidebar-nav a svg { width: 16px; height: 16px; flex-shrink: 0; }
        .sidebar-nav a:hover { background: rgba(255,255,255,0.06); color: #e2e8f0; }
        .sidebar-nav a.active { background: rgba(59,130,246,0.18); color: #93c5fd; font-weight: 600; }
        .sidebar-nav a.active svg { color: #60a5fa; }
        .sidebar-footer { padding: 12px 10px 0; border-top: 1px solid rgba(255,255,255,0.07); margin-top: 12px; }
        .sidebar-footer a { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px; font-size: 13px; font-weight: 500; color: #64748b; text-decoration: none; transition: background .15s, color .15s; }
        .sidebar-footer a:hover { background: rgba(255,255,255,0.06); color: #e2e8f0; }
        .sidebar-footer a svg { width: 16px; height: 16px; }

        /* CONTENT */
        .content { flex: 1; overflow-y: auto; padding: 32px 36px 48px; min-width: 0; }

        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #64748b; margin-bottom: 20px; }
        .breadcrumb a { color: #64748b; text-decoration: none; }
        .breadcrumb a:hover { color: #2563eb; }
        .breadcrumb strong { color: #1a2e44; font-weight: 600; }

        /* Page header card */
        .page-header-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 28px 32px; margin-bottom: 28px; }
        .page-eyebrow { font-size: 11px; font-weight: 700; color: #2563eb; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 6px; }
        .page-title { font-size: 28px; font-weight: 800; color: #1a2e44; line-height: 1.1; margin-bottom: 6px; }
        .page-desc  { font-size: 13px; color: #64748b; }

        /* Two-col grid */
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        /* Setting cards */
        .setting-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 28px; }
        .card-header { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 24px; }
        .card-icon { width: 40px; height: 40px; background: #e0f2fe; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .card-icon svg { width: 20px; height: 20px; color: #0369a1; }
        .card-header-text h3 { font-size: 16px; font-weight: 700; color: #1a2e44; margin-bottom: 3px; }
        .card-header-text p  { font-size: 12px; color: #94a3b8; line-height: 1.5; }

        /* Fields */
        .field { margin-bottom: 18px; }
        .field label { display: block; font-size: 13px; font-weight: 600; color: #1a2e44; margin-bottom: 7px; }
        .field input[type="text"], .field input[type="email"], .field input[type="password"] { width: 100%; padding: 10px 14px; border: 1.5px solid #d1d9e0; border-radius: 10px; font-size: 14px; font-family: inherit; color: #1a2e44; outline: none; transition: border-color .2s, box-shadow .2s; background: #fff; }
        .field input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .field input[readonly] { background: #f8fafc; color: #94a3b8; cursor: default; }
        .field-hint { font-size: 11px; color: #94a3b8; margin-top: 5px; }

        /* Color row */
        .color-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px; }
        .color-field label { display: block; font-size: 13px; font-weight: 600; color: #1a2e44; margin-bottom: 7px; }
        .color-input-wrap { display: flex; align-items: center; gap: 8px; border: 1.5px solid #d1d9e0; border-radius: 10px; padding: 8px 14px; background: #fff; transition: border-color .2s; }
        .color-input-wrap:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .color-swatch { width: 22px; height: 22px; border-radius: 5px; border: none; cursor: pointer; padding: 0; flex-shrink: 0; background: none; }
        .color-hex { flex: 1; border: none; outline: none; font-size: 14px; font-family: inherit; color: #1a2e44; background: transparent; }

        /* Preview */
        .preview-label { font-size: 13px; font-weight: 600; color: #1a2e44; margin-bottom: 10px; }
        .preview-bar { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 24px; }
        .preview-brand { display: flex; align-items: center; gap: 10px; }
        .preview-logo  { width: 30px; height: 30px; border-radius: 7px; display: flex; align-items: center; justify-content: center; }
        .preview-logo svg { width: 18px; height: 18px; }
        .preview-brand-name { font-size: 13px; font-weight: 700; color: #1a2e44; }
        .preview-brand-tag  { font-size: 11px; color: #64748b; }
        .preview-cta { border: none; border-radius: 7px; padding: 8px 16px; font-size: 12px; font-weight: 700; color: #fff; cursor: default; font-family: inherit; }

        /* Save buttons */
        .btn-save { background: #f4622a; color: #fff; border: none; border-radius: 9px; padding: 10px 22px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; transition: background .2s, transform .1s; display: inline-flex; align-items: center; gap: 7px; float: right; }
        .btn-save:hover { background: #e0531e; transform: translateY(-1px); }

        /* Toast */
        .toast { position: fixed; bottom: 28px; right: 28px; background: #1a2e44; color: #fff; border-radius: 10px; padding: 12px 20px; font-size: 13px; font-weight: 600; box-shadow: 0 8px 24px rgba(0,0,0,0.18); opacity: 0; transform: translateY(8px); transition: opacity .25s, transform .25s; pointer-events: none; z-index: 300; display: flex; align-items: center; gap: 8px; }
        .toast.show { opacity: 1; transform: translateY(0); }
        .toast svg { width: 16px; height: 16px; color: #4ade80; }

        @media (max-width: 1024px) { .settings-grid { grid-template-columns: 1fr; } }
        @media (max-width: 900px) {
            .shell { flex-direction: column; }
            .sidebar { width: 100%; padding: 10px 16px; overflow-x: auto; }
            .sidebar-label, .sidebar-footer { display: none; }
            .sidebar-nav { flex-direction: row; padding: 0; gap: 4px; flex: 0; }
            .content { padding: 20px 16px 40px; }
            .color-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    {{-- TOP NAV --}}
    <nav class="topnav">
        <a href="{{ route('home') }}" class="topnav-brand">
            <div class="topnav-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                    <path d="M12 3s-3 2-3 5 3 5 3 5 3-2 3-5-3-5-3-5z"/>
                </svg>
            </div>
            <div class="brand-col">
                <span class="brand-name">Luin</span>
                <span class="brand-sub">Swimming Lessons</span>
            </div>
        </a>
        <a href="#" class="admin-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
            </svg>
            Admin Luin &nbsp;▾
        </a>
    </nav>

    <div class="shell">

        {{-- SIDEBAR --}}
        <aside class="sidebar">
            <div class="sidebar-label">Ruang Kerja</div>
            <ul class="sidebar-nav">
                <li><a href="{{ route('admin.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>Dasbor</a></li>
                <li><a href="{{ route('admin.pendaftaran') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>Pendaftaran</a></li>
                <li><a href="{{ route('admin.kelas-jadwal') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Kelas &amp; Jadwal</a></li>
                <li><a href="{{ route('admin.harga-kelas') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Harga Kelas</a></li>
                <li><a href="{{ route('admin.pesan-kontak') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>Pesan Kontak</a></li>
                <li><a href="{{ route('admin.pengaturan') }}" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>Pengaturan</a></li>
            </ul>
            <div class="sidebar-footer">
                <a href="{{ route('home') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Lihat website
                </a>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="content">

            {{-- Breadcrumb --}}
            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Ruang admin</a>
                <span>›</span>
                <strong>Pengaturan</strong>
            </div>

            {{-- Page header card --}}
            <div class="page-header-card">
                <div class="page-eyebrow">Operasional Klub</div>
                <div class="page-title">Pengaturan</div>
                <div class="page-desc">Perbarui profil admin dan sesuaikan tampilan website klub.</div>
            </div>

            {{-- Settings grid --}}
            <div class="settings-grid">

                {{-- LEFT: Profil Admin --}}
                <div class="setting-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                            </svg>
                        </div>
                        <div class="card-header-text">
                            <h3>Profil admin</h3>
                            <p>Informasi akun yang digunakan untuk mengelola klub.</p>
                        </div>
                    </div>

                    <div class="field">
                        <label for="admin-name">Nama lengkap</label>
                        <input type="text" id="admin-name" value="Admin Luin" placeholder="Nama lengkap">
                    </div>

                    <div class="field">
                        <label for="admin-email">Email akun</label>
                        <input type="email" id="admin-email" value="admin@luin.example" placeholder="email@contoh.com">
                        <div class="field-hint">Alamat email contoh.</div>
                    </div>

                    <div class="field">
                        <label for="admin-role">Peran</label>
                        <input type="text" id="admin-role" value="Administrator" readonly>
                        <div class="field-hint">Peran akun tidak dapat diubah di sini.</div>
                    </div>

                    <button class="btn-save" onclick="showToast('Profil berhasil disimpan')">Simpan profil</button>
                    <div style="clear:both"></div>
                </div>

                {{-- RIGHT: Tampilan Website --}}
                <div class="setting-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                            </svg>
                        </div>
                        <div class="card-header-text">
                            <h3>Tampilan website</h3>
                            <p>Atur identitas dan warna yang dilihat pengunjung.</p>
                        </div>
                    </div>

                    <div class="field">
                        <label for="site-name">Nama website</label>
                        <input type="text" id="site-name" value="Luin Swimming Leassons" oninput="updatePreview()">
                    </div>

                    <div class="field">
                        <label for="site-tagline">Tagline</label>
                        <input type="text" id="site-tagline" value="Belajar renang sesuai levelmu." oninput="updatePreview()">
                    </div>

                    <div class="color-row">
                        <div class="color-field">
                            <label>Warna utama</label>
                            <div class="color-input-wrap">
                                <input type="color" id="primary-color" class="color-swatch" value="#07539C" oninput="syncHex('primary-color','primary-hex'); updatePreview()">
                                <input type="text"  id="primary-hex"   class="color-hex"   value="#07539C" oninput="syncColor('primary-hex','primary-color'); updatePreview()" maxlength="7">
                            </div>
                        </div>
                        <div class="color-field">
                            <label>Warna tombol</label>
                            <div class="color-input-wrap">
                                <input type="color" id="btn-color"  class="color-swatch" value="#FF805C" oninput="syncHex('btn-color','btn-hex'); updatePreview()">
                                <input type="text"  id="btn-hex"    class="color-hex"    value="#FF805C" oninput="syncColor('btn-hex','btn-color'); updatePreview()" maxlength="7">
                            </div>
                        </div>
                    </div>

                    <div class="preview-label">Pratinjau tampilan</div>
                    <div class="preview-bar">
                        <div class="preview-brand">
                            <div class="preview-logo" id="preview-logo" style="background:#07539C;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                                    <path d="M2 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1"/>
                                </svg>
                            </div>
                            <div>
                                <div class="preview-brand-name" id="preview-name">Luin Swimming Leassons</div>
                                <div class="preview-brand-tag"  id="preview-tag">Belajar renang sesuai levelmu.</div>
                            </div>
                        </div>
                        <button class="preview-cta" id="preview-cta" style="background:#FF805C;">Daftar kelas</button>
                    </div>

                    <button class="btn-save" onclick="showToast('Tampilan berhasil disimpan')">Simpan tampilan</button>
                    <div style="clear:both"></div>
                </div>

            </div>
        </main>
    </div>

    {{-- Toast --}}
    <div class="toast" id="toast">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        <span id="toast-msg">Disimpan</span>
    </div>

    <script>
        /* Sync color picker → hex text */
        function syncHex(pickerId, hexId) {
            document.getElementById(hexId).value = document.getElementById(pickerId).value.toUpperCase();
        }
        /* Sync hex text → color picker */
        function syncColor(hexId, pickerId) {
            const val = document.getElementById(hexId).value;
            if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
                document.getElementById(pickerId).value = val;
            }
        }

        /* Live preview */
        function updatePreview() {
            const name    = document.getElementById('site-name').value    || 'Luin';
            const tag     = document.getElementById('site-tagline').value  || '';
            const primary = document.getElementById('primary-color').value || '#07539C';
            const btnCol  = document.getElementById('btn-color').value     || '#FF805C';

            document.getElementById('preview-name').textContent = name;
            document.getElementById('preview-tag').textContent  = tag;
            document.getElementById('preview-logo').style.background = primary;
            document.getElementById('preview-cta').style.background  = btnCol;
        }

        /* Toast notification */
        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 2800);
        }
    </script>

</body>
</html>
