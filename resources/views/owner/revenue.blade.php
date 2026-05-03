@extends('layouts.admin')

@section('title', 'Laporan Revenue')
@section('page-title', 'Revenue Analytics')

@push('styles')
<style>
    .rev-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    .rev-card {
        background: #fff;
        border-radius: 24px;
        padding: 1.75rem;
        box-shadow: 0 10px 30px rgba(26, 10, 0, 0.04);
        border: 1px solid #f0ebe5;
        transition: all 0.3s ease;
        position: relative;
    }
    .rev-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(212, 168, 67, 0.12); border-color: var(--gold); }
    
    .rc-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
    }
    
    .rc-value { font-size: 1.6rem; font-weight: 800; color: #1a0a00; line-height: 1.2; font-family: 'Poppins', sans-serif; }
    .rc-label { font-size: 0.75rem; color: #8c7365; margin-top: 0.25rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
    
    .rc-footer {
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid #fcfaf8;
        font-size: 0.72rem;
        font-weight: 600;
        color: #8c7365;
    }

    .rev-card.highlight {
        background: linear-gradient(135deg, #1a0a00, #3d200b);
        border: none;
        color: #fff;
    }
    .rev-card.highlight .rc-value { color: var(--gold); }
    .rev-card.highlight .rc-label { color: rgba(255,255,255,0.6); }
    .rev-card.highlight .rc-footer { border-color: rgba(255,255,255,0.05); color: rgba(255,255,255,0.4); }

    .chart-container {
        background: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(26, 10, 0, 0.04);
        border: 1px solid #f0ebe5;
        margin-bottom: 2.5rem;
    }
</style>
@endpush

@section('content')

<!-- Report Header -->
<div style="background: #fff; border-radius: 20px; padding: 1.25rem 2rem; margin-bottom: 2.5rem; border: 1px solid #f0ebe5; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <div style="background: rgba(212,168,67,0.1); color: var(--gold); padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.75rem; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase;">
            <i data-lucide="bar-chart-3" style="width: 14px; vertical-align: middle; margin-right: 4px;"></i> Laporan Finansial
        </div>
        <p style="font-size: 0.85rem; color: #8c7365; font-weight: 500;">Data penjualan dihitung berdasarkan pesanan dengan status <span style="color: #2ecc71; font-weight: 700;">"LUNAS"</span>.</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <button onclick="window.print()" class="btn" style="background: #f5f0eb; color: var(--coffee); padding: 0.5rem 1.25rem; font-size: 0.8rem; border-radius: 10px;">
            <i data-lucide="printer" style="width: 16px;"></i> Cetak Laporan
        </button>
    </div>
</div>

{{-- Revenue Cards --}}
<div class="rev-grid">
    <div class="rev-card highlight">
        <div class="rc-icon-box" style="background: rgba(212,168,67,0.2); color: var(--gold);">
            <i data-lucide="banknote" style="width: 24px;"></i>
        </div>
        <div class="rc-value">Rp {{ number_format($stats['all_time'], 0, ',', '.') }}</div>
        <div class="rc-label">Total Revenue (All-time)</div>
        <div class="rc-footer">Akumulasi seluruh transaksi lunas</div>
    </div>

    <div class="rev-card">
        <div class="rc-icon-box" style="background: rgba(52, 152, 219, 0.1); color: #3498db;">
            <i data-lucide="calendar-days" style="width: 24px;"></i>
        </div>
        <div class="rc-value">Rp {{ number_format($stats['this_month'], 0, ',', '.') }}</div>
        <div class="rc-label">Revenue Bulan Ini</div>
        <div class="rc-footer">
            <span style="color: var(--coffee);">{{ $stats['month_count'] }} Transaksi</span> · Lalu: Rp {{ number_format($stats['last_month'], 0, ',', '.') }}
        </div>
    </div>

    <div class="rev-card">
        <div class="rc-icon-box" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
            <i data-lucide="sun" style="width: 24px;"></i>
        </div>
        <div class="rc-value">Rp {{ number_format($stats['today'], 0, ',', '.') }}</div>
        <div class="rc-label">Revenue Hari Ini</div>
        <div class="rc-footer">
            <span style="color: #2ecc71;">{{ $stats['today_count'] }} Transaksi masuk</span>
        </div>
    </div>

    <div class="rev-card">
        <div class="rc-icon-box" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">
            <i data-lucide="x-circle" style="width: 24px;"></i>
        </div>
        <div class="rc-value">{{ $stats['cancelled'] }}</div>
        <div class="rc-label">Dibatalkan (Bulan Ini)</div>
        <div class="rc-footer">Potensi pendapatan yang hilang</div>
    </div>
</div>

{{-- 30-day Revenue Chart --}}
<div class="chart-container">
    <div style="margin-bottom: 2rem;">
        <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); font-size: 1.15rem; display: flex; align-items: center; gap: 0.75rem;">
            <i data-lucide="trending-up" style="width: 20px; color: var(--gold);"></i>
            Tren Pendapatan & Pesanan
        </h3>
        <p style="font-size: 0.8rem; color: #8c7365;">Visualisasi data harian dalam 30 hari terakhir</p>
    </div>
    <canvas id="revenueChart" height="100"></canvas>
</div>

{{-- Top Menus --}}
<div class="table-wrapper" style="border-radius: 24px;">
    <div style="padding: 1.5rem 2rem; border-bottom: 1px solid #f0ebe5; display: flex; align-items: center; gap: 0.75rem; background: #fdfaf7;">
        <i data-lucide="award" style="width: 20px; color: var(--gold);"></i>
        <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); font-size: 1.1rem; margin: 0;">Top 5 Menu Paling Laris (Bulan Ini)</h3>
    </div>
    <table style="width: 100%;">
        <thead>
            <tr>
                <th style="padding: 1.25rem 2rem; width: 80px;">PERINGKAT</th>
                <th style="padding: 1.25rem 2rem;">NAMA MENU</th>
                <th style="padding: 1.25rem 2rem; text-align: center;">VOLUME TERJUAL</th>
                <th style="padding: 1.25rem 2rem; text-align: right;">TOTAL PENDAPATAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topMenus as $i => $item)
            <tr>
                <td style="padding: 1.25rem 2rem; text-align: center;">
                    <div style="width: 32px; height: 32px; background: {{ $i == 0 ? '#d4a843' : ($i == 1 ? '#bdc3c7' : ($i == 2 ? '#cd7f32' : '#f5f0eb')) }}; color: {{ $i < 3 ? '#fff' : '#8c7365' }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem;">
                        {{ $i + 1 }}
                    </div>
                </td>
                <td style="padding: 1.25rem 2rem; font-weight: 700; color: var(--coffee);">{{ $item->menu->name ?? 'Menu Dihapus' }}</td>
                <td style="padding: 1.25rem 2rem; text-align: center; font-weight: 700; color: #8c7365;">{{ $item->total_qty }}x <span style="font-weight: 400; font-size: 0.75rem;">Terjual</span></td>
                <td style="padding: 1.25rem 2rem; text-align: right; font-weight: 800; color: #1a0a00; font-size: 1rem;">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 4rem; color: #8c7365; opacity: 0.5;">
                    <i data-lucide="info" style="width: 48px; height: 48px; margin-bottom: 1rem;"></i>
                    <p>Belum ada data penjualan menu yang tercatat bulan ini.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chart['labels']) !!},
        datasets: [
            {
                label: 'Revenue',
                data: {!! json_encode($chart['revenue']) !!},
                backgroundColor: 'rgba(212,168,67,0.8)',
                hoverBackgroundColor: '#d4a843',
                borderRadius: 5,
                yAxisID: 'y',
            },
            {
                label: 'Pesanan',
                data: {!! json_encode($chart['orders']) !!},
                type: 'line',
                borderColor: '#6b3a1f',
                borderWidth: 2,
                pointRadius: 0,
                pointHoverRadius: 6,
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(107,58,31,0.05)',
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
                    callback: v => 'Rp ' + v.toLocaleString('id-ID')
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
                ticks: { color: '#8c7365', font: { size: 10 } }
            }
        }
    }
});
</script>
@endpush
