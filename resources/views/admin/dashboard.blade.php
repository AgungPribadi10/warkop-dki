@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stat-grid">
    <div class="stat-card" style="border-left: 4px solid var(--gold);">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p class="stat-label">Reservasi Hari Ini</p>
                <h3 class="stat-value">{{ $stats['today_reservations'] }}</h3>
            </div>
            <div style="background: rgba(212,168,67,0.1); color: var(--gold); padding: 0.75rem; border-radius: 12px;">
                <i data-lucide="calendar-check" style="width: 20px; height: 20px;"></i>
            </div>
        </div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #e67e22;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p class="stat-label">Pesanan Menunggu</p>
                <h3 class="stat-value">{{ $stats['pending_orders'] }}</h3>
            </div>
            <div style="background: rgba(230,126,34,0.1); color: #e67e22; padding: 0.75rem; border-radius: 12px;">
                <i data-lucide="clock" style="width: 20px; height: 20px;"></i>
            </div>
        </div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #3498db;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p class="stat-label">Pesanan Hari Ini</p>
                <h3 class="stat-value">{{ $stats['today_orders'] }}</h3>
            </div>
            <div style="background: rgba(52,152,219,0.1); color: #3498db; padding: 0.75rem; border-radius: 12px;">
                <i data-lucide="shopping-bag" style="width: 20px; height: 20px;"></i>
            </div>
        </div>
    </div>
    <div class="stat-card" style="border-left: 4px solid #2ecc71;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <p class="stat-label">Pendapatan Hari Ini</p>
                <h3 class="stat-value">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</h3>
            </div>
            <div style="background: rgba(46,204,113,0.1); color: #2ecc71; padding: 0.75rem; border-radius: 12px;">
                <i data-lucide="banknote" style="width: 20px; height: 20px;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div style="margin-top: 2rem;">
    <div class="stat-card" style="padding: 1.5rem; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: rgba(107,58,31,0.05); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--coffee);">
                    <i data-lucide="bar-chart-3" style="width: 20px;"></i>
                </div>
                <h3 style="font-weight: 700; color: #1a0a00; font-family: 'Poppins', sans-serif;">Statistik Pesanan Mingguan</h3>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #8c7365;">
                    <span style="display: block; width: 10px; height: 10px; background: var(--gold); border-radius: 2px;"></span>
                    <span>Volume Pesanan</span>
                </div>
                <span style="font-size: 0.75rem; color: #7a6052; background: #f8f5f2; padding: 0.35rem 1rem; border-radius: 50px; font-weight: 600;">7 Hari Terakhir</span>
            </div>
        </div>
        <div style="height: 300px; width: 100%;">
            <canvas id="orderChart"></canvas>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
    <!-- Recent Orders Table -->
    <div class="stat-card" style="padding: 0; overflow: hidden;">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid #f0ebe5; background: #fcfaf8;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="receipt" style="width: 18px; color: var(--coffee);"></i>
                <h3 style="font-weight: 700; color: #1a0a00;">Pesanan Terbaru</h3>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.4rem 1rem; font-size: 0.75rem; color: var(--coffee);">Lihat Semua</a>
        </div>
        <div class="table-wrapper" style="box-shadow: none; border: none; border-radius: 0;">
            <table style="font-size: 0.85rem;">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td style="font-weight: 700; color: var(--coffee);">{{ $order->order_code }}</td>
                            <td>{{ $order->customer_name ?? 'Guest' }}</td>
                            <td style="font-weight: 700;">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                @if($order->status === 'paid')
                                    <span class="badge" style="background: #d4edda; color: #155724;">Sudah Bayar</span>
                                @else
                                    <span class="badge" style="background: #fff3cd; color: #856404;">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 3rem; color: #8c7365;">Belum ada pesanan hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upcoming Reservations Table -->
    <div class="stat-card" style="padding: 0; overflow: hidden;">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid #f0ebe5; background: #fcfaf8;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="calendar-days" style="width: 18px; color: var(--coffee);"></i>
                <h3 style="font-weight: 700; color: #1a0a00;">Reservasi Mendatang</h3>
            </div>
            <a href="{{ route('admin.reservations.index') }}" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.4rem 1rem; font-size: 0.75rem; color: var(--coffee);">Lihat Semua</a>
        </div>
        <div class="table-wrapper" style="box-shadow: none; border: none; border-radius: 0;">
            <table style="font-size: 0.85rem;">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Waktu</th>
                        <th>Meja</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($upcomingReservations as $reservation)
                        <tr>
                            <td style="font-weight: 600;">{{ $reservation->name }}</td>
                            <td>
                                <div style="font-weight: 600; color: var(--coffee);">{{ \Carbon\Carbon::parse($reservation->date)->translatedFormat('d M') }}</div>
                                <div style="font-size: 0.75rem; opacity: 0.6;">{{ substr($reservation->time, 0, 5) }}</div>
                            </td>
                            <td><span style="background: #f5f0eb; padding: 0.2rem 0.6rem; border-radius: 6px; font-weight: 700;">{{ $reservation->meja->number }}</span></td>
                            <td>
                                @if($reservation->status === 'confirmed')
                                    <span class="badge badge-success">Dikonfirmasi</span>
                                @elseif($reservation->status === 'cancelled')
                                    <span class="badge badge-danger">Dibatalkan</span>
                                @else
                                    <span class="badge badge-warning">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 3rem; color: #8c7365;">Tidak ada reservasi mendatang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Lucide
        lucide.createIcons();

        // Order Chart
        const ctxOrder = document.getElementById('orderChart').getContext('2d');
        const gradient = ctxOrder.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(212, 168, 67, 0.2)');
        gradient.addColorStop(1, 'rgba(212, 168, 67, 0)');

        new Chart(ctxOrder, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['labels']) !!},
                datasets: [{
                    label: 'Pesanan',
                    data: {!! json_encode($chartData['orders']) !!},
                    borderColor: '#d4a843',
                    backgroundColor: gradient,
                    borderWidth: 4,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#d4a843',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: '#d4a843',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f0600',
                        titleFont: { family: 'Poppins', size: 13 },
                        bodyFont: { family: 'Inter', size: 12 },
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ` ${context.parsed.y} Pesanan`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { family: 'Inter', size: 11 },
                            color: '#8c7365'
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.04)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Inter', size: 11 },
                            color: '#8c7365'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

    });
</script>
@endpush
