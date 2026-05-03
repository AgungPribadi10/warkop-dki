@extends('layouts.main')

@section('title', 'Keranjang Belanja')

@section('content')
@push('styles')
<style>
    .cart-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 1.5rem;
        align-items: start;
    }
    .cart-item {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f5f0eb;
    }
    .cart-item-info {
        flex: 1;
        min-width: 0;
    }
    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .cart-summary-card {
        background: #fff;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(26,10,0,.08);
        position: sticky;
        top: 80px;
    }

    @media (max-width: 991px) {
        .cart-grid {
            grid-template-columns: 1fr;
        }
        .cart-summary-card {
            position: static;
            margin-top: 1rem;
        }
    }

    @media (max-width: 600px) {
        .cart-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
            padding: 1.5rem;
        }
        .cart-item-img {
            width: 100% !important;
            height: 180px !important;
        }
        .cart-item-actions {
            width: 100%;
            justify-content: space-between;
            border-top: 1px solid #f9f7f5;
            padding-top: 1rem;
        }
        .cart-item-info {
            width: 100%;
        }
    }
</style>
@endpush
<section class="section">
<div class="section-inner" style="max-width:900px;">
    <h1 class="section-title">Keranjang Belanja</h1>
    <div class="divider"></div>

    @if(empty($items))
        <div style="text-align:center;padding:5rem 2rem;background:#fff;border-radius:16px;box-shadow:0 2px 12px rgba(26,10,0,.06);">
            <div style="font-size:4rem;margin-bottom:1rem;">🛒</div>
            <h2 style="font-size:1.3rem;margin-bottom:.75rem;font-family:'Inter',sans-serif;">Keranjang Anda Kosong</h2>
            <p style="color:var(--text-muted);margin-bottom:2rem;">Sepertinya Anda belum menambahkan menu apa pun. Jelajahi menu lezat kami!</p>
            <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">Jelajahi Menu</a>
        </div>
    @else
    <div class="cart-grid">
        <!-- Items -->
        <div>
            <div style="background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 4px 20px rgba(26,10,0,.08);">
                @foreach($items as $menuId => $item)
                <div class="cart-item" id="item-{{ $menuId }}">
                    <div class="cart-item-img" style="width:80px;height:80px;background:#fdfcfb;border-radius:12px;overflow:hidden;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div class="cart-item-info">
                        <div style="font-weight:700;font-size:1rem;margin-bottom:.2rem;color:var(--coffee-dark);">{{ $item['name'] }}</div>
                        <div style="font-size:.9rem;color:var(--coffee-main);font-weight:600;">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                    </div>
                    <div class="cart-item-actions">
                        <form action="{{ route('cart.update') }}" method="POST" class="qty-form">
                            @csrf @method('PATCH')
                            <input type="hidden" name="menu_id" value="{{ $menuId }}">
                            <div style="display:flex;align-items:center;border:2px solid #e8ddd5;border-radius:10px;overflow:hidden;background:#fff;">
                                <button type="button" onclick="changeQty(this, -1)" style="padding:.5rem .8rem;background:none;border:none;cursor:pointer;font-size:1.1rem;color:var(--coffee-main);">−</button>
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="20" style="width:45px;text-align:center;border:none;font-size:.9rem;font-weight:700;color:var(--coffee-dark);" onchange="this.form.submit()">
                                <button type="button" onclick="changeQty(this, 1)" style="padding:.5rem .8rem;background:none;border:none;cursor:pointer;font-size:1.1rem;color:var(--coffee-main);">+</button>
                            </div>
                        </form>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <span style="font-weight:800;font-size:1.05rem;min-width:100px;text-align:right;color:var(--coffee-dark);">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            <form action="{{ route('cart.remove', $menuId) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:none;border:none;cursor:pointer;color:#e74c3c;font-size:1.25rem;padding:.25rem;transition:transform .2s;" title="Hapus" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">✕</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div style="margin-top:1rem;">
                <a href="{{ route('menu.index') }}" style="font-size:.875rem;color:var(--coffee-main);text-decoration:none;">← Tambah menu lain</a>
            </div>
        </div>

        <!-- Summary -->
        <div>
            <div class="cart-summary-card">
                <h3 style="font-size:1.1rem;margin-bottom:1.5rem;font-weight:700;">Ringkasan Pesanan</h3>
                @foreach($items as $item)
                <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:.6rem;color:var(--text-muted);">
                    <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                    <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                </div>
                @endforeach
                <div style="border-top:2px solid #f0ebe5;margin:1rem 0;padding-top:1rem;"></div>
                <div style="display:flex;justify-content:space-between;font-size:1.25rem;font-weight:800;color:var(--coffee-dark);">
                    <span>Total</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('reservation.create') }}" class="btn btn-primary btn-full btn-lg" style="margin-top:1.5rem;">Lanjut ke Reservasi Meja →</a>
            </div>
        </div>
    </div>
    @endif
</div>
</section>
@endsection

@push('scripts')
<script>
function changeQty(btn, delta) {
    const form = btn.closest('.qty-form');
    const input = form.querySelector('input[name="quantity"]');
    const newVal = Math.max(0, Math.min(20, parseInt(input.value) + delta));
    input.value = newVal;
    form.submit();
}
</script>
@endpush
