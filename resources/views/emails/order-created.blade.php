<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifikasi Order - Warkop DKI 93</title>
<style>
    body { margin:0; padding:0; background:#f5f0eb; font-family:'Helvetica Neue',Arial,sans-serif; }
    .wrapper { max-width:600px; margin:0 auto; padding:2rem 1rem; }
    .card { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.08); }
    .header { background:linear-gradient(135deg,#1a0a00,#3d1a0a); padding:2rem; text-align:center; }
    .header h1 { color:#fff; margin:0 0 .25rem; font-size:1.5rem; }
    .header p { color:rgba(255,255,255,.6); margin:0; font-size:.9rem; }
    .badge-gold { display:inline-block; background:#d4a843; color:#1a0a00; padding:.3rem 1rem; border-radius:20px; font-size:.8rem; font-weight:700; margin-top:.75rem; }
    .body { padding:2rem; }
    .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1.5rem; }
    .info-item .label { font-size:.72rem; text-transform:uppercase; letter-spacing:1px; color:#7a6052; margin-bottom:.25rem; }
    .info-item .value { font-size:.95rem; font-weight:600; color:#1a0a00; }
    table.items { width:100%; border-collapse:collapse; margin-bottom:1.5rem; }
    table.items th { background:#f5f0eb; padding:.6rem 1rem; font-size:.75rem; font-weight:700; text-align:left; color:#6b3a1f; }
    table.items td { padding:.65rem 1rem; border-top:1px solid #f0ebe5; font-size:.875rem; }
    .total-row { background:#f5f0eb; font-weight:700; font-size:1rem; }
    .badge { display:inline-block; padding:.25rem .75rem; border-radius:20px; font-size:.72rem; font-weight:600; }
    .badge-success { background:#d4edda; color:#155724; }
    .badge-warning { background:#fff3cd; color:#856404; }
    .footer { text-align:center; padding:1.5rem; background:#f5f0eb; }
    .footer p { font-size:.78rem; color:#7a6052; margin:0 0 .25rem; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <!-- Header -->
        <div class="header">
            <h1>☕ Warkop DKI 93</h1>
            <p>Notifikasi Order Baru</p>
            <div class="badge-gold">{{ $order->order_code }}</div>
        </div>

        <!-- Body -->
        <div class="body">
            <p style="color:#6b3a1f;margin-bottom:1.5rem;">
                Halo Kasir! Ada pesanan baru yang masuk dan pembayarannya telah <strong>berhasil</strong>.
            </p>

            <!-- Customer Info -->
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem;color:#1a0a00;border-bottom:2px solid #f0ebe5;padding-bottom:.5rem;">👤 Informasi Pelanggan</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Nama</div>
                    <div class="value">{{ $order->customer_name }}</div>
                </div>
                <div class="info-item">
                    <div class="label">No. HP</div>
                    <div class="value">{{ $order->customer_phone }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Email</div>
                    <div class="value">{{ $order->customer_email }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Tanggal Order</div>
                    <div class="value">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>

            @if($order->reservation)
            <div style="background:#fff8f0;border-left:4px solid #d4a843;border-radius:4px;padding:.875rem 1.25rem;margin-bottom:1.5rem;">
                <div style="font-size:.75rem;font-weight:700;color:#d4a843;margin-bottom:.35rem;">📅 RESERVASI MEJA</div>
                <div style="font-size:.9rem;color:#1a0a00;">
                    Meja <strong>{{ $order->reservation->table->number }}</strong>
                    ({{ ucfirst($order->reservation->table->location) }}) •
                    {{ $order->reservation->date->format('d/m/Y') }} •
                    {{ $order->reservation->time }} WIB •
                    {{ $order->reservation->people_count }} orang
                </div>
            </div>
            @endif

            <!-- Items -->
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem;color:#1a0a00;border-bottom:2px solid #f0ebe5;padding-bottom:.5rem;">🍽️ Daftar Pesanan</h2>
            <table class="items">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th style="text-align:center;">Qty</th>
                        <th style="text-align:right;">Harga</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->menu_name }}</td>
                        <td style="text-align:center;">{{ $item->quantity }}</td>
                        <td style="text-align:right;">{{ $item->formatted_price }}</td>
                        <td style="text-align:right;font-weight:600;">{{ $item->formatted_subtotal }}</td>
                    </tr>
                    @endforeach
                    @if($order->tax > 0)
                    <tr>
                        <td colspan="3" style="text-align:right;color:#7a6052;">Pajak</td>
                        <td style="text-align:right;">{{ $order->formatted_tax }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td colspan="3" style="text-align:right;">TOTAL</td>
                        <td style="text-align:right;color:#6b3a1f;">{{ $order->formatted_total }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- Payment -->
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem;color:#1a0a00;border-bottom:2px solid #f0ebe5;padding-bottom:.5rem;">💳 Pembayaran</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Metode</div>
                    <div class="value">{{ $order->payment?->method_label ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Status</div>
                    <div><span class="badge badge-success">✅ Berhasil</span></div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Warkop DKI 93</strong> — Admin Panel:</p>
            <p><a href="{{ url('/admin') }}" style="color:#6b3a1f;">{{ url('/admin') }}</a></p>
            <p style="margin-top:.75rem;">Email ini dikirim otomatis. Harap jangan membalas.</p>
        </div>
    </div>
</div>
</body>
</html>
