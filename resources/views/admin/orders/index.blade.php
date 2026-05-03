@extends('layouts.admin')

@section('title', 'Manajemen Order')
@section('page-title', 'Manajemen Order')

@section('content')
<!-- Professional Filter Bar -->
<div class="stat-card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <form action="{{ route('admin.orders.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #8c7365; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Cari Pesanan</label>
            <div style="position: relative;">
                <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; color: #8c7365;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode / Nama / HP..." 
                       style="width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-size: 0.85rem;">
            </div>
        </div>
        
        <div class="form-group" style="margin-bottom: 0;">
            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #8c7365; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Status Pesanan</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 1.5px solid #e5e0da; border-radius: 10px; font-size: 0.85rem; background: #fff;">
                <option value="">Semua Status</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex: 2; padding: 0.75rem;">
                <i data-lucide="filter" style="width: 16px;"></i> Filter Data
            </button>
            <a href="{{ route('admin.orders.index') }}" class="btn" style="flex: 1; padding: 0.75rem; background: #f5f0eb; color: var(--coffee);">
                <i data-lucide="rotate-ccw" style="width: 16px;"></i>
            </a>
        </div>
    </form>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Kode Order</th>
                <th>Pelanggan</th>
                <th>Total Transaksi</th>
                <th>Metode Bayar</th>
                <th>Status Order</th>
                <th>Status Bayar</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>
                    <div style="font-family: monospace; font-weight: 700; color: var(--coffee); background: #fdfaf7; padding: 0.35rem 0.65rem; border-radius: 6px; border: 1px solid #f0ebe5; display: inline-block;">
                        {{ $order->order_code }}
                    </div>
                    <div style="font-size: 0.7rem; color: #8c7365; margin-top: 0.3rem;">
                        {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                    </div>
                </td>
                <td>
                    <div style="font-weight: 700; color: var(--coffee);">{{ $order->customer_name }}</div>
                    <div style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.75rem; color: #8c7365; margin-top: 0.2rem;">
                        <i data-lucide="phone" style="width: 12px;"></i> {{ $order->customer_phone }}
                    </div>
                </td>
                <td>
                    <div style="font-weight: 800; color: var(--coffee); font-size: 1rem;">{{ $order->formatted_total }}</div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: var(--coffee);">
                        @if($order->payment?->payment_method === 'qris')
                            <i data-lucide="qr-code" style="width: 16px; color: #3498db;"></i>
                        @elseif($order->payment?->payment_method === 'cash')
                            <i data-lucide="banknote" style="width: 16px; color: #2ecc71;"></i>
                        @else
                            <i data-lucide="credit-card" style="width: 16px; color: #e67e22;"></i>
                        @endif
                        {{ $order->payment?->method_label ?? '-' }}
                    </div>
                </td>
                <td>
                    <span class="badge {{ $order->status_badge_class }}" style="padding: 0.5rem 0.8rem; border-radius: 50px;">
                        {{ $order->status_label }}
                    </span>
                </td>
                <td>
                    @if($order->payment)
                        @php
                            $pStatus = $order->payment->payment_status;
                            $pClass = $pStatus === 'paid' ? 'badge-success' : ($pStatus === 'failed' ? 'badge-danger' : 'badge-warning');
                            $pLabel = $order->payment->status_label;
                        @endphp
                        <div style="display: flex; align-items: center; gap: 0.4rem;">
                            <span style="display: block; width: 8px; height: 8px; border-radius: 50%; background: {{ $pStatus === 'paid' ? '#2ecc71' : ($pStatus === 'failed' ? '#e74c3c' : '#f1c40f') }};"></span>
                            <span style="font-weight: 700; font-size: 0.8rem; color: var(--coffee);">{{ $pLabel }}</span>
                        </div>
                    @else
                        <span style="color: #8c7365; font-size: 0.8rem;">-</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #3498db;" title="Lihat Detail Transaksi">
                            <i data-lucide="receipt" style="width: 16px;"></i>
                        </a>
                        <a href="{{ $order->whatsapp_link }}" target="_blank" class="btn" style="background: #fff; border: 1px solid #e5e0da; padding: 0.5rem; color: #2ecc71;" title="Hubungi Pelanggan">
                            <i data-lucide="message-circle" style="width: 16px;"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 5rem; color: #8c7365;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; opacity: 0.5;">
                        <i data-lucide="shopping-cart" style="width: 48px; height: 48px;"></i>
                        <p>Tidak ada data pesanan yang ditemukan.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 2rem;">
    {{ $orders->links() }}
</div>
@endsection
