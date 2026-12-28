<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak — Admin Luin Swimming Lessons</title>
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
        .page-header-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 28px 32px; margin-bottom: 28px; display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
        .page-eyebrow { font-size: 11px; font-weight: 700; color: #2563eb; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 6px; }
        .page-title { font-size: 28px; font-weight: 800; color: #1a2e44; line-height: 1.1; margin-bottom: 6px; }
        .page-desc  { font-size: 13px; color: #64748b; }
        .data-badge { font-size: 11px; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 20px; padding: 4px 12px; white-space: nowrap; flex-shrink: 0; }

        /* Two-col layout: form + preview */
        .contact-grid { display: grid; grid-template-columns: 1fr 280px; gap: 20px; margin-bottom: 28px; }

        /* Info form card */
        .info-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 28px; }
        .btn-tambah { display: inline-flex; align-items: center; gap: 8px; background: #f4622a; color: #fff; border: none; border-radius: 9px; padding: 10px 18px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; transition: background .2s, transform .1s; margin-bottom: 20px; }
        .btn-tambah:hover { background: #e0531e; transform: translateY(-1px); }
        .btn-tambah svg { width: 15px; height: 15px; }
        .info-card-title { font-size: 16px; font-weight: 700; color: #1a2e44; margin-bottom: 4px; }
        .info-card-desc  { font-size: 12px; color: #94a3b8; margin-bottom: 24px; }

        .field { margin-bottom: 20px; }
        .field label { display: block; font-size: 13px; font-weight: 600; color: #1a2e44; margin-bottom: 7px; }
        .field input { width: 100%; padding: 11px 14px; border: 1.5px solid #d1d9e0; border-radius: 10px; font-size: 14px; font-family: inherit; color: #1a2e44; outline: none; transition: border-color .2s, box-shadow .2s; }
        .field input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .field-hint { font-size: 11px; color: #94a3b8; margin-top: 5px; }

        .form-actions { display: flex; align-items: center; gap: 10px; margin-top: 8px; }
        .btn-save { background: #f4622a; color: #fff; border: none; border-radius: 9px; padding: 10px 20px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; transition: background .2s, transform .1s; }
        .btn-save:hover { background: #e0531e; transform: translateY(-1px); }
        .contoh-btn { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; border-radius: 8px; padding: 9px 14px; font-size: 12px; font-weight: 600; font-family: inherit; cursor: pointer; }

        /* Preview card */
        .preview-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; }
        .preview-title { font-size: 15px; font-weight: 700; color: #1a2e44; margin-bottom: 4px; }
        .preview-desc  { font-size: 12px; color: #94a3b8; margin-bottom: 20px; }
        .preview-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .preview-item:last-child { margin-bottom: 0; }
        .p-icon { width: 32px; height: 32px; border-radius: 8px; background: #e0f2fe; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .p-icon svg { width: 16px; height: 16px; color: #0369a1; }
        .p-icon.ig { background: #fce7f3; }
        .p-icon.ig svg { color: #9d174d; }
        .p-label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 2px; }
        .p-value { font-size: 13px; font-weight: 600; color: #1a2e44; }

        /* Inbox table */
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }
        .table-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 20px 24px 18px; border-bottom: 1px solid #f1f5f9; }
        .table-card-header h2 { font-size: 16px; font-weight: 700; color: #1a2e44; margin-bottom: 3px; }
        .table-card-header p  { font-size: 12px; color: #94a3b8; }
        .filter-select { font-size: 12px; font-weight: 500; color: #1a2e44; border: 1px solid #e2e8f0; border-radius: 8px; padding: 7px 28px 7px 10px; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center; cursor: pointer; outline: none; font-family: inherit; appearance: none; flex-shrink: 0; }

        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th { padding: 10px 24px; text-align: left; font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 0.06em; text-transform: uppercase; background: #f8fafc; border-bottom: 1px solid #f1f5f9; }
        .data-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody td { padding: 15px 24px; font-size: 13px; color: #1a2e44; vertical-align: middle; }
        .msg-subject { font-weight: 600; color: #1a2e44; }

        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge.new  { background: #fef3c7; color: #b45309; }
        .badge.read { background: #f0fdf4; color: #15803d; }

        .open-link { font-size: 12px; font-weight: 600; color: #2563eb; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: gap .15s; }
        .open-link:hover { gap: 7px; }

        .table-footer { display: flex; align-items: center; justify-content: space-between; padding: 12px 24px; border-top: 1px solid #f1f5f9; font-size: 12px; color: #94a3b8; }

        /* Detail modal */
        .modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,0.45); display: flex; align-items: center; justify-content: center; z-index: 500; opacity: 0; pointer-events: none; transition: opacity .2s; }
        .modal-overlay.open { opacity: 1; pointer-events: all; }
        .modal { background: #fff; border-radius: 16px; padding: 32px; width: 100%; max-width: 480px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); transform: translateY(12px); transition: transform .2s; }
        .modal-overlay.open .modal { transform: translateY(0); }
        .modal-eyebrow { font-size: 11px; font-weight: 700; color: #2563eb; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 6px; }
        .modal-subject { font-size: 18px; font-weight: 800; color: #1a2e44; margin-bottom: 4px; }
        .modal-meta { font-size: 12px; color: #94a3b8; margin-bottom: 20px; }
        .modal-body { font-size: 14px; color: #374151; line-height: 1.7; background: #f8fafc; border-radius: 10px; padding: 16px; margin-bottom: 24px; }
        .modal-close { width: 100%; padding: 11px; border: 1.5px solid #d1d9e0; border-radius: 9px; background: #fff; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; font-family: inherit; }
        .modal-close:hover { border-color: #94a3b8; }

        @media (max-width: 1024px) { .contact-grid { grid-template-columns: 1fr; } }
        @media (max-width: 900px) {
            .shell { flex-direction: column; }
            .sidebar { width: 100%; padding: 10px 16px; overflow-x: auto; }
            .sidebar-label, .sidebar-footer { display: none; }
            .sidebar-nav { flex-direction: row; padding: 0; gap: 4px; flex: 0; }
            .content { padding: 20px 16px 40px; }
            .page-header-card { flex-direction: column; }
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
                <li><a href="{{ route('admin.pesan-kontak') }}" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>Pesan Kontak</a></li>
                <li><a href="{{ route('admin.pengaturan') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>Pengaturan</a></li>
            </ul>
            <div class="sidebar-footer">
                <a href="{{ route('home') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Lihat website</a>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="content">

            {{-- Breadcrumb --}}
            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Ruang admin</a>
                <span>›</span>
                <strong>Pesan Kontak</strong>
            </div>

            {{-- Page header card --}}
            <div class="page-header-card">
                <div>
                    <div class="page-eyebrow">Operasional Klub</div>
                    <div class="page-title">Pesan Kontak</div>
                    <div class="page-desc">Perbarui informasi kontak publik dan tinjau pesan dari pengunjung.</div>
                </div>
                <span class="data-badge">Data contoh</span>
            </div>

            {{-- Contact info + preview --}}
            <div class="contact-grid">

                {{-- Form card --}}
                <div class="info-card">
                    <button class="btn-tambah">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Tambah Informasi
                    </button>

                    <div class="info-card-title">Informasi kontak publik</div>
                    <div class="info-card-desc">Ubah nomor dan akun yang tampil di bagian Kontak website.</div>

                    <div class="field">
                        <label for="wa-number">Nomor WhatsApp</label>
                        <input type="text" id="wa-number" value="+62 812-XXXX-XXXX" placeholder="+62 812-XXXX-XXXX">
                        <div class="field-hint">Gunakan kode negara, misalnya +62 untuk Indonesia.</div>
                    </div>

                    <div class="field">
                        <label for="ig-user">Username Instagram</label>
                        <input type="text" id="ig-user" value="@luin.renang" placeholder="@username">
                        <div class="field-hint">Masukkan nama pengguna dengan awalan @.</div>
                    </div>

                    <div class="form-actions">
                        <span class="contoh-btn">Data contoh</span>
                        <button class="btn-save" onclick="updatePreview()">Simpan perubahan</button>
                    </div>
                </div>

                {{-- Preview card --}}
                <div class="preview-card">
                    <div class="preview-title">Pratinjau di website</div>
                    <div class="preview-desc">Tampilan informasi setelah disimpan.</div>

                    <div class="preview-item">
                        <div class="p-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.1a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 15.5z"/></svg>
                        </div>
                        <div>
                            <div class="p-label">WhatsApp</div>
                            <div class="p-value" id="preview-wa">+62 812-XXXX-XXXX</div>
                        </div>
                    </div>

                    <div class="preview-item">
                        <div class="p-icon ig">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                        </div>
                        <div>
                            <div class="p-label">Instagram</div>
                            <div class="p-value" id="preview-ig">@luin.renang</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Inbox table --}}
            <div class="table-card">
                <div class="table-card-header">
                    <div>
                        <h2>Kotak masuk</h2>
                        <p>Pertanyaan dari formulir kontak website.</p>
                    </div>
                    <select class="filter-select" onchange="filterMessages(this.value)">
                        <option value="">Semua pesan</option>
                        <option value="new">Baru</option>
                        <option value="read">Dibaca</option>
                    </select>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Subjek</th>
                            <th>Pengirim</th>
                            <th>Diterima</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="msgTableBody">
                        <tr data-status="new">
                            <td><div class="msg-subject">Tanya jadwal kelas anak</div></td>
                            <td>Maya</td>
                            <td>Hari ini</td>
                            <td><span class="badge new">Baru</span></td>
                            <td><a href="#" class="open-link" onclick="openMsg(event,'Tanya jadwal kelas anak','Maya','Hari ini','Halo, saya ingin mengetahui jadwal kelas renang untuk anak usia 7 tahun. Apakah ada kelas di hari Sabtu pagi? Terima kasih.')">Buka &nbsp;→</a></td>
                        </tr>
                        <tr data-status="new">
                            <td><div class="msg-subject">Kelas renang dewasa untuk pemula</div></td>
                            <td>Dian</td>
                            <td>Hari ini</td>
                            <td><span class="badge new">Baru</span></td>
                            <td><a href="#" class="open-link" onclick="openMsg(event,'Kelas renang dewasa untuk pemula','Dian','Hari ini','Selamat pagi, saya dewasa yang belum bisa berenang sama sekali. Apakah ada kelas khusus pemula untuk usia 30 tahun ke atas? Berapa biayanya?')">Buka &nbsp;→</a></td>
                        </tr>
                        <tr data-status="read">
                            <td><div class="msg-subject">Lokasi kolam untuk latihan</div></td>
                            <td>Rizky</td>
                            <td>Kemarin</td>
                            <td><span class="badge read">Dibaca</span></td>
                            <td><a href="#" class="open-link" onclick="openMsg(event,'Lokasi kolam untuk latihan','Rizky','Kemarin','Halo, bisa tolong info alamat lengkap kolam renang yang digunakan untuk latihan? Saya ingin survei dulu sebelum mendaftar.')">Buka &nbsp;→</a></td>
                        </tr>
                    </tbody>
                </table>

                <div class="table-footer">
                    <span id="msgCount">Menampilkan 3 pesan terbaru</span>
                    <span>Data contoh</span>
                </div>
            </div>

        </main>
    </div>

    {{-- Message detail modal --}}
    <div class="modal-overlay" id="msgModal" onclick="closeOutside(event)">
        <div class="modal">
            <div class="modal-eyebrow">Pesan masuk</div>
            <div class="modal-subject" id="modalSubject"></div>
            <div class="modal-meta" id="modalMeta"></div>
            <div class="modal-body" id="modalBody"></div>
            <button class="modal-close" onclick="closeModal()">Tutup</button>
        </div>
    </div>

    <script>
        /* Live preview update */
        function updatePreview() {
            document.getElementById('preview-wa').textContent = document.getElementById('wa-number').value || '+62 812-XXXX-XXXX';
            document.getElementById('preview-ig').textContent = document.getElementById('ig-user').value  || '@luin.renang';
        }

        /* Open message modal */
        function openMsg(e, subject, sender, time, body) {
            e.preventDefault();
            document.getElementById('modalSubject').textContent = subject;
            document.getElementById('modalMeta').textContent    = 'Dari: ' + sender + ' · ' + time;
            document.getElementById('modalBody').textContent    = body;
            document.getElementById('msgModal').classList.add('open');
        }

        function closeModal() {
            document.getElementById('msgModal').classList.remove('open');
        }

        function closeOutside(e) {
            if (e.target === document.getElementById('msgModal')) closeModal();
        }

        /* Filter messages */
        function filterMessages(val) {
            const rows = document.querySelectorAll('#msgTableBody tr');
            let count = 0;
            rows.forEach(r => {
                const show = val === '' || r.dataset.status === val;
                r.style.display = show ? '' : 'none';
                if (show) count++;
            });
            document.getElementById('msgCount').textContent = 'Menampilkan ' + count + ' pesan terbaru';
        }
    </script>

</body>
</html>
