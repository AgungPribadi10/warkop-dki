@extends('layouts.main')

@section('title', 'Pesanan #'.$order->order_code)

@push('styles')
<script type="text/javascript"
  src="{{ config('midtrans.snap_url') }}"
  data-client-key="{{ config('midtrans.client_key') }}"></script>
@endpush

@section('content')
<section class="section">
<div class="section-inner" style="max-width:750px;">

    <!-- Status Header -->
    @if($order->status === 'paid')
    <div style="text-align:center;margin-bottom:2rem;">
        <div style="width:72px;height:72px;background:linear-gradient(135deg,#2d7a4f,#4eca7d);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.75rem;margin:0 auto 1rem;">✅</div>
        <h1 style="font-size:1.75rem;color:#155724;">Pesanan Berhasil Dibayar!</h1>
        <p style="color:var(--text-muted);">Terima kasih, pesanan Anda sedang diproses.</p>
    </div>
    @elseif($order->status === 'cancelled')
    <div style="text-align:center;margin-bottom:2rem;">
        <div style="width:72px;height:72px;background:#c0392b;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.75rem;margin:0 auto 1rem;">❌</div>
        <h1 style="font-size:1.75rem;color:#721c24;">Pesanan Dibatalkan</h1>
    </div>
    @else
    <div style="text-align:center;margin-bottom:2rem;">
        <div style="width:72px;height:72px;background:linear-gradient(135deg,var(--coffee-main),var(--coffee-light));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.75rem;margin:0 auto 1rem;">🧾</div>
        <h1 style="font-size:1.75rem;">Detail Pesanan</h1>
        <p style="color:var(--text-muted);">Silakan selesaikan pembayaran untuk memfinalisasi pesanan.</p>
    </div>
    @endif

    <!-- Order Card -->
    <div style="background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 4px 20px rgba(26,10,0,.08);">
        <!-- Header -->
        <div style="background:linear-gradient(135deg,var(--coffee-dark),var(--coffee-deep));padding:1.5rem 2rem;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="color:rgba(255,255,255,.5);font-size:.7rem;letter-spacing:1.5px;text-transform:uppercase;">Kode Pesanan</div>
                <div style="font-size:1.3rem;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;">{{ $order->order_code }}</div>
            </div>
            <span class="badge {{ $order->status_badge_class }}" style="font-size:.8rem;">{{ $order->status_label }}</span>
        </div>

        <div style="padding:2rem;">
            <!-- Customer Info -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.5rem;border-bottom:1px solid #f0ebe5;">
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:.2rem;">Nama</div>
                    <div style="font-weight:600;">{{ $order->customer_name }}</div>
                </div>
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:.2rem;">Telepon</div>
                    <div style="font-weight:600;">{{ $order->customer_phone }}</div>
                </div>
                <div>

                </div>
                @if($order->reservation)
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:.2rem;">Reservasi Meja</div>
                    <div style="font-weight:600;">Meja {{ $order->reservation->meja->number }} • {{ $order->reservation->date->format('d/m/Y') }} {{ $order->reservation->time }}</div>
                </div>
                @endif
            </div>

            <!-- Order Items -->
            <h3 style="font-size:.9rem;font-weight:700;margin-bottom:1rem;font-family:'Inter',sans-serif;">🍽️ Daftar Pesanan</h3>
            @foreach($order->orderItems as $item)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:.65rem 0;border-bottom:1px solid #f5f0eb;">
                <div>
                    <div style="font-size:.9rem;font-weight:500;">{{ $item->menu_name }}</div>
                    <div style="font-size:.8rem;color:var(--text-muted);">{{ $item->formatted_price }} × {{ $item->quantity }}</div>
                </div>
                <div style="font-weight:600;font-size:.9rem;">{{ $item->formatted_subtotal }}</div>
            </div>
            @endforeach

            <!-- Total -->
            <div style="margin-top:1.25rem;padding:1.25rem;background:var(--coffee-warm);border-radius:10px;">
                @if($order->tax > 0)
                <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:.5rem;">
                    <span style="color:var(--text-muted);">Subtotal</span>
                    <span>{{ $order->formatted_subtotal }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:.75rem;">
                    <span style="color:var(--text-muted);">Tax</span>
                    <span>{{ $order->formatted_tax }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;font-size:1.15rem;font-weight:700;">
                    <span>Total Pembayaran</span>
                    <span style="color:var(--coffee-main);">{{ $order->formatted_total }}</span>
                </div>
            </div>

            <!-- Payment Status -->
            @if($order->payment)
            <div style="margin-top:1.25rem;padding:1.25rem;border:2px solid {{ $order->payment->payment_status === 'paid' ? '#c3e6cb' : '#ffeeba' }};border-radius:10px;background:{{ $order->payment->payment_status === 'paid' ? '#d4edda' : '#fff3cd' }};">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <div style="font-size:.75rem;margin-bottom:.2rem;color:var(--text-muted);">Metode Pembayaran</div>
                        <div style="font-weight:600;">{{ $order->payment->method_label }}</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:.75rem;margin-bottom:.2rem;color:var(--text-muted);">Status</div>
                        <span class="badge {{ $order->payment->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                            {{ $order->payment->status_label }}
                        </span>
                    </div>
                </div>
                @if($order->payment->paid_at)
                <div style="font-size:.8rem;color:var(--text-muted);margin-top:.75rem;">Dibayar pada: {{ $order->payment->paid_at->format('d/m/Y H:i') }}</div>
                @endif
            </div>
            @endif

            <!-- Actions -->
            <div style="display:flex;flex-direction:column;gap:.75rem;margin-top:1.5rem;">
                @if($order->payment && $order->payment->payment_status === 'pending')
                    @if(isset($snapToken))
                        <button id="pay-button" class="btn btn-gold btn-full btn-lg">💳 Bayar Sekarang — {{ $order->formatted_total }}</button>
                    @else
                        <div class="alert alert-error">
                            ⚠️ Gagal memuat metode pembayaran Midtrans. Silakan muat ulang halaman atau hubungi admin.
                        </div>
                    @endif
                @endif
                @if($order->status === 'paid')
                <a href="{{ $order->whatsapp_link }}" target="_blank" class="btn btn-primary btn-full">💬 Konfirmasi via WhatsApp</a>
                @endif
                <a href="{{ route('home') }}" class="btn btn-outline btn-full">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
</section>
@endsection

@if(isset($snapToken))
@push('scripts')
<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    
    // Fungsi untuk memicu popup
    function triggerSnap() {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) { window.location.reload(); },
            onPending: function(result) { window.location.reload(); },
            onError: function(result) { alert("Pembayaran gagal!"); },
            onClose: function() { console.log('Popup ditutup'); }
        });
    }

    // Pemicu otomatis saat halaman dimuat
    window.onload = function() {
        triggerSnap();
    };

    // Pemicu saat tombol diklik (fallback)
    payButton.addEventListener('click', function () {
        triggerSnap();
    });
</script>
@endpush
@endif
