@extends('layouts.main')

@section('title', 'Pembayaran')

@section('content')
<section class="section">
<div class="section-inner" style="max-width:950px;">
    <h1 class="section-title">Pembayaran</h1>
    <div class="divider"></div>
    <p class="section-subtitle">Lengkapi detail Anda untuk menyelesaikan pesanan.</p>

    <div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;">
        <!-- Form -->
        <div>
            <div style="background:#fff;border-radius:16px;padding:2rem;box-shadow:0 2px 12px rgba(26,10,0,.07);margin-bottom:1.5rem;">
                <h3 style="font-size:1rem;font-weight:700;color:var(--coffee-dark);margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:2px solid var(--coffee-cream);">📋 Informasi Pelanggan</h3>
                <form action="{{ route('order.store') }}" method="POST" id="checkoutForm">
                    @csrf
                    @if($reservationId)
                        <input type="hidden" name="reservation_id" value="{{ $reservationId }}">
                    @endif

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">Nama Lengkap <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="customer_name" class="form-control {{ $errors->has('customer_name') ? 'is-invalid' : '' }}" value="{{ old('customer_name', $reservation ? $reservation->name : '') }}" placeholder="Nama Anda" required {{ $reservation ? 'readonly style=background:#f9f7f5;' : '' }}>
                            @error('customer_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">Nomor Telepon <span style="color:var(--danger);">*</span></label>
                            <input type="tel" name="customer_phone" class="form-control {{ $errors->has('customer_phone') ? 'is-invalid' : '' }}" value="{{ old('customer_phone', $reservation ? $reservation->phone : '') }}" placeholder="08xxxxxxxxxx" required {{ $reservation ? 'readonly style=background:#f9f7f5;' : '' }}>
                            @error('customer_phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="form-group" style="margin-top:1.25rem;">
                        <label class="form-label">Alamat Email <span style="color:var(--danger);">*</span></label>
                        <input type="email" name="customer_email" class="form-control {{ $errors->has('customer_email') ? 'is-invalid' : '' }}" value="{{ old('customer_email', $reservation ? $reservation->email : '') }}" placeholder="email@anda.com" required {{ $reservation ? 'readonly style=background:#f9f7f5;' : '' }}>
                        @error('customer_email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <h3 style="font-size:1rem;font-weight:700;margin:1.5rem 0 1.25rem;padding-bottom:.75rem;border-bottom:2px solid var(--coffee-cream);font-family:'Inter',sans-serif;">💳 Metode Pembayaran</h3>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.75rem;">
                        @foreach($paymentMethods as $key => $label)
                        <label style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method') === $key ? 'checked' : ($loop->first ? 'checked' : '') }} style="display:none;" class="pay-radio">
                            <div class="pay-card" style="border:2px solid #e8ddd5;border-radius:10px;padding:1rem;text-align:center;transition:all .2s;">
                                <div style="font-size:1.5rem;margin-bottom:.4rem;">{{ $key === 'qris' ? '📱' : ($key === 'bank_transfer' ? '🏦' : '💵') }}</div>
                                <div style="font-size:.8rem;font-weight:600;">{{ $label }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('payment_method') <span class="invalid-feedback" style="display:block;margin-top:.5rem;">{{ $message }}</span> @enderror

                    <div class="form-group" style="margin-top:1.25rem;">
                        <label class="form-label">Catatan Pesanan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Kurangi gula, tanpa es, dll.">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:1rem;">🚀 Buat Pesanan Sekarang</button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div>
            <div style="background:#fff;border-radius:20px;padding:1.75rem;box-shadow:0 4px 20px rgba(26,10,0,.08);position:sticky;top:80px;">
                <h3 style="font-size:1.1rem;margin-bottom:1.5rem;font-weight:700;">Ringkasan Pesanan</h3>
                @foreach($items as $item)
                <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:.6rem;gap:.5rem;">
                    <span style="color:var(--text-muted);">{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                    <span style="font-weight:500;white-space:nowrap;">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                </div>
                @endforeach
                <div style="border-top:1px solid #f0ebe5;margin:.75rem 0;padding-top:.75rem;">
                    <div style="display:flex;justify-content:space-between;font-size:.875rem;color:var(--text-muted);margin-bottom:.4rem;">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($tax > 0)
                    <div style="display:flex;justify-content:space-between;font-size:.875rem;color:var(--text-muted);margin-bottom:.4rem;">
                        <span>Pajak</span>
                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div style="border-top:2px solid #f0ebe5;margin:1rem 0;padding-top:1rem;display:flex;justify-content:space-between;font-size:1.2rem;font-weight:800;color:var(--coffee-dark);">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div style="font-size:.75rem;color:var(--text-muted);text-align:center;margin-top:1rem;">
                    Dengan mengeklik tombol, Anda menyetujui syarat dan ketentuan kami.
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.pay-radio').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.pay-card').forEach(c => {
            c.style.borderColor = '#e8ddd5';
            c.style.background = '#fff';
        });
        const card = radio.closest('label').querySelector('.pay-card');
        if (radio.checked) {
            card.style.borderColor = 'var(--coffee-light)';
            card.style.background = 'var(--coffee-cream)';
        }
    });
    if (radio.checked) {
        const card = radio.closest('label').querySelector('.pay-card');
        card.style.borderColor = 'var(--coffee-light)';
        card.style.background = 'var(--coffee-cream)';
    }
});
</script>
@endpush
