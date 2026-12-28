<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran — Admin Luin Swimming Lessons</title>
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
        .admin-pill { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14); border-radius: 8px; padding: 5px 12px; font-size: 13px; font-weight: 600; color: #fff; cursor: pointer; text-decoration: none; transition: background .2s; }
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
        .page-desc { font-size: 13px; color: #64748b; }
        .data-badge { font-size: 11px; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 20px; padding: 4px 12px; white-space: nowrap; flex-shrink: 0; cursor: default; }

        /* TABLE CARD */
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }

        .table-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 20px 24px 18px; border-bottom: 1px solid #f1f5f9; }
        .table-card-header h2 { font-size: 16px; font-weight: 700; color: #1a2e44; margin-bottom: 3px; }
        .table-card-header p  { font-size: 12px; color: #94a3b8; }
        .tc-header-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }

        /* Search */
        .search-wrap { position: relative; }
        .search-wrap input { padding: 7px 12px 7px 34px; font-size: 12px; font-family: inherit; border: 1px solid #e2e8f0; border-radius: 8px; color: #1a2e44; outline: none; background: #f8fafc; transition: border-color .2s, box-shadow .2s; width: 180px; }
        .search-wrap input::placeholder { color: #94a3b8; }
        .search-wrap input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.10); background: #fff; }
        .search-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; color: #94a3b8; pointer-events: none; }

        /* Filter */
        .filter-select { font-size: 12px; font-weight: 500; color: #1a2e44; border: 1px solid #e2e8f0; border-radius: 8px; padding: 7px 28px 7px 10px; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center; cursor: pointer; outline: none; font-family: inherit; appearance: none; }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th { padding: 10px 24px; text-align: left; font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 0.06em; text-transform: uppercase; background: #f8fafc; border-bottom: 1px solid #f1f5f9; }
        .data-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody td { padding: 15px 24px; font-size: 13px; color: #1a2e44; vertical-align: middle; }
        .member-name { font-weight: 600; color: #1a2e44; margin-bottom: 2px; }
        .member-id   { font-size: 11px; color: #94a3b8; }

        .badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge.orange { background: #fff7ed; color: #c2410c; }
        .badge.green  { background: #f0fdf4; color: #15803d; }
        .badge.blue   { background: #eff6ff; color: #1d4ed8; }

        .action-link { font-size: 12px; font-weight: 600; color: #2563eb; text-decoration: none; display: inline-flex; align-items: center; gap: 3px; transition: gap .15s; }
        .action-link:hover { gap: 7px; }

        /* Table footer */
        .table-footer { display: flex; align-items: center; justify-content: space-between; padding: 12px 24px; border-top: 1px solid #f1f5f9; font-size: 12px; color: #94a3b8; }
        .tf-badge { font-size: 11px; font-weight: 600; color: #2563eb; }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .shell { flex-direction: column; }
            .sidebar { width: 100%; padding: 10px 16px; overflow-x: auto; }
            .sidebar-label, .sidebar-footer { display: none; }
            .sidebar-nav { flex-direction: row; padding: 0; gap: 4px; flex: 0; }
            .content { padding: 20px 16px 40px; }
            .page-header-card { flex-direction: column; }
            .table-card-header { flex-direction: column; gap: 12px; }
            .search-wrap input { width: 140px; }
            .data-table thead th:nth-child(3), .data-table tbody td:nth-child(3) { display: none; }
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
                    <a href="{{ route('admin.dashboard') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Dasbor
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pendaftaran') }}" class="active">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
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
                <a href="{{ route('admin.dashboard') }}">Ruang admin</a>
                <span>›</span>
                <strong>Pendaftaran</strong>
            </div>

            {{-- Page header card --}}
            <div class="page-header-card">
                <div>
                    <div class="page-eyebrow">Operasional Klub</div>
                    <div class="page-title">Pendaftaran</div>
                    <div class="page-desc">Tinjau pendaftar, program yang dipilih, dan status konfirmasi kelas.</div>
                </div>
                <span class="data-badge">Data contoh</span>
            </div>

            {{-- Table card --}}
            <div class="table-card">
                <div class="table-card-header">
                    <div>
                        <h2>Daftar pendaftar</h2>
                        <p>Pendaftaran yang masuk dari website.</p>
                    </div>
                    <div class="tc-header-right">
                        <div class="search-wrap">
                            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input type="text" placeholder="Cari peserta" id="searchInput" oninput="filterTable()">
                        </div>
                        <select class="filter-select" id="statusFilter" onchange="filterTable()">
                            <option value="">Semua status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="terkonfirmasi">Terkonfirmasi</option>
                        </select>
                    </div>
                </div>

                <table class="data-table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Program</th>
                            <th>Tanggal masuk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr data-name="nara putri" data-status="menunggu">
                            <td>
                                <div class="member-name">Nara Putri</div>
                                <div class="member-id">LSL-012</div>
                            </td>
                            <td>Renang Anak</td>
                            <td>26 Des 2026</td>
                            <td><span class="badge orange">Menunggu</span></td>
                            <td><a href="#" class="action-link">Detail &nbsp;→</a></td>
                        </tr>
                        <tr data-name="raka pratama" data-status="terkonfirmasi">
                            <td>
                                <div class="member-name">Raka Pratama</div>
                                <div class="member-id">LSL-011</div>
                            </td>
                            <td>Renang Remaja</td>
                            <td>24 Des 2026</td>
                            <td><span class="badge green">Terkonfirmasi</span></td>
                            <td><a href="#" class="action-link">Detail &nbsp;→</a></td>
                        </tr>
                        <tr data-name="alya sari" data-status="menunggu">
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

                <div class="table-footer">
                    <span id="rowCount">Menampilkan 3 pendaftar</span>
                    <span class="tf-badge">Data contoh</span>
                </div>
            </div>

        </main>
    </div>

    <script>
        function filterTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const status = document.getElementById('statusFilter').value.toLowerCase();
            const rows   = document.querySelectorAll('#tableBody tr');
            let visible  = 0;

            rows.forEach(row => {
                const name   = row.dataset.name   || '';
                const rstat  = row.dataset.status || '';
                const matchName   = name.includes(search);
                const matchStatus = status === '' || rstat === status;
                const show = matchName && matchStatus;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            document.getElementById('rowCount').textContent = `Menampilkan ${visible} pendaftar`;
        }
    </script>

</body>
</html>
