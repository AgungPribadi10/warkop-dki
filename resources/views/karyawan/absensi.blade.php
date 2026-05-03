@extends('layouts.admin')

@section('title', 'Absensi Saya')
@section('page-title', '🕐 Absensi Karyawan')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    :root {
        --coffee-dark: #3C2A21;
        --coffee-medium: #6F4E37;
        --coffee-light: #A67B5B;
        --coffee-accent: #ECB159;
        --coffee-bg: #F9F5F2;
        --glass: rgba(255, 255, 255, 0.85);
        --radius-lg: 24px;
        --radius-md: 16px;
        --shadow: 0 10px 40px rgba(60, 42, 33, 0.08);
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--coffee-bg);
    }

    /* ── Hero Section ── */
    .hero-absensi {
        position: relative;
        background: linear-gradient(135deg, var(--coffee-dark) 0%, var(--coffee-medium) 100%);
        border-radius: var(--radius-lg);
        padding: 3rem;
        color: #fff;
        margin-bottom: 2.5rem;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(60, 42, 33, 0.2);
    }

    .hero-absensi::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(236, 177, 89, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .hero-text h2 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }

    .hero-text p {
        font-size: 1rem;
        opacity: 0.8;
        max-width: 500px;
        line-height: 1.6;
    }

    .hero-clock {
        text-align: right;
    }

    .clock-time {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--coffee-accent);
        line-height: 1;
        text-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .clock-date {
        font-size: 1rem;
        opacity: 0.7;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    /* ── Action Grid ── */
    .grid-absensi {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 2rem;
        margin-bottom: 2.5rem;
    }

    @media (max-width: 1024px) {
        .grid-absensi { grid-template-columns: 1fr; }
    }

    /* ── Main Action Card (Scan QR) ── */
    .card-primary {
        background: #fff;
        border-radius: var(--radius-lg);
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        box-shadow: var(--shadow);
        border: 1px solid rgba(166, 123, 91, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-primary:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 45px rgba(60, 42, 33, 0.12);
    }

    .icon-box-primary {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #3498db, #2980b9);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
    }

    .card-primary h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--coffee-dark);
        margin-bottom: 0.75rem;
    }

    .card-primary p {
        color: #7a6052;
        margin-bottom: 2rem;
        font-size: 0.95rem;
    }

    .btn-scan-main {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: #fff;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: var(--radius-md);
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(52, 152, 219, 0.2);
    }

    .btn-scan-main:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 30px rgba(52, 152, 219, 0.3);
    }

    /* ── Secondary Action Cards ── */
    .secondary-actions {
        display: grid;
        grid-template-rows: 1fr 1fr;
        gap: 1.5rem;
    }

    .card-secondary {
        background: #fff;
        border-radius: var(--radius-md);
        padding: 1.5rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--shadow);
        border: 1px solid rgba(166, 123, 91, 0.05);
        transition: all 0.3s ease;
    }

    .card-secondary:hover {
        background: #fff;
        border-color: var(--coffee-light);
    }

    .secondary-info {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .icon-box-secondary {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-in { background: rgba(39, 174, 96, 0.1); color: #27ae60; }
    .icon-out { background: rgba(231, 76, 60, 0.1); color: #e74c3c; }

    .secondary-text h4 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--coffee-dark);
        margin-bottom: 0.15rem;
    }

    .secondary-text span {
        font-size: 0.8rem;
        color: #7a6052;
    }

    .btn-manual {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-in { background: #27ae60; color: #fff; box-shadow: 0 4px 12px rgba(39, 174, 96, 0.2); }
    .btn-out { background: #e74c3c; color: #fff; box-shadow: 0 4px 12px rgba(231, 76, 60, 0.2); }
    .btn-manual:disabled { background: #e0d8d0; color: #aaa; cursor: not-allowed; box-shadow: none; }

    .btn-manual:not(:disabled):hover {
        transform: translateY(-2px);
        opacity: 0.95;
    }

    /* ── Info Panels ── */
    .info-panels {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2.5rem;
    }

    .card-info {
        background: #fff;
        border-radius: var(--radius-lg);
        padding: 2rem;
        box-shadow: var(--shadow);
    }

    .card-info h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--coffee-dark);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* ── Status List ── */
    .status-list {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 1rem;
        border-bottom: 1px dashed #eee;
    }

    .status-item:last-child { border: none; }

    .status-label {
        font-size: 0.9rem;
        color: #7a6052;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-value {
        font-weight: 700;
        color: var(--coffee-dark);
        font-size: 0.95rem;
    }

    .badge-status {
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    /* ── My QR Panel ── */
    .qr-container {
        text-align: center;
    }

    .qr-wrapper {
        display: inline-block;
        padding: 1rem;
        background: #fff;
        border: 2px solid var(--coffee-light);
        border-radius: 20px;
        margin-bottom: 1rem;
        position: relative;
    }

    .qr-wrapper img {
        border-radius: 12px;
    }

    .qr-token {
        font-family: monospace;
        font-size: 0.75rem;
        color: #aaa;
        background: #f8f9fa;
        padding: 0.5rem;
        border-radius: 8px;
        word-break: break-all;
    }

    /* ── History Table ── */
    .card-history {
        background: #fff;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow);
    }

    .history-header {
        padding: 1.75rem 2rem;
        border-bottom: 1px solid #f0ebe5;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .history-header h3 {
        margin: 0;
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--coffee-dark);
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
    }

    .table-modern th {
        background: #fcfaf8;
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #8c7365;
        font-weight: 700;
    }

    .table-modern td {
        padding: 1.25rem 1.5rem;
        font-size: 0.9rem;
        border-top: 1px solid #f5f0eb;
        color: #55433c;
    }

    .table-modern tr:hover {
        background-color: #fffaf5;
    }

    /* ── QR Modal ── */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(60, 42, 33, 0.9);
        backdrop-filter: blur(8px);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-card {
        background: #fff;
        width: 90%;
        max-width: 450px;
        border-radius: 32px;
        padding: 2.5rem;
        text-align: center;
        transform: scale(0.9) translateY(40px);
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    }

    .modal-overlay.active .modal-card {
        transform: scale(1) translateY(0);
    }

    .modal-card h3 {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 0.5rem;
    }

    .modal-card p {
        color: #7a6052;
        font-size: 0.9rem;
        margin-bottom: 2rem;
    }

    #qr-video-container {
        width: 100%;
        aspect-ratio: 1;
        border-radius: 24px;
        overflow: hidden;
        background: #000;
        margin-bottom: 1.5rem;
        position: relative;
        border: 4px solid var(--coffee-light);
    }

    .scanner-line {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: #3498db;
        box-shadow: 0 0 15px #3498db;
        animation: scan 2s linear infinite;
        z-index: 10;
    }

    @keyframes scan {
        0% { top: 0; }
        100% { top: 100%; }
    }

    .btn-close-modal {
        background: #f5f0eb;
        color: var(--coffee-dark);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-close-modal:hover {
        background: #eee5dd;
    }

    /* ── Toast ── */
    #toast-container {
        position: fixed;
        top: 2rem;
        right: 2rem;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .toast {
        min-width: 300px;
        padding: 1rem 1.5rem;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: slideIn 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border-left: 6px solid #ddd;
    }

    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    .toast.success { border-left-color: #27ae60; }
    .toast.error   { border-left-color: #e74c3c; }
    .toast.info    { border-left-color: #3498db; }

    .toast-icon { font-size: 1.25rem; }
    .toast-msg { font-weight: 600; font-size: 0.9rem; color: var(--coffee-dark); }

    /* ── Custom Scrollbar ── */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: var(--coffee-bg); }
    ::-webkit-scrollbar-thumb { background: var(--coffee-light); border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--coffee-medium); }

</style>
@endpush

@section('content')

{{-- Toast Container for JS alerts --}}
<div id="toast-container"></div>

{{-- Hero Section --}}
<div class="hero-absensi">
    <div class="hero-content">
        <div class="hero-text">
            <h2>Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h2>
            <p>Selamat datang di sistem absensi Warkop DKI. Pastikan Anda melakukan scan QR Code untuk mencatat kehadiran dengan tepat.</p>
            <div style="margin-top: 1.5rem; display: flex; gap: 1rem;">
                @if($activeAttendance)
                    <div class="badge-status" style="background: rgba(39, 174, 96, 0.2); color: #fff; border: 1px solid rgba(255,255,255,0.3);">
                        <i data-lucide="check-circle" style="width:14px; vertical-align:middle;"></i> Shift Aktif
                    </div>
                @else
                    <div class="badge-status" style="background: rgba(255, 255, 255, 0.15); color: #fff; border: 1px solid rgba(255,255,255,0.2);">
                        <i data-lucide="clock" style="width:14px; vertical-align:middle;"></i> Belum Absen
                    </div>
                @endif
            </div>
        </div>
        <div class="hero-clock">
            <div class="clock-time" id="live-clock">00:00:00</div>
            <div class="clock-date" id="live-date">Memuat tanggal...</div>
        </div>
    </div>
</div>

<div class="grid-absensi" style="grid-template-columns: 1fr;">
    {{-- Primary: Scan QR --}}
    <div class="card-primary" style="padding: 4rem 2rem;">
        <div class="icon-box-primary" style="width: 80px; height: 80px; margin-bottom: 2rem;">
            <i data-lucide="qr-code" style="width: 40px; height: 40px;"></i>
        </div>
        <h3 style="font-size: 1.75rem; margin-bottom: 1rem;">Scan QR Admin</h3>
        <p style="font-size: 1rem; margin-bottom: 2.5rem; max-width: 500px; margin-left: auto; margin-right: auto;">
            Arahkan kamera scanner ke QR Code yang ditampilkan di layar **Admin/Kasir** untuk mencatat kehadiran masuk maupun pulang.
        </p>
        <button type="button" class="btn-scan-main" onclick="openQrScanner()" style="padding: 1.25rem 3rem; font-size: 1.1rem;">
            <i data-lucide="camera"></i>
            Buka Kamera Scanner
        </button>
        <div style="margin-top: 2rem; font-size: 0.85rem; color: #8c7365; display: flex; align-items: center; justify-content: center; gap: 0.65rem;">
            <i data-lucide="shield-check" style="width: 18px; color: #27ae60;"></i> 
            <span>Anti Titip Absen Aktif: QR Code diperbarui setiap 30 detik.</span>
        </div>
    </div>
</div>

<div class="info-panels">
    {{-- Summary Panel --}}
    <div class="card-info">
        <h3><i data-lucide="bar-chart-3" style="color:var(--coffee-light);"></i> Ringkasan Hari Ini</h3>
        <div class="status-list">
            <div class="status-item">
                <span class="status-label"><i data-lucide="calendar"></i> Tanggal</span>
                <span class="status-value">{{ now()->translatedFormat('d F Y') }}</span>
            </div>
            <div class="status-item">
                <span class="status-label"><i data-lucide="log-in"></i> Jam Masuk</span>
                <span class="status-value">{{ $activeAttendance->clock_in ?? ($todayAttendance->clock_in ?? '--:--') }}</span>
            </div>
            <div class="status-item">
                <span class="status-label"><i data-lucide="log-out"></i> Jam Pulang</span>
                <span class="status-value">{{ $todayAttendance->clock_out ?? '--:--' }}</span>
            </div>
            <div class="status-item">
                <span class="status-label"><i data-lucide="alert-circle"></i> Status</span>
                @php
                    $status = $activeAttendance ? 'present' : ($todayAttendance ? $todayAttendance->status : 'none');
                @endphp
                @if($status === 'present')
                    <span class="badge-status" style="background:#d4edda; color:#155724;">Tepat Waktu</span>
                @elseif($status === 'late')
                    <span class="badge-status" style="background:#fff3cd; color:#856404;">Terlambat</span>
                @elseif($status === 'none')
                    <span class="badge-status" style="background:#f8f9fa; color:#6c757d;">Belum Hadir</span>
                @else
                    <span class="badge-status" style="background:#e2e3e5; color:#383d41;">{{ ucfirst($status) }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- My QR Panel --}}
    <div class="card-info">
        <h3><i data-lucide="user" style="color:var(--coffee-light);"></i> QR Identitas Saya</h3>
        <div class="qr-container">
            <div class="qr-wrapper">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($qrToken) }}"
                     alt="QR Code Absensi" width="160" height="160">
            </div>
            <p style="font-size: 0.8rem; color: #7a6052; margin-bottom: 1rem;">Gunakan QR ini jika admin perlu melakukan scan manual pada perangkat mereka.</p>
            <div class="qr-token">{{ $qrToken }}</div>
        </div>
    </div>
</div>

{{-- QR Scanner Modal --}}
<div class="modal-overlay" id="qrModal">
    <div class="modal-card">
        <h3>📷 Scanner Kehadiran</h3>
        <p>Arahkan kamera ke QR Code Absensi di outlet</p>
        
        <div id="qr-video-container">
            <div class="scanner-line"></div>
            <div id="qr-reader" style="width: 100%; height: 100%; border: none;"></div>
        </div>

        <div id="scan-status" style="margin-bottom: 1.5rem; font-weight: 600; display: none;"></div>
        
        <button type="button" class="btn-close-modal" onclick="closeQrScanner()">Tutup Scanner</button>
    </div>
</div>


@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // ── Live Clock (Server Synced) ──
    const serverClientDiff = {{ now()->timestamp * 1000 }} - Date.now();
    function updateLiveClock() {
        const now = new Date(Date.now() + serverClientDiff);
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const clockEl = document.getElementById('live-clock');
        const dateEl = document.getElementById('live-date');
        
        if (clockEl) clockEl.textContent = `${h}:${m}:${s}`;
        if (dateEl) dateEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
    }
    setInterval(updateLiveClock, 1000);
    updateLiveClock();

    // ── Toast System ──
    function showToast(msg, type = 'info') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        let icon = 'info';
        if(type === 'success') icon = 'check-circle';
        if(type === 'error') icon = 'alert-circle';
        
        toast.innerHTML = `
            <div class="toast-icon"><i data-lucide="${icon}"></i></div>
            <div class="toast-msg">${msg}</div>
        `;
        
        container.appendChild(toast);
        lucide.createIcons(); // Initialize the new icon
        
        setTimeout(() => {
            toast.style.transform = 'translateX(120%)';
            toast.style.opacity = '0';
            toast.style.transition = 'all 0.4s ease';
            setTimeout(() => toast.remove(), 400);
        }, 4000);
    }

    // Show server alerts as toasts
    @if(session('success')) showToast("{{ session('success') }}", 'success'); @endif
    @if(session('error')) showToast("{{ session('error') }}", 'error'); @endif

    // ── QR Scanner Logic ──
    let html5QrCode = null;
    let isScanning = false;

    function openQrScanner() {
        const modal = document.getElementById('qrModal');
        const statusEl = document.getElementById('scan-status');
        
        statusEl.style.display = 'none';
        modal.classList.add('active');

        if (html5QrCode) {
            html5QrCode.clear();
        }

        html5QrCode = new Html5Qrcode("qr-reader");
        isScanning = true;

        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        html5QrCode.start(
            { facingMode: "environment" },
            config,
            onScanSuccess,
            onScanError
        ).catch(err => {
            showToast("Gagal mengakses kamera: " + err, 'error');
            closeQrScanner();
        });
    }

    function closeQrScanner() {
        const modal = document.getElementById('qrModal');
        if (html5QrCode && isScanning) {
            html5QrCode.stop().then(() => {
                html5QrCode.clear();
                isScanning = false;
            }).catch(() => {});
        }
        modal.classList.remove('active');
    }

    function onScanSuccess(decodedText) {
        if (html5QrCode && isScanning) {
            html5QrCode.stop().then(() => { isScanning = false; }).catch(() => {});
        }

        const statusEl = document.getElementById('scan-status');
        statusEl.style.display = 'block';
        statusEl.style.color = 'var(--coffee-medium)';
        statusEl.textContent = '⏳ Memproses kehadiran...';

        fetch('{{ route("karyawan.absensi.scan-qr") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ qr_token: decodedText })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.success) {
                statusEl.style.color = '#27ae60';
                statusEl.textContent = '✅ ' + data.message;
                showToast(data.message, 'success');
                setTimeout(() => window.location.reload(), 2000);
            } else {
                statusEl.style.color = '#e74c3c';
                statusEl.textContent = '❌ ' + (data.message || 'Gagal memproses');
                showToast(data.message || 'Terjadi kesalahan', 'error');
                // Allow rescanning after 3 seconds
                setTimeout(() => {
                    if (!modal.classList.contains('active')) return;
                    statusEl.style.display = 'none';
                    openQrScanner();
                }, 3000);
            }
        })
        .catch(err => {
            showToast('Gagal menghubungi server', 'error');
            closeQrScanner();
        });
    }

    function onScanError(err) {
        // Just ignore errors during scanning (e.g. no QR in frame)
    }

    // Modal behavior
    document.getElementById('qrModal').addEventListener('click', function(e) {
        if (e.target === this) closeQrScanner();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('qrModal').classList.contains('active')) {
            closeQrScanner();
        }
    });

</script>
@endpush

