@extends('layouts.admin')

@section('title', 'Owner Dashboard')
@section('page-title', 'Business Analytics')

@push('styles')
<style>
    .owner-stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    .owner-card {
        background: #fff;
        border-radius: 24px;
        padding: 1.75rem;
        box-shadow: 0 10px 30px rgba(26, 10, 0, 0.04);
        border: 1px solid #f0ebe5;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .owner-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(212, 168, 67, 0.12); border-color: var(--gold); }
    
    .oc-icon-box {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
    }
    
    .oc-value { font-size: 1.75rem; font-weight: 800; color: #1a0a00; line-height: 1.2; font-family: 'Poppins', sans-serif; }
    .oc-label { font-size: 0.8rem; color: #8c7365; margin-top: 0.25rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
    
    .oc-trend {
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid #fcfaf8;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #8c7365;
    }

    .chart-container {
        background: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(26, 10, 0, 0.04);
        border: 1px solid #f0ebe5;
        margin-bottom: 2.5rem;
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
</style>
@endpush

@section('content')

<!-- Welcome Section -->
<div style="background: linear-gradient(135deg, #1a0a00, #3d200b); border-radius: 24px; padding: 2.5rem; margin-bottom: 2.5rem; position: relative; overflow: hidden; color: #fff;">
    <div style="position: relative; z-index: 2;">
        <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(212,168,67,0.2); border: 1px solid rgba(212,168,67,0.3); padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.7rem; font-weight: 700; color: #f0c96a; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.1em;">
            <i data-lucide="crown" style="width: 14px;"></i> Owner Dashboard
        </div>
        <h2 style="font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 2rem; margin-bottom: 0.5rem;">Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p style="opacity: 0.7; font-size: 0.95rem; max-width: 600px;">Pantau performa bisnis Warkop DKI 93 Anda secara real-time melalui analisis data terintegrasi.</p>
    </div>
    <div style="position: absolute; right: -20px; bottom: -20px; opacity: 0.1; transform: rotate(-15deg);">
        <i data-lucide="bar-chart-3" style="width: 200px; height: 200px;"></i>
    </div>
</div>

{{-- Stat Cards --}}
<div class="owner-stat-grid">
    <div class="owner-card">
        <div class="oc-icon-box" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
            <i data-lucide="banknote" style="width: 28px;"></i>
        </div>
        <div class="oc-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        <div class="oc-label">Total Pendapatan</div>
        <div class="oc-trend">
            <i data-lucide="calendar" style="width: 14px;"></i>
            <span>Hari ini: <strong style="color: #2ecc71;">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</strong></span>
        </div>
    </div>

    <div class="owner-card">
        <div class="oc-icon-box" style="background: rgba(52, 152, 219, 0.1); color: #3498db;">
            <i data-lucide="calendar-check" style="width: 28px;"></i>
        </div>
        <div class="oc-value">{{ $stats['total_reservations'] }}</div>
        <div class="oc-label">Total Reservasi</div>
        <div class="oc-trend">
            <i data-lucide="users" style="width: 14px;"></i>
            <span>Hari ini: <strong style="color: #3498db;">{{ $stats['today_reservations'] }} Reservasi</strong></span>
        </div>
    </div>

    <div class="owner-card">
        <div class="oc-icon-box" style="background: rgba(230, 126, 34, 0.1); color: #e67e22;">
            <i data-lucide="shopping-cart" style="width: 28px;"></i>
        </div>
        <div class="oc-value">{{ $stats['total_orders'] }}</div>
        <div class="oc-label">Total Pesanan</div>
        <div class="oc-trend">
            <i data-lucide="clock" style="width: 14px;"></i>
            <span>Menunggu: <strong style="color: #e67e22;">{{ $stats['pending_orders'] }} Pesanan</strong></span>
        </div>
    </div>

    <div class="owner-card">
        <div class="oc-icon-box" style="background: rgba(155, 89, 182, 0.1); color: #9b59b6;">
            <i data-lucide="users" style="width: 28px;"></i>
        </div>
        <div class="oc-value">{{ $stats['total_staff'] }}</div>
        <div class="oc-label">Total Karyawan</div>
        <div class="oc-trend">
            <i data-lucide="activity" style="width: 14px;"></i>
            <span>Admin & Karyawan Aktif</span>
        </div>
    </div>
</div>

{{-- Revenue Chart --}}
<div class="chart-container">
    <div class="chart-header">
        <div>
            <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); font-size: 1.15rem;">Grafik Performa Mingguan</h3>
            <p style="font-size: 0.8rem; color: #8c7365;">Revenue dan volume pesanan 7 hari terakhir</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="width: 12px; height: 12px; background: #d4a843; border-radius: 3px;"></span>
                <span style="font-size: 0.75rem; font-weight: 600; color: #8c7365;">Revenue</span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="width: 12px; height: 12px; background: #6b3a1f; border-radius: 50%;"></span>
                <span style="font-size: 0.75rem; font-weight: 600; color: #8c7365;">Pesanan</span>
            </div>
        </div>
    </div>
    <canvas id="ownerChart" height="100"></canvas>
</div>

<div style="display: grid; grid-template-columns: 1fr; gap: 2.5rem;">
    {{-- Recent Orders Table --}}
    <div class="table-wrapper" style="border-radius: 24px;">
        <div style="padding: 1.5rem 2rem; border-bottom: 1px solid #f0ebe5; display: flex; justify-content: space-between; align-items: center; background: #fdfaf7;">
            <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="history" style="width: 20px; color: var(--gold);"></i>
                Transaksi Terbaru
            </h3>
            <a href="{{ route('admin.orders.index') }}" style="font-size: 0.8rem; font-weight: 700; color: var(--gold); text-decoration: none;">Lihat Semua →</a>
        </div>
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th style="padding: 1.25rem 2rem;">KODE ORDER</th>
                    <th style="padding: 1.25rem 2rem;">PELANGGAN</th>
                    <th style="padding: 1.25rem 2rem;">TOTAL</th>
                    <th style="padding: 1.25rem 2rem;">STATUS</th>
                    <th style="padding: 1.25rem 2rem; text-align: right;">WAKTU</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td style="padding: 1.25rem 2rem;">
                        <span style="font-family: monospace; font-weight: 700; color: var(--coffee); background: #fdfaf7; padding: 0.35rem 0.65rem; border-radius: 6px; border: 1px solid #f0ebe5;">
                            {{ $order->order_code ?? $order->id }}
                        </span>
                    </td>
                    <td style="padding: 1.25rem 2rem; font-weight: 600; color: var(--coffee);">{{ $order->customer_name }}</td>
                    <td style="padding: 1.25rem 2rem; font-weight: 800; color: var(--coffee);">{{ $order->formatted_total }}</td>
                    <td style="padding: 1.25rem 2rem;">
                        <span class="badge {{ $order->status_badge_class }}" style="padding: 0.4rem 1rem; border-radius: 50px;">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td style="padding: 1.25rem 2rem; text-align: right; color: #8c7365; font-size: 0.85rem;">{{ $order->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 4rem; color: #8c7365; opacity: 0.5;">
                        <i data-lucide="package-open" style="width: 48px; height: 48px; margin-bottom: 1rem;"></i>
                        <p>Belum ada transaksi terekam.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
const ctx = document.getElementById('ownerChart').getContext('2d');
const gradientRevenue = ctx.createLinearGradient(0, 0, 0, 400);
gradientRevenue.addColorStop(0, 'rgba(212, 168, 67, 0.4)');
gradientRevenue.addColorStop(1, 'rgba(212, 168, 67, 0.0)');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartData['labels']) !!},
        datasets: [
            {
                label: 'Revenue',
                data: {!! json_encode($chartData['revenue']) !!},
                backgroundColor: 'rgba(212,168,67,0.8)',
                hoverBackgroundColor: '#d4a843',
                borderRadius: 8,
                barThickness: 30,
                yAxisID: 'y',
            },
            {
                label: 'Pesanan',
                data: {!! json_encode($chartData['orders']) !!},
                type: 'line',
                borderColor: '#6b3a1f',
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#6b3a1f',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                tension: 0.4,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1a0a00',
                titleFont: { size: 14, family: 'Poppins' },
                bodyFont: { size: 13 },
                padding: 12,
                cornerRadius: 10,
                displayColors: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f0ebe5' },
                ticks: { 
                    color: '#8c7365',
                    callback: value => 'Rp ' + value.toLocaleString('id-ID')
                }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                grid: { display: false },
                ticks: { color: '#6b3a1f' }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#8c7365', font: { weight: '600' } }
            }
        }
    }
});
</script>
@endpush
