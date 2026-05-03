@extends('layouts.main')

@section('title', $menu->name)

@section('content')
<section class="section">
<div class="section-inner" style="max-width:900px;">
    <a href="{{ route('menu.index') }}" style="color:var(--coffee-main);text-decoration:none;font-size:.875rem;display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1.5rem;">← Kembali ke Menu</a>

    <div style="background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 4px 20px rgba(26,10,0,.1);display:grid;grid-template-columns:1fr 1fr;min-height:400px;">
        <div style="background:#fdfcfb;display:flex;align-items:center;justify-content:center;overflow:hidden;">
            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div style="padding:2.5rem;display:flex;flex-direction:column;">
            <span style="font-size:.75rem;color:var(--coffee-light);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:.75rem;">{{ $menu->category->name }}</span>
            <h1 style="font-size:2rem;margin-bottom:1rem;">{{ $menu->name }}</h1>
            <p style="color:var(--text-muted);line-height:1.7;margin-bottom:1.5rem;flex:1;">{{ $menu->description }}</p>
            <div style="font-size:2rem;font-weight:700;color:var(--coffee-main);margin-bottom:2rem;">{{ $menu->formatted_price }}</div>

            <form action="{{ route('cart.add') }}" method="POST" style="display:flex;gap:1rem;align-items:center;">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                <div style="display:flex;align-items:center;border:2px solid #e8ddd5;border-radius:8px;overflow:hidden;">
                    <button type="button" onclick="adjustQty(-1)" style="padding:.5rem 1rem;background:none;border:none;cursor:pointer;font-size:1.1rem;">−</button>
                    <input type="number" name="quantity" id="qty" value="1" min="1" max="20" style="width:50px;text-align:center;border:none;font-size:.9rem;padding:.5rem 0;">
                    <button type="button" onclick="adjustQty(1)" style="padding:.5rem 1rem;background:none;border:none;cursor:pointer;font-size:1.1rem;">+</button>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="flex:1;">🛒 Tambah ke Keranjang</button>
            </form>

            <div style="margin-top:1rem;text-align:center;">
                <a href="{{ route('cart.index') }}" style="font-size:.85rem;color:var(--text-muted);text-decoration:none;">Lihat keranjang →</a>
            </div>
        </div>
    </div>

    @if($related->count())
    <div style="margin-top:3rem;">
        <h2 style="font-size:1.3rem;margin-bottom:1.5rem;">Menu Lainnya</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem;">
            @foreach($related as $item)
            <a href="{{ route('menu.show', $item->slug) }}" style="text-decoration:none;" class="card">
                <div style="height:120px;background:#fdfcfb;overflow:hidden;">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div style="padding:1rem;">
                    <div style="font-size:.9rem;font-weight:600;color:var(--text-primary);margin-bottom:.25rem;">{{ $item->name }}</div>
                    <div style="font-size:.9rem;color:var(--coffee-main);font-weight:700;">{{ $item->formatted_price }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
</section>
@endsection

@push('scripts')
<script>
    function adjustQty(delta) {
        const el = document.getElementById('qty');
        const val = Math.max(1, Math.min(20, parseInt(el.value) + delta));
        el.value = val;
    }
</script>
@endpush
