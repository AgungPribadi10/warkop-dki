@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<a href="{{ route('admin.orders.index') }}" class="btn" style="background: #f5f0eb; color: var(--coffee); padding: 0.6rem 1.2rem; margin-bottom: 2rem; border-radius: 10px;">
    <i data-lucide="arrow-left" style="width: 16px;"></i> Kembali ke Daftar
</a>

<div style="display: grid; grid-template-columns: 1fr 340px; gap: 2rem; align-items: start;">
    <!-- Main Info -->
    <div>
        <!-- Order Header -->
        <div class="stat-card" style="padding: 2.5rem; border-radius: 24px; margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #f0ebe5;">
                <div>
                    <div style="font-size: 0.75rem; color: #8c7365; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Ringkasan Transaksi</div>
                    <h2 style="font-family: 'Poppins', sans-serif; font-weight: 800; color: var(--coffee); font-size: 1.75rem; display: flex; align-items: center; gap: 1rem;">
                        {{ $order->order_code }}
                        <span style="font-size: 0.8rem; background: #fdfaf7; color: #8c7365; padding: 0.35rem 0.75rem; border-radius: 8px; border: 1px solid #f0ebe5; font-family: monospace;">#ORD</span>
                    </h2>
                    <div style="font-size: 0.85rem; color: #8c7365; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i data-lucide="calendar" style="width: 14px;"></i>
                        {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </div>
                </div>
                <span class="badge {{ $order->status_badge_class }}" style="padding: 0.6rem 1.2rem; border-radius: 50px; font-size: 0.85rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    {{ $order->status_label }}
                </span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="user" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Pelanggan</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $order->customer_name }}</div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="phone" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Nomor Telepon</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $order->customer_phone }}</div>
                        </div>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @if($order->reservation)
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="armchair" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Reservasi Terkait</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">
                                Meja {{ $order->reservation->meja?->number ?? '-' }} — {{ $order->reservation->reservation_code }}
                            </div>
                        </div>
                    </div>
                    @endif
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: #fdfaf7; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--gold); border: 1px solid #f0ebe5;">
                            <i data-lucide="mail" style="width: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700;">Email</div>
                            <div style="font-weight: 700; color: var(--coffee); font-size: 1rem;">{{ $order->customer_email ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="stat-card" style="padding: 2.5rem; border-radius: 24px;">
            <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="shopping-bag" style="width: 20px; color: var(--gold);"></i>
                Item Pesanan
            </h3>
            <div class="table-wrapper" style="box-shadow: none; border-radius: 12px;">
                <table style="width: 100%;">
                    <thead>
                        <tr style="background: #fdfaf7;">
                            <th style="padding: 1rem; font-size: 0.75rem; color: #8c7365;">Menu</th>
                            <th style="padding: 1rem; font-size: 0.75rem; color: #8c7365; text-align: center;">Qty</th>
                            <th style="padding: 1rem; font-size: 0.75rem; color: #8c7365; text-align: right;">Harga</th>
                            <th style="padding: 1rem; font-size: 0.75rem; color: #8c7365; text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td style="padding: 1rem; font-weight: 600; color: var(--coffee);">{{ $item->menu_name }}</td>
                            <td style="padding: 1rem; text-align: center; font-weight: 700; color: #8c7365;">{{ $item->quantity }}</td>
                            <td style="padding: 1rem; text-align: right; color: #8c7365;">{{ $item->formatted_price }}</td>
                            <td style="padding: 1rem; text-align: right; font-weight: 800; color: var(--coffee);">{{ $item->formatted_subtotal }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: #fdfaf7;">
                            <td colspan="3" style="padding: 1.25rem; text-align: right; font-weight: 700; color: #8c7365;">GRAND TOTAL</td>
                            <td style="padding: 1.25rem; text-align: right; font-weight: 900; color: var(--coffee); font-size: 1.25rem;">{{ $order->formatted_total }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar Actions -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        @if($order->payment)
        <div class="stat-card" style="padding: 2rem; border-radius: 24px;">
            <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--coffee); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="credit-card" style="width: 20px; color: var(--gold);"></i>
                Status Pembayaran
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                <div>
                    <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700; margin-bottom: 0.4rem;">Metode Bayar</div>
                    <div style="font-weight: 700; color: var(--coffee); display: flex; align-items: center; gap: 0.5rem;">
                        @if($order->payment->payment_method === 'qris')
                            <i data-lucide="qr-code" style="width: 16px; color: #3498db;"></i>
                        @elseif($order->payment->payment_method === 'cash')
                            <i data-lucide="banknote" style="width: 16px; color: #2ecc71;"></i>
                        @else
                            <i data-lucide="credit-card" style="width: 16px; color: #e67e22;"></i>
                        @endif
                        {{ $order->payment->method_label }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700; margin-bottom: 0.4rem;">Status</div>
                    <span class="badge {{ $order->payment->payment_status === 'paid' ? 'badge-success' : ($order->payment->payment_status === 'failed' ? 'badge-danger' : 'badge-warning') }}" style="padding: 0.4rem 1rem; border-radius: 50px;">
                        {{ $order->payment->status_label }}
                    </span>
                </div>

                @if($order->payment->paid_at)
                <div>
                    <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700; margin-bottom: 0.4rem;">Waktu Bayar</div>
                    <div style="font-weight: 600; font-size: 0.85rem; color: var(--coffee);">
                        {{ $order->payment->paid_at->translatedFormat('d M Y, H:i') }} WIB
                    </div>
                </div>
                @endif

                <div style="padding-top: 1.25rem; border-top: 1px solid #f0ebe5;">
                    <div style="font-size: 0.7rem; color: #8c7365; text-transform: uppercase; font-weight: 700; margin-bottom: 0.4rem;">Total Tagihan</div>
                    <div style="font-weight: 900; color: var(--coffee); font-size: 1.5rem;">{{ $order->payment->formatted_amount }}</div>
                </div>
            </div>
        </div>
        @endif

        <div class="stat-card" style="padding: 1.5rem; border-radius: 20px;">
            <a href="{{ 'https://wa.me/'.$order->customer_phone }}" target="_blank" class="btn" style="width: 100%; padding: 0.85rem; background: #2ecc71; color: #fff; font-size: 0.85rem;">
                <i data-lucide="message-circle" style="width: 18px;"></i> Chat WhatsApp Pelanggan
            </a>
            <button onclick="window.print()" class="btn" style="width: 100%; padding: 0.85rem; background: #f5f0eb; color: var(--coffee); margin-top: 0.75rem; font-size: 0.85rem;">
                <i data-lucide="printer" style="width: 18px;"></i> Cetak Struk Pesanan
            </button>
        </div>
    </div>
</div>
@endsection
