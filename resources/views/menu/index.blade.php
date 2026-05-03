@extends('layouts.main')

@section('title', 'Menu')

@section('content')
<section class="section">
<div class="section-inner">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1 class="section-title">Menu Kami</h1>
            <div class="divider"></div>
        </div>
        <a href="{{ route('cart.index') }}" class="btn btn-gold">
            🛒 Keranjang
            @if(isset($cartCount) && $cartCount > 0)
                <span style="background:rgba(26,10,0,.2);border-radius:12px;padding:.1rem .5rem;font-size:.75rem;">{{ $cartCount }}</span>
            @endif
        </a>
    </div>

    <!-- Category Filter -->
    <div style="display:flex;gap:.75rem;overflow-x:auto;padding-bottom:1rem;margin-bottom:2rem;scrollbar-width:none;-ms-overflow-style:none;" class="category-scroll">
        <a href="{{ route('menu.index') }}" class="btn {{ !$activeCategory ? 'btn-primary' : 'btn-outline' }} btn-sm" style="white-space:nowrap;padding:.5rem 1.25rem;">Semua</a>
        @foreach($categories as $cat)
            <a href="{{ route('menu.index') }}?kategori={{ $cat->slug }}"
               class="btn {{ $activeCategory === $cat->slug ? 'btn-primary' : 'btn-outline' }} btn-sm" style="white-space:nowrap;padding:.5rem 1.25rem;">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
    <style>.category-scroll::-webkit-scrollbar { display: none; }</style>

    @if($menus->isEmpty())
        <div style="text-align:center;padding:4rem;color:var(--text-muted);">
            <div style="font-size:3rem;margin-bottom:1rem;">😕</div>
            <p>Menu tidak ditemukan di kategori ini.</p>
        </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;">
        @foreach($menus as $menu)

        @php
            $displayName = $menu->name;
            $displayDesc = Str::limit($menu->description, 70);
            $displayCategory = $menu->category->name ?? '';

            $imgSrc = $menu->image_url;
            $jpgPath = 'assets/img/menu/' . $displayName . '.jpg';
            $jpegPath = 'assets/img/menu/' . $displayName . '.jpeg';
            
            if (file_exists(public_path($jpegPath))) {
                $imgSrc = asset($jpegPath);
            } elseif (file_exists(public_path($jpgPath))) {
                $imgSrc = asset($jpgPath);
            }
        @endphp
        <div class="card" style="display:flex;flex-direction:column;border-radius:15px;overflow:hidden;border:none;box-shadow:0 4px 15px rgba(0,0,0,0.05);">
            <div style="height:180px;background:#fdfcfb;position:relative;overflow:hidden;">
                <img src="{{ $imgSrc }}" alt="{{ $displayName }}" style="width:100%;height:100%;object-fit:cover;">
                <span style="position:absolute;top:.75rem;right:.75rem;background:rgba(255,255,255,0.9);font-size:.65rem;padding:.3rem .8rem;border-radius:20px;color:var(--coffee-main);font-weight:700;letter-spacing:0.5px;box-shadow:0 2px 5px rgba(0,0,0,0.05);">{{ strtoupper($displayCategory) }}</span>
            </div>
            <div style="padding:1.5rem;flex:1;display:flex;flex-direction:column;">
                <h3 style="font-size:1.1rem;margin-bottom:.5rem;color:var(--coffee-dark);font-family:'Inter',sans-serif;font-weight:700;">{{ $displayName }}</h3>
                <p style="font-size:.85rem;color:var(--text-muted);line-height:1.6;flex:1;margin-bottom:1.5rem;">{{ $displayDesc }}</p>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:1.25rem;border-top:1px solid #f5f0eb;">
                    <span style="font-size:1.2rem;font-weight:800;color:var(--coffee-dark);">{{ $menu->formatted_price ?? 'Rp ' . number_format($menu->price, 0, ',', '.') }}</span>
                     <div style="display:flex;gap:.4rem;">
                        <a href="{{ route('menu.show', $menu->slug) }}" class="btn btn-outline btn-sm" style="border-radius:20px;padding:.4rem .7rem;font-size:.7rem;">Detail</a>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                            <button type="submit" class="btn btn-gold btn-sm" style="border-radius:20px;padding:.4rem .7rem;font-weight:700;font-size:.7rem;">+ Tambah</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="pagination-wrapper">
        {{ $menus->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>
</section>
@endsection
