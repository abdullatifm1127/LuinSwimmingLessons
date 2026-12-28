<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Admin — Luin Swimming Lessons</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background-color: #f1f5f9; color: #1a2e44; display: flex; flex-direction: column; }

        /* ===================== TOP NAV ===================== */
        .topnav { height: 52px; background: #1a2e44; display: flex; align-items: center; justify-content: space-between; padding: 0 24px; flex-shrink: 0; position: sticky; top: 0; z-index: 200; }
        .topnav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .topnav-logo  { width: 34px; height: 34px; background: #3b82f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .topnav-logo svg { width: 20px; height: 20px; }
        .brand-col { display: flex; flex-direction: column; line-height: 1.1; }
        .brand-name { font-size: 15px; font-weight: 700; color: #fff; }
        .brand-sub  { font-size: 8px; font-weight: 600; color: #94a3b8; letter-spacing: 0.1em; text-transform: uppercase; }
        .admin-pill { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14); border-radius: 8px; padding: 5px 12px; font-size: 13px; font-weight: 600; color: #fff; cursor: pointer; text-decoration: none; transition: background .2s; }
        .admin-pill:hover { background: rgba(255,255,255,0.14); }
        .admin-pill svg { width: 16px; height: 16px; color: #60a5fa; }

        /* ===================== SHELL ===================== */
        .shell { display: flex; flex: 1; overflow: hidden; min-height: 0; }

        /* ===================== SIDEBAR ===================== */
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

        /* ===================== CONTENT ===================== */
        .content { flex: 1; overflow-y: auto; padding: 32px 36px 48px; min-width: 0; }

        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #64748b; margin-bottom: 20px; }
        .breadcrumb a { color: #64748b; text-decoration: none; }
        .breadcrumb a:hover { color: #2563eb; }
        .breadcrumb strong { color: #1a2e44; font-weight: 600; }

        .page-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 32px; }
        .page-eyebrow { font-size: 11px; font-weight: 700; color: #2563eb; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 6px; }
        .page-header h1 { font-size: 26px; font-weight: 800; color: #1a2e44; line-height: 1.1; }
        .page-header p  { font-size: 13px; color: #64748b; margin-top: 4px; }
        .btn-add { display: inline-flex; align-items: center; gap: 8px; background: #f4622a; color: #fff; border: none; border-radius: 9px; padding: 11px 20px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; text-decoration: none; white-space: nowrap; transition: background .2s, transform .1s; flex-shrink: 0; }
        .btn-add:hover { background: #e0531e; transform: translateY(-1px); }
        .btn-add svg { width: 16px; height: 16px; }

        /* ===================== STATS ===================== */
        .stats-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .stats-header h2 { font-size: 16px; font-weight: 700; color: #1a2e44; }
        .data-badge { font-size: 11px; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 20px; padding: 3px 10px; cursor: pointer; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; }
        .stat-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 20px 18px; }
        .stat-card-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 12px; }
        .stat-label { font-size: 12px; font-weight: 600; color: #64748b; }
        .stat-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .stat-icon.blue   { background: #eff6ff; color: #3b82f6; }
        .stat-icon.green  { background: #f0fdf4; color: #16a34a; }
        .stat-icon.indigo { background: #eef2ff; color: #6366f1; }
        .stat-icon.red    { background: #fef2f2; color: #dc2626; }
        .stat-icon svg { width: 16px; height: 16px; }
        .stat-value { font-size: 32px; font-weight: 800; color: #1a2e44; line-height: 1; margin-bottom: 4px; }
        .stat-desc  { font-size: 12px; color: #94a3b8; }

        /* ===================== SECTION CARD ===================== */
        .section-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; margin-bottom: 24px; }
        .section-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 20px 24px 16px; border-bottom: 1px solid #f1f5f9; }
        .section-card-header h3 { font-size: 15px; font-weight: 700; color: #1a2e44; margin-bottom: 2px; }
        .section-card-header p  { font-size: 12px; color: #94a3b8; }
        .sc-header-right { display: flex; align-items: center; gap: 10px; }
        .filter-select { font-size: 12px; font-weight: 500; color: #64748b; border: 1px solid #e2e8f0; border-radius: 7px; padding: 6px 10px; background: #fff; cursor: pointer; outline: none; font-family: inherit; }
        .link-btn { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; color: #2563eb; text-decoration: none; white-space: nowrap; transition: gap .15s; }
        .link-btn:hover { gap: 8px; }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th { padding: 10px 24px; text-align: left; font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 0.06em; text-transform: uppercase; background: #f8fafc; border-bottom: 1px solid #f1f5f9; }
        .data-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody td { padding: 13px 24px; font-size: 13px; color: #1a2e44; vertical-align: middle; }
        .member-name { font-weight: 600; color: #1a2e44; }
        .member-id   { font-size: 11px; color: #94a3b8; margin-top: 1px; }

        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge.orange { background: #fff7ed; color: #c2410c; }
        .badge.green  { background: #f0fdf4; color: #15803d; }
        .badge.blue   { background: #eff6ff; color: #1d4ed8; }

        .action-link { font-size: 12px; font-weight: 600; color: #2563eb; text-decoration: none; display: inline-flex; align-items: center; gap: 3px; transition: gap .15s; }
        .action-link:hover { gap: 6px; }

        /* ===================== BOTTOM GRID ===================== */
        .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        /* Price list */
        .price-list { list-style: none; padding: 0 24px 20px; }
        .price-row { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        .price-row:last-child { border-bottom: none; }
        .price-name  { font-weight: 600; color: #1a2e44; }
        .price-sched { font-size: 11px; color: #94a3b8; margin-top: 2px; }
        .price-row-right { display: flex; align-items: center; gap: 10px; }
        .price-amount { font-size: 14px; font-weight: 700; color: #1d4ed8; }
        .icon-btn { background: none; border: none; cursor: pointer; color: #94a3b8; display: flex; align-items: center; padding: 2px; transition: color .2s; }
        .icon-btn:hover { color: #2563eb; }
        .icon-btn svg { width: 14px; height: 14px; }

        /* Message list */
        .msg-list { list-style: none; padding: 0 24px 20px; }
        .msg-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
        .msg-row:last-child { border-bottom: none; }
        .msg-subject { font-size: 13px; font-weight: 600; color: #1a2e44; margin-bottom: 2px; }
        .msg-sender  { font-size: 11px; color: #94a3b8; }
        .msg-badge { font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 20px; white-space: nowrap; flex-shrink: 0; }
        .msg-badge.new   { background: #fef3c7; color: #b45309; }
        .msg-badge.arrow { background: none; color: #2563eb; font-size: 14px; }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .bottom-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 800px) {
            .shell { flex-direction: column; }
            .sidebar { width: 100%; padding: 10px 16px; overflow-x: auto; }
            .sidebar-label, .sidebar-footer { display: none; }
            .sidebar-nav { flex-direction: row; padding: 0; gap: 4px; flex: 0; }
            .content { padding: 20px 16px 40px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    {{-- ==================== TOP NAV ==================== --}}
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
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
            </svg>
            Admin Luin &nbsp;▾
        </a>
    </nav>

    <div class="shell">

        {{-- ==================== SIDEBAR ==================== --}}
        <aside class="sidebar">
            <div class="sidebar-label">Ruang Kerja</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="active">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Dasbor
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pendaftaran') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Pendaftaran
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kelas-jadwal') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Kelas &amp; Jadwal
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.harga-kelas') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        Harga Kelas
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pesan-kontak') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Pesan Kontak
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pengaturan') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
                        Pengaturan
                    </a>
                </li>
            </ul>
            <div class="sidebar-footer">
                <a href="{{ route('home') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Lihat website
                </a>
            </div>
        </aside>

        {{-- ==================== MAIN CONTENT ==================== --}}
        <main class="content">

            {{-- Breadcrumb --}}
            <div class="breadcrumb">
                <a href="#">Ruang admin</a>
                <span>›</span>
                <strong>Dasbor</strong>
            </div>

            {{-- Page header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Operasional Klub</div>
                    <h1>Dasbor admin</h1>
                    <p>Kelola pendaftaran, harga kelas, jadwal, dan pesan dari pengunjung.</p>
                </div>
                <a href="#" class="btn-add">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah kelas
                </a>
            </div>

            {{-- Stats --}}
            <div class="stats-header">
                <h2>Ringkasan klub</h2>
                <span class="data-badge">Data contoh</span>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-top">
                        <span class="stat-label">Pendaftaran baru</span>
                        <div class="stat-icon blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">12</div>
                    <div class="stat-desc">Menunggu konfirmasi</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <span class="stat-label">Peserta aktif</span>
                        <div class="stat-icon green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">48</div>
                    <div class="stat-desc">Sedang mengikuti kelas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <span class="stat-label">Kelas aktif</span>
                        <div class="stat-icon indigo">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">3</div>
                    <div class="stat-desc">Anak, remaja, dan dewasa</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <span class="stat-label">Pesan belum dibaca</span>
                        <div class="stat-icon red">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                    </div>
                    <div class="stat-value">5</div>
                    <div class="stat-desc">Perlu ditindaklanjuti</div>
                </div>
            </div>

            {{-- Recent Registrations --}}
            <div class="section-card">
                <div class="section-card-header">
                    <div>
                        <h3>Pendaftaran terbaru</h3>
                        <p>Tinjau pendaftar dan status konfirmasi kelas.</p>
                    </div>
                    <div class="sc-header-right">
                        <select class="filter-select">
                            <option>Semua status</option>
                            <option>Menunggu</option>
                            <option>Terkonfirmasi</option>
                        </select>
                        <a href="#" class="link-btn">Lihat semua &nbsp;→</a>
                    </div>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Program</th>
                            <th>Tanggal masuk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="member-name">Nara Putri</div>
                                <div class="member-id">LSL-012</div>
                            </td>
                            <td>Renang Anak</td>
                            <td>26 Des 2026</td>
                            <td><span class="badge orange">Menunggu</span></td>
                            <td><a href="#" class="action-link">Detail &nbsp;→</a></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="member-name">Raka Pratama</div>
                                <div class="member-id">LSL-011</div>
                            </td>
                            <td>Renang Remaja</td>
                            <td>24 Des 2026</td>
                            <td><span class="badge green">Terkonfirmasi</span></td>
                            <td><a href="#" class="action-link">Detail &nbsp;→</a></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="member-name">Alya Sari</div>
                                <div class="member-id">LSL-010</div>
                            </td>
                            <td>Renang Dewasa</td>
                            <td>23 Des 2026</td>
                            <td><span class="badge orange">Menunggu</span></td>
                            <td><a href="#" class="action-link">Detail &nbsp;→</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Bottom grid: Harga & Pesan --}}
            <div class="bottom-grid">

                {{-- Harga kelas & jadwal --}}
                <div class="section-card">
                    <div class="section-card-header">
                        <div>
                            <h3>Harga kelas &amp; jadwal</h3>
                            <p>Panel 4 sesi · contoh tarif dan jadwal</p>
                        </div>
                        <a href="#" class="link-btn">
                            Kelola harga
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px;"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                    </div>
                    <ul class="price-list">
                        <li class="price-row">
                            <div>
                                <div class="price-name">Renang Anak</div>
                                <div class="price-sched">Sabtu · 08.00</div>
                            </div>
                            <div class="price-row-right">
                                <span class="price-amount">Rp350.000</span>
                                <button class="icon-btn" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                            </div>
                        </li>
                        <li class="price-row">
                            <div>
                                <div class="price-name">Renang Remaja</div>
                                <div class="price-sched">Sabtu · 10.00</div>
                            </div>
                            <div class="price-row-right">
                                <span class="price-amount">Rp400.000</span>
                                <button class="icon-btn" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                            </div>
                        </li>
                        <li class="price-row">
                            <div>
                                <div class="price-name">Renang Dewasa</div>
                                <div class="price-sched">Minggu · 08.00</div>
                            </div>
                            <div class="price-row-right">
                                <span class="price-amount">Rp450.000</span>
                                <button class="icon-btn" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- Pesan kontak --}}
                <div class="section-card">
                    <div class="section-card-header">
                        <div>
                            <h3>Pesan kontak</h3>
                            <p>Pertanyaan dari pengunjung website.</p>
                        </div>
                        <a href="#" class="link-btn">Buka pesan &nbsp;→</a>
                    </div>
                    <ul class="msg-list">
                        <li class="msg-row">
                            <div>
                                <div class="msg-subject">Tanya jadwal kelas anak</div>
                                <div class="msg-sender">Maya · Hari ini</div>
                            </div>
                            <span class="msg-badge new">Baru</span>
                        </li>
                        <li class="msg-row">
                            <div>
                                <div class="msg-subject">Kelas renang dewasa untuk pemula</div>
                                <div class="msg-sender">Dian · Hari ini</div>
                            </div>
                            <span class="msg-badge new">Baru</span>
                        </li>
                        <li class="msg-row">
                            <div>
                                <div class="msg-subject">Lokasi kolam untuk latihan</div>
                                <div class="msg-sender">Rizky · Kemarin</div>
                            </div>
                            <span class="msg-badge arrow">→</span>
                        </li>
                    </ul>
                </div>

            </div>
            {{-- /bottom-grid --}}

        </main>
        {{-- /content --}}

    </div>
    {{-- /shell --}}

</body>
</html>
