<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Admin Panel Warkop DKI 93</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sidebar-bg: #0f0600;
            --sidebar-text: rgba(255,255,255,.55);
            --sidebar-active: rgba(212,168,67,.12);
            --sidebar-hover: rgba(255,255,255,.05);
            --gold: #d4a843;
            --gold-light: #f0c96a;
            --coffee: #6b3a1f;
            --coffee-light: #c47c3e;
            --cream: #fff8f0;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { overflow-x: hidden; }
        body { font-family: 'Inter', sans-serif; background: #f5f0eb; min-height: 100vh; display: flex; overflow-x: hidden; }

        /* ── Sidebar ── */
        .sidebar { width: 280px; min-height: 100vh; background: var(--sidebar-bg); position: fixed; left:0; top:0; bottom:0; z-index:100; box-shadow: 10px 0 30px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        .sidebar-brand { padding: 2.5rem 1.75rem; border-bottom: 1px solid rgba(212,168,67,.05); }
        .sidebar-brand a { text-decoration:none; display:flex; align-items:center; gap:1rem; }
        .sidebar-brand .logo { width:46px; height:46px; background:linear-gradient(135deg, var(--gold), var(--coffee)); border-radius:14px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.4rem; box-shadow: 0 8px 16px rgba(0,0,0,0.4); border: 1px solid rgba(212,168,67,0.2); }
        .sidebar-brand .brand-name { color:#fff; font-weight:800; font-size:1.2rem; letter-spacing:-0.5px; line-height:1; font-family: 'Poppins', sans-serif; }
        .sidebar-brand .brand-sub { color:var(--gold); font-size:.65rem; letter-spacing:3px; text-transform:uppercase; font-weight:700; opacity:0.7; margin-top:4px; }
        
        .sidebar-content { flex: 1; overflow-y: auto; padding: 1.5rem 1rem; }
        .sidebar-content::-webkit-scrollbar { width: 4px; }
        .sidebar-content::-webkit-scrollbar-thumb { background: rgba(212,168,67,0.1); border-radius: 10px; }
        
        .sidebar-section { padding: 1.5rem 1.25rem 0.75rem; font-size:.6rem; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,.2); font-weight:800; }
        
        .sidebar-nav a { 
            display:flex; 
            align-items:center; 
            gap:1rem; 
            padding:0.85rem 1.25rem; 
            color:var(--sidebar-text); 
            text-decoration:none; 
            font-size:.9rem; 
            font-weight:500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            border-radius:12px;
            margin-bottom: 0.25rem;
        }
        
        .sidebar-nav a:hover { 
            background: var(--sidebar-hover); 
            color:#fff; 
            transform: translateX(4px);
        }
        
        .sidebar-nav a.active { 
            background: var(--sidebar-active); 
            color:var(--gold); 
            font-weight:700; 
        }

        .sidebar-nav a .icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.6;
            transition: all 0.3s;
        }

        .sidebar-nav a:hover .icon, 
        .sidebar-nav a.active .icon {
            opacity: 1;
            transform: scale(1.1);
        }

        .sidebar-nav a.active .icon {
            color: var(--gold);
        }
        
        /* ── Profile & Logout ── */
        .sidebar-footer { padding: 1.5rem 1rem; border-top: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.2); }
        .user-info-card { display: flex; align-items: center; gap: 0.85rem; padding: 0.75rem; background: rgba(255,255,255,0.03); border-radius: 14px; margin-bottom: 1rem; border: 1px solid rgba(255,255,255,0.02); }
        .user-info-card .avatar { width: 38px; height: 38px; border-radius: 10px; background: var(--coffee); display: flex; align-items: center; justify-content: center; color: var(--gold); font-weight: 800; font-size: 1rem; border: 1px solid rgba(212,168,67,0.1); }
        .user-info-card .name { color: #fff; font-size: 0.85rem; font-weight: 600; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .user-info-card .role { color: rgba(255,255,255,0.3); font-size: 0.65rem; display: block; text-transform: uppercase; letter-spacing: 1px; margin-top: 1px; }
        
        .logout-btn { background: rgba(192,57,43,0.08); border: 1px solid rgba(192,57,43,0.15); border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.65rem; color: #e74c3c; font-size: 0.8rem; width: 100%; padding: 0.85rem; font-weight: 700; transition: all 0.3s; font-family: inherit; }
        .logout-btn:hover { background: rgba(192,57,43,0.15); border-color: #e74c3c; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(192,57,43,0.1); }

        /* ── Main Content ── */
        .admin-main { margin-left: 280px; width: calc(100% - 280px); max-width: calc(100vw - 280px); flex:1; min-height:100vh; display:flex; flex-direction:column; overflow-x:hidden; transition: margin-left 0.3s; }
        .admin-header { background:#fff; padding:0 2.5rem; height:70px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #e5e0da; position:sticky; top:0; z-index:50; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .admin-header h1 { font-size:1.25rem; font-weight:700; color:#1a0a00; font-family:'Poppins',sans-serif; letter-spacing: -0.3px; }
        .admin-header .user-info { display:flex; align-items:center; gap:.75rem; font-size:.875rem; color:var(--coffee); font-weight: 600; }
        .admin-content { flex:1; padding:2.5rem; overflow-x:hidden; }

        /* ── Flash ── */
        .flash-container { margin-bottom:1.5rem; }
        .alert { padding:.875rem 1.25rem; border-radius:12px; font-size:.875rem; font-weight:600; display:flex; align-items:center; gap:.75rem; margin-bottom:.75rem; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .alert-success { background:#d4edda; color:#155724; }
        .alert-error   { background:#f8d7da; color:#721c24; }

        /* ── Tables ── */
        .table-wrapper { background:#fff; border-radius:16px; overflow-x:auto; box-shadow:0 10px 30px rgba(26,10,0,.04); border: 1px solid #f0ebe5; }
        table { width:100%; border-collapse:collapse; min-width: 500px; }
        thead { background:#fcfaf8; }
        thead th { padding:1.25rem 1.5rem; font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--coffee); text-align:left; opacity: 0.6; }
        tbody td { padding:1.25rem 1.5rem; font-size:.9rem; border-top:1px solid #f5f0eb; color: #4a3a30; }
        tbody tr:hover { background:#fffaf5; }

        /* ── Stats ── */
        .stat-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.5rem; margin-bottom:2.5rem; }
        .stat-card {
            background: #fff;
            border-radius: 20px;
            padding: 1.75rem;
            border: 1px solid #f0ebe5;
            box-shadow: 0 10px 30px rgba(26, 10, 0, 0.04);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(212, 168, 67, 0.12); border-color: var(--gold); }
        .stat-card .stat-value { font-size:1.75rem; font-weight:800; color:#1a0a00; font-family: 'Poppins', sans-serif; }
        .stat-card .stat-label { font-size:.8rem; color:#8c7365; margin-top:.35rem; font-weight: 500; }

        /* ── Buttons ── */
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:.65rem; padding:.75rem 1.5rem; border-radius:12px; font-size:.85rem; font-weight:700; cursor:pointer; text-decoration:none; border:none; transition:all 0.3s; font-family:inherit; }
        .btn-primary { background:linear-gradient(135deg,var(--coffee),var(--coffee-light)); color:#fff; box-shadow: 0 4px 15px rgba(107,58,31,0.2); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(107,58,31,0.3); }
        
        /* ── Badges ── */
        .badge { display:inline-flex; align-items:center; padding:.35rem .85rem; border-radius:10px; font-size:.75rem; font-weight:700; }
        .badge-warning  { background:#fff3cd; color:#856404; }
        .badge-success  { background:#d4edda; color:#155724; }
        .badge-danger   { background:#f8d7da; color:#721c24; }

        /* ── Mobile Responsive ── */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.active { transform: translateX(0); }
            .admin-main { margin-left: 0; width: 100%; max-width: 100vw; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 576px) {
            .stat-grid { grid-template-columns: 1fr; }
            .admin-header { padding: 0 1.25rem; }
            .admin-content { padding: 1.5rem; }
        }

        /* ── Confirm Modal ── */
        .confirm-overlay {
            position: fixed; inset: 0; background: rgba(15,6,0,0.8); backdrop-filter: blur(8px);
            z-index: 9999; display: flex; align-items: center; justify-content: center;
            opacity: 0; visibility: hidden; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .confirm-overlay.active { opacity: 1; visibility: visible; }
        .confirm-box {
            background: #fff; border-radius: 28px; padding: 2.5rem; max-width: 420px; width: 90%;
            text-align: center; box-shadow: 0 30px 70px rgba(0,0,0,0.4);
            transform: scale(0.8) translateY(30px); transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .confirm-overlay.active .confirm-box { transform: scale(1) translateY(0); }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            <div class="logo">
                <i data-lucide="coffee"></i>
            </div>
            <div>
                <div class="brand-name">WARKOP DKI</div>
                <div class="brand-sub">Since 1993</div>
            </div>
        </a>
    </div>
    
    <div class="sidebar-content">
        <nav class="sidebar-nav">
            @if(auth()->user()->isAdmin())
            <div class="sidebar-section">Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="layout-dashboard"></i></span> Dashboard
            </a>

            <div class="sidebar-section">Manajemen Toko</div>
            <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="layers"></i></span> Kategori Menu
            </a>
            <a href="{{ route('admin.menu.index') }}" class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="coffee"></i></span> Produk Menu
            </a>
            <a href="{{ route('admin.meja.index') }}" class="{{ request()->routeIs('admin.meja.*') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="armchair"></i></span> Pengaturan Meja
            </a>

            <div class="sidebar-section">Transaksi</div>
            <a href="{{ route('admin.reservations.index') }}" class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="calendar-check"></i></span> Reservasi Meja
            </a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="receipt"></i></span> Riwayat Pesanan
            </a>
            @endif

            {{-- ── Owner-only sidebar ── --}}
            @if(auth()->user()->isOwner())
            <div class="sidebar-section">Owner Panel</div>
            <a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="bar-chart-big"></i></span> Analitik Bisnis
            </a>
            <a href="{{ route('owner.revenue') }}" class="{{ request()->routeIs('owner.revenue') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="banknote"></i></span> Total Revenue
            </a>
            <a href="{{ route('owner.staff') }}" class="{{ request()->routeIs('owner.staff') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="users"></i></span> Monitor Karyawan
            </a>
            @endif

            {{-- ── Karyawan-only sidebar ── --}}
            @if(auth()->user()->isKaryawan())
            <div class="sidebar-section">Karyawan</div>
            <a href="{{ route('karyawan.absensi') }}" class="{{ request()->routeIs('karyawan.absensi') ? 'active' : '' }}">
                <span class="icon"><i data-lucide="clock"></i></span> Absensi
            </a>
            @endif
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="user-info-card">
            <div class="avatar">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</div>
            <div class="user-details">
                <span class="name">{{ auth()->user()->name ?? 'Admin' }}</span>
                <span class="role">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        <button type="button" class="logout-btn" onclick="confirmLogout()">
            <i data-lucide="log-out" style="width:16px;"></i> Keluar Sistem
        </button>
    </div>
</aside>

<!-- Main content -->
<div class="admin-main">
    <header class="admin-header">
        <div style="display:flex; align-items:center; gap:1.5rem;">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <div id="real-time-clock" style="font-size: 0.8rem; color: #8c7365; font-weight: 600; padding-left: 1.5rem; border-left: 2px solid #f0ebe5; display: flex; align-items: center; gap: 0.65rem;">
                <i data-lucide="clock" style="width:14px; color: var(--gold);"></i>
                <span id="clock-display">Memuat waktu...</span>
            </div>
        </div>
        <div class="user-info">
            <i data-lucide="user-circle" style="width:18px; color: var(--coffee);"></i>
            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>
    </header>

    <div class="admin-content">
        <!-- Flash -->
        <div class="flash-container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i data-lucide="check-circle" style="width:18px;"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <i data-lucide="alert-circle" style="width:18px;"></i>
                    {{ session('error') }}
                </div>
            @endif
        </div>

        @yield('content')
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="confirm-overlay" id="deleteModal">
    <div class="confirm-box">
        <div class="confirm-icon" style="font-size: 2.5rem; margin-bottom: 1rem; color: #e74c3c;">
            <i data-lucide="trash-2"></i>
        </div>
        <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700;">Konfirmasi Hapus</h3>
        <p id="deleteModalMessage" style="color: #7a6052; font-size: 0.9rem; margin-bottom: 2rem;">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <button type="button" class="btn" style="background: #f5f0eb; color: #6b3a1f;" id="deleteModalCancel">Batal</button>
            <button type="button" class="btn" style="background: #e74c3c; color: #fff;" id="deleteModalConfirm">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    // Initialize Lucide
    lucide.createIcons();

    document.querySelectorAll('.alert').forEach(el => {
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(-10px)';
            el.style.transition = 'all 0.4s';
        }, 3500);
        setTimeout(() => el.remove(), 4000);
    });

    function updateClock() {
        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const dayName = days[now.getDay()];
        const date = now.getDate();
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();
        
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const timeString = `${dayName}, ${date} ${monthName} ${year} | ${hours}:${minutes}:${seconds}`;
        const clockDisplay = document.getElementById('clock-display');
        if (clockDisplay) clockDisplay.textContent = timeString;
    }

    setInterval(updateClock, 1000);
    updateClock();

    // ── Delete Confirmation Modal System ──
    (function() {
        const overlay = document.getElementById('deleteModal');
        const message = document.getElementById('deleteModalMessage');
        const btnCancel = document.getElementById('deleteModalCancel');
        const btnConfirm = document.getElementById('deleteModalConfirm');
        let pendingForm = null;

        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.classList.contains('delete-form')) {
                e.preventDefault();
                pendingForm = form;
                const msg = form.dataset.confirmMsg || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
                if (message) message.textContent = msg;
                if (overlay) overlay.classList.add('active');
            }
        });

        if (btnCancel) btnCancel.addEventListener('click', () => { overlay.classList.remove('active'); pendingForm = null; });
        if (btnConfirm) btnConfirm.addEventListener('click', () => { if (pendingForm) { pendingForm.classList.remove('delete-form'); pendingForm.submit(); } });
    })();
    function confirmLogout() {
        Swal.fire({
            title: 'Keluar Sistem?',
            text: "Apakah Anda yakin ingin mengakhiri sesi ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6b3a1f',
            cancelButtonColor: '#e74c3c',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal',
            background: '#fff',
            borderRadius: '20px',
            customClass: {
                popup: 'premium-swal-popup',
                title: 'premium-swal-title',
                confirmButton: 'premium-swal-confirm'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        })
    }
</script>
@stack('scripts')
</body>
</html>
