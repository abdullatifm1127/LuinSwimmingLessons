<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas & Jadwal — Admin Luin Swimming Lessons</title>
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

        /* Breadcrumb */
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #64748b; margin-bottom: 20px; }
        .breadcrumb a { color: #64748b; text-decoration: none; }
        .breadcrumb a:hover { color: #2563eb; }
        .breadcrumb strong { color: #1a2e44; font-weight: 600; }

        /* Page header card */
        .page-header-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 28px 32px; margin-bottom: 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .page-eyebrow { font-size: 11px; font-weight: 700; color: #2563eb; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 6px; }
        .page-title { font-size: 28px; font-weight: 800; color: #1a2e44; line-height: 1.1; margin-bottom: 6px; }
        .page-desc  { font-size: 13px; color: #64748b; }
        .btn-add { display: inline-flex; align-items: center; gap: 8px; background: #f4622a; color: #fff; border: none; border-radius: 9px; padding: 11px 20px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; text-decoration: none; white-space: nowrap; transition: background .2s, transform .1s; flex-shrink: 0; }
        .btn-add:hover { background: #e0531e; transform: translateY(-1px); }
        .btn-add svg { width: 16px; height: 16px; }

        /* Table card */
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }

        .table-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 20px 24px 18px; border-bottom: 1px solid #f1f5f9; }
        .table-card-header h2 { font-size: 16px; font-weight: 700; color: #1a2e44; margin-bottom: 3px; }
        .table-card-header p  { font-size: 12px; color: #94a3b8; }

        .filter-select { font-size: 12px; font-weight: 500; color: #1a2e44; border: 1px solid #e2e8f0; border-radius: 8px; padding: 7px 28px 7px 10px; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center; cursor: pointer; outline: none; font-family: inherit; appearance: none; flex-shrink: 0; }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th { padding: 10px 24px; text-align: left; font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 0.06em; text-transform: uppercase; background: #f8fafc; border-bottom: 1px solid #f1f5f9; }
        .data-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody td { padding: 16px 24px; font-size: 13px; color: #1a2e44; vertical-align: middle; }

        .class-name { font-weight: 700; color: #1a2e44; font-size: 14px; }

        .badge-aktif { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #f0fdf4; color: #15803d; }
        .badge-nonaktif { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #f8fafc; color: #94a3b8; }

        /* Edit button */
        .edit-btn { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; color: #2563eb; background: none; border: none; cursor: pointer; font-family: inherit; padding: 0; transition: gap .15s; text-decoration: none; }
        .edit-btn:hover { gap: 8px; }
        .edit-btn svg { width: 13px; height: 13px; }

        /* Table footer */
        .table-footer { display: flex; align-items: center; justify-content: space-between; padding: 12px 24px; border-top: 1px solid #f1f5f9; font-size: 12px; color: #94a3b8; }
        .tf-note { font-size: 11px; font-weight: 600; color: #2563eb; }

        /* Modal overlay */
        .modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,0.45); display: flex; align-items: center; justify-content: center; z-index: 500; opacity: 0; pointer-events: none; transition: opacity .2s; }
        .modal-overlay.open { opacity: 1; pointer-events: all; }
        .modal { background: #fff; border-radius: 16px; padding: 32px; width: 100%; max-width: 440px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); transform: translateY(12px); transition: transform .2s; }
        .modal-overlay.open .modal { transform: translateY(0); }
        .modal-title { font-size: 18px; font-weight: 800; color: #1a2e44; margin-bottom: 20px; }
        .modal-field { margin-bottom: 16px; }
        .modal-field label { display: block; font-size: 13px; font-weight: 600; color: #1a2e44; margin-bottom: 6px; }
        .modal-field input, .modal-field select { width: 100%; padding: 10px 14px; border: 1.5px solid #d1d9e0; border-radius: 9px; font-size: 14px; font-family: inherit; color: #1a2e44; outline: none; background: #fff; transition: border-color .2s, box-shadow .2s; }
        .modal-field input:focus, .modal-field select:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px; }
        .btn-cancel { padding: 10px 18px; border: 1.5px solid #d1d9e0; border-radius: 8px; background: #fff; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; font-family: inherit; transition: border-color .2s; }
        .btn-cancel:hover { border-color: #94a3b8; }
        .btn-save { padding: 10px 20px; border: none; border-radius: 8px; background: #f4622a; font-size: 13px; font-weight: 700; color: #fff; cursor: pointer; font-family: inherit; transition: background .2s; }
        .btn-save:hover { background: #e0531e; }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .shell { flex-direction: column; }
            .sidebar { width: 100%; padding: 10px 16px; overflow-x: auto; }
            .sidebar-label, .sidebar-footer { display: none; }
            .sidebar-nav { flex-direction: row; padding: 0; gap: 4px; flex: 0; }
            .content { padding: 20px 16px 40px; }
            .page-header-card { flex-direction: column; align-items: flex-start; }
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
                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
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
                    <a href="{{ route('admin.pendaftaran') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Pendaftaran
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kelas-jadwal') }}" class="active">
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
                <strong>Kelas &amp; Jadwal</strong>
            </div>

            {{-- Page header card --}}
            <div class="page-header-card">
                <div>
                    <div class="page-eyebrow">Operasional Klub</div>
                    <div class="page-title">Kelas &amp; Jadwal</div>
                    <div class="page-desc">Atur jadwal latihan untuk setiap program renang.</div>
                </div>
                <button class="btn-add" onclick="openModal()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah kelas
                </button>
            </div>

            {{-- Table card --}}
            <div class="table-card">
                <div class="table-card-header">
                    <div>
                        <h2>Jadwal latihan</h2>
                        <p>Tinjau hari dan jam latihan berdasarkan program.</p>
                    </div>
                    <select class="filter-select" onchange="filterProgram(this.value)">
                        <option value="">Semua program</option>
                        <option value="Renang Anak">Renang Anak</option>
                        <option value="Renang Remaja">Renang Remaja</option>
                        <option value="Renang Dewasa">Renang Dewasa</option>
                    </select>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Hari</th>
                            <th>Jam mulai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr data-program="Renang Anak">
                            <td><div class="class-name">Renang Anak</div></td>
                            <td>Sabtu</td>
                            <td>08.00</td>
                            <td><span class="badge-aktif">Aktif</span></td>
                            <td>
                                <button class="edit-btn" onclick="openEditModal('Renang Anak','Sabtu','08.00')">
                                    Edit
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                            </td>
                        </tr>
                        <tr data-program="Renang Remaja">
                            <td><div class="class-name">Renang Remaja</div></td>
                            <td>Sabtu</td>
                            <td>10.00</td>
                            <td><span class="badge-aktif">Aktif</span></td>
                            <td>
                                <button class="edit-btn" onclick="openEditModal('Renang Remaja','Sabtu','10.00')">
                                    Edit
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                            </td>
                        </tr>
                        <tr data-program="Renang Dewasa">
                            <td><div class="class-name">Renang Dewasa</div></td>
                            <td>Minggu</td>
                            <td>08.00</td>
                            <td><span class="badge-aktif">Aktif</span></td>
                            <td>
                                <button class="edit-btn" onclick="openEditModal('Renang Dewasa','Minggu','08.00')">
                                    Edit
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="table-footer">
                    <span id="rowCount">3 kelas aktif</span>
                    <span class="tf-note">Contoh jadwal</span>
                </div>
            </div>

        </main>
    </div>

    {{-- ==================== MODAL: Tambah / Edit Kelas ==================== --}}
    <div class="modal-overlay" id="modalOverlay" onclick="closeModalOutside(event)">
        <div class="modal">
            <div class="modal-title" id="modalTitle">Tambah kelas</div>
            <div class="modal-field">
                <label for="m-program">Program</label>
                <select id="m-program">
                    <option>Renang Anak</option>
                    <option>Renang Remaja</option>
                    <option>Renang Dewasa</option>
                </select>
            </div>
            <div class="modal-field">
                <label for="m-hari">Hari</label>
                <select id="m-hari">
                    <option>Senin</option><option>Selasa</option><option>Rabu</option>
                    <option>Kamis</option><option>Jumat</option><option>Sabtu</option><option>Minggu</option>
                </select>
            </div>
            <div class="modal-field">
                <label for="m-jam">Jam mulai</label>
                <input type="time" id="m-jam" value="08:00">
            </div>
            <div class="modal-field">
                <label for="m-status">Status</label>
                <select id="m-status">
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>
            <div class="modal-actions">
                <button class="btn-cancel" onclick="closeModal()">Batal</button>
                <button class="btn-save" onclick="closeModal()">Simpan</button>
            </div>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'Tambah kelas';
            document.getElementById('m-program').value = 'Renang Anak';
            document.getElementById('m-hari').value = 'Sabtu';
            document.getElementById('m-jam').value = '08:00';
            document.getElementById('m-status').value = 'Aktif';
            document.getElementById('modalOverlay').classList.add('open');
        }

        function openEditModal(program, hari, jam) {
            document.getElementById('modalTitle').textContent = 'Edit kelas';
            document.getElementById('m-program').value = program;
            document.getElementById('m-hari').value = hari;
            document.getElementById('m-jam').value = jam.replace('.', ':');
            document.getElementById('modalOverlay').classList.add('open');
        }

        function closeModal() {
            document.getElementById('modalOverlay').classList.remove('open');
        }

        function closeModalOutside(e) {
            if (e.target === document.getElementById('modalOverlay')) closeModal();
        }

        function filterProgram(val) {
            const rows = document.querySelectorAll('#tableBody tr');
            let count = 0;
            rows.forEach(r => {
                const show = val === '' || r.dataset.program === val;
                r.style.display = show ? '' : 'none';
                if (show) count++;
            });
            document.getElementById('rowCount').textContent = count + ' kelas aktif';
        }
    </script>

</body>
</html>
