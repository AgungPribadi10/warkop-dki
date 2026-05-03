@extends('layouts.main')

@section('title', 'Reservasi Berhasil')

@section('styles')
<style>
    @media print {
        .navbar, footer, .no-print { display: none !important; }
        body { background: white !important; }
        .section { padding: 0 !important; background: none !important; }
        .section-inner { max-width: 100% !important; }
        div[style*="box-shadow"] { box-shadow: none !important; border: 1px solid #eee !important; }
        /* Sembunyikan overlay saat print */
        div[style*="rgba(26,10,0,0.8)"] { display: none !important; }
    }
</style>
@endsection

@section('content')
<section class="section" style="background: url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1920&auto=format&fit=crop') center/cover fixed no-repeat; position: relative; padding: 6rem 0; min-height: calc(100vh - 100px); display: flex; align-items: center;">
    <!-- Overlay Transparan -->
    <div style="position: absolute; inset: 0; background: rgba(26,10,0,0.8); z-index: 0;"></div>
    
    <div class="section-inner" style="max-width:640px;text-align:center; position: relative; z-index: 1; width: 100%;">

    <div style="background:#fff;border-radius:20px;padding:3rem 2.5rem;box-shadow:0 4px 20px rgba(26,10,0,.08);">
        <!-- Success Icon -->
        <div style="width:80px;height:80px;background:linear-gradient(135deg,#2d7a4f,#4eca7d);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;margin:0 auto 1.5rem;">✅</div>
        <h1 style="font-size:1.75rem;margin-bottom:.75rem;color:#155724;">Reservasi Berhasil!</h1>
        <p style="color:var(--text-muted);margin-bottom:2rem;">Terima kasih, <strong>{{ $reservation->name }}</strong>! Reservasi Anda telah berhasil kami terima.</p>

        <!-- Reservation Card -->
        <div style="background:linear-gradient(135deg,var(--coffee-dark),var(--coffee-deep));border-radius:16px;padding:2rem;text-align:left;margin-bottom:2rem;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1.5rem;">
                <div>
                    <div style="color:rgba(255,255,255,.5);font-size:.7rem;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:.25rem;">Kode Reservasi</div>
                    <div style="font-size:1.25rem;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;letter-spacing:1px;">{{ $reservation->reservation_code }}</div>
                </div>
                <span class="badge badge-warning">{{ $reservation->status_label }}</span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                @foreach([
                    ['icon'=>'🪑','label'=>'Meja','value'=>'Meja '.($reservation->meja?->number ?? '-').' ('.ucfirst($reservation->meja?->location ?? '-').')'],
                    ['icon'=>'📅','label'=>'Tanggal','value'=>$reservation->date->format('d/m/Y')],
                    ['icon'=>'⏰','label'=>'Waktu','value'=>$reservation->time.' - '.$reservation->end_time],
                    ['icon'=>'👥','label'=>'Jumlah Orang','value'=>$reservation->people_count.' orang'],
                ] as $info)
                <div>
                    <div style="color:rgba(255,255,255,.45);font-size:.72rem;margin-bottom:.25rem;">{{ $info['icon'] }} {{ $info['label'] }}</div>
                    <div style="color:#fff;font-size:.9rem;font-weight:500;">{{ $info['value'] }}</div>
                </div>
                @endforeach
            </div>
            @if($reservation->notes)
            <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid rgba(255,255,255,.1);">
                <div style="color:rgba(255,255,255,.45);font-size:.72rem;margin-bottom:.25rem;">📝 Catatan</div>
                <div style="color:rgba(255,255,255,.8);font-size:.875rem;">{{ $reservation->notes }}</div>
            </div>
            @endif
        </div>

        <!-- CTA Buttons -->
        <div style="display:flex;flex-direction:column;gap:.75rem;" class="no-print">
            @if(isset($cartCount) && $cartCount > 0)
                <a href="{{ route('checkout') }}" class="btn btn-primary btn-full btn-lg" style="font-size: 1.1rem; padding: 1rem;">Lanjut ke Pembayaran →</a>
            @endif
            <button onclick="window.print()" class="btn btn-outline btn-full btn-lg">🖨️ Cetak / Simpan Bukti</button>
            <a href="{{ $reservation->whatsapp_link }}" target="_blank" class="btn btn-gold btn-full btn-lg">💬 Konfirmasi via WhatsApp</a>
            @if(!isset($cartCount) || $cartCount == 0)
                <a href="{{ route('menu.index') }}" class="btn btn-primary btn-full">🍽️ Pesan Menu Sekarang</a>
            @endif
            <a href="{{ route('home') }}" class="btn btn-outline btn-full">← Kembali</a>
        </div>

        <p style="font-size:.8rem;color:var(--text-muted);margin-top:1.5rem;line-height:1.6;">
            Detail reservasi juga telah dikirim ke <strong>{{ $reservation->email }}</strong>.<br>
            Mohon tiba tepat waktu. Reservasi dapat dibatalkan otomatis jika tidak hadir dalam 15 menit dari jam booking.
        </p>
    </div>
</div>
</section>
@endsection
