@extends('layouts.admin')

@section('title', 'Mulai Absensi')
@section('page-title', 'Mulai Absensi QR')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="stat-card" style="text-align: center; padding: 4rem 2rem;">
        <div style="margin-bottom: 2rem;">
            <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); margin-bottom: 0.5rem;">
                Scan QR Untuk Absensi
            </h2>
            <p style="color: #8c7365; font-size: 0.95rem;">
                Minta karyawan mengarahkan kamera scanner ke QR Code di bawah ini.
            </p>
        </div>

        <div id="qr-display-container" style="display: flex; flex-direction: column; align-items: center; gap: 2rem;">
            <div id="qr-placeholder" style="background: #fff; padding: 2rem; border-radius: 24px; box-shadow: 0 20px 50px rgba(107,58,31,0.15); border: 2px solid #f5f0eb; position: relative;">
                <div id="qr-code-img">
                    <div style="width: 250px; height: 250px; display: flex; align-items: center; justify-content: center; background: #fafafa; border-radius: 12px;">
                        <i data-lucide="loader-2" class="animate-spin" style="width: 40px; height: 40px; color: var(--gold);"></i>
                    </div>
                </div>
                
                {{-- Progress Bar for Refresh --}}
                <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 4px; background: #f0ebe5; border-radius: 0 0 24px 24px; overflow: hidden;">
                    <div id="refresh-progress" style="height: 100%; width: 100%; background: var(--gold); transition: width 1s linear;"></div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 0.75rem; background: #fffaf5; padding: 0.75rem 1.5rem; border-radius: 50px; border: 1px solid rgba(212,168,67,0.2);">
                <div id="refresh-timer" style="font-weight: 700; color: var(--coffee); font-variant-numeric: tabular-nums;">
                    30s
                </div>
                <div style="width: 1px; height: 16px; background: #d4a843; opacity: 0.3;"></div>
                <span style="font-size: 0.85rem; color: #8c7365; font-weight: 600;">QR akan diperbarui otomatis untuk keamanan</span>
            </div>
        </div>

        <div style="margin-top: 4rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; text-align: left;">
            <div style="padding: 1.5rem; background: #fff; border-radius: 16px; border-left: 4px solid #27ae60;">
                <h4 style="color: #27ae60; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i data-lucide="check-circle" style="width: 18px;"></i> Keamanan Aktif
                </h4>
                <p style="font-size: 0.8rem; color: #7a6052;">Token diperbarui setiap 30 detik. Karyawan tidak dapat menggunakan foto QR yang sudah kedaluwarsa.</p>
            </div>
            <div style="padding: 1.5rem; background: #fff; border-radius: 16px; border-left: 4px solid var(--gold);">
                <h4 style="color: var(--gold); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i data-lucide="shield-check" style="width: 18px;"></i> Anti Titip Absen
                </h4>
                <p style="font-size: 0.8rem; color: #7a6052;">Sistem mencocokkan waktu server secara presisi. Memastikan absensi dilakukan secara fisik di outlet.</p>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin {
        animation: spin 2s linear infinite;
    }
</style>

@push('scripts')
<script>
    let timeLeft = 30;
    let refreshInterval = null;

    function fetchNewToken() {
        const qrContainer = document.getElementById('qr-code-img');
        
        fetch('{{ route("admin.absensi.token") }}')
            .then(res => {
                if (!res.ok) throw new Error('Server error: ' + res.status);
                return res.json();
            })
            .then(data => {
                if (!data.token) throw new Error('Token not found in response');
                
                // Using QuickChart.io as a robust alternative
                const qrUrl = `https://quickchart.io/qr?text=${encodeURIComponent(data.token)}&size=250&margin=1`;
                
                const img = new Image();
                img.onload = function() {
                    qrContainer.innerHTML = '';
                    qrContainer.appendChild(img);
                    img.style.display = 'block';
                    img.style.borderRadius = '12px';
                };
                img.onerror = function() {
                    qrContainer.innerHTML = '<div style="color:#e74c3c; font-size:0.8rem;">Gagal memuat gambar QR.<br>Cek koneksi internet.</div>';
                };
                img.src = qrUrl;
                img.width = 250;
                img.height = 250;
                
                timeLeft = data.expires_in;
                updateUI();
            })
            .catch(err => {
                console.error("Gagal memuat token:", err);
                qrContainer.innerHTML = `<div style="color:#e74c3c; font-size:0.8rem;">Gagal memproses token:<br>${err.message}</div>`;
            });
    }

    function updateUI() {
        const timerEl = document.getElementById('refresh-timer');
        const progressEl = document.getElementById('refresh-progress');
        
        timerEl.textContent = `${timeLeft}s`;
        
        // Update progress bar percentage (timeLeft / 30 * 100)
        const percentage = (timeLeft / 30) * 100;
        progressEl.style.width = `${percentage}%`;
        
        if (timeLeft <= 5) {
            progressEl.style.background = '#e74c3c';
            timerEl.style.color = '#e74c3c';
        } else {
            progressEl.style.background = 'var(--gold)';
            timerEl.style.color = 'var(--coffee)';
        }
    }

    function startTimer() {
        if (refreshInterval) clearInterval(refreshInterval);
        
        refreshInterval = setInterval(() => {
            timeLeft--;
            if (timeLeft < 0) {
                fetchNewToken();
            } else {
                updateUI();
            }
        }, 1000);
    }

    // Initial load
    fetchNewToken();
    startTimer();
</script>
@endpush
@endsection
