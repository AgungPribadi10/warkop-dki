@extends('layouts.main')

@section('title', 'Beranda')
@section('description', 'Warkop DKI 93 - Tempat kopi favorit Anda sejak 1993. Pesan meja dan menu favorit Anda secara online.')

@push('styles')
<style>
    /* Hero Image Override */
    .hero-section {
        position: relative;
        min-height: 95vh;
        display: flex;
        align-items: center;
        background: url('{{ asset("assets/img/hero/BG.jpeg") }}') center/cover fixed no-repeat;
    }
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(26,10,0,0.85) 0%, rgba(26,10,0,0.6) 50%, rgba(26,10,0,0.85) 100%);
        z-index: 0;
    }
    
    /* Improved Cards */
    .menu-card {
        background: rgba(30, 16, 9, 0.7);
        border: 1px solid rgba(212,168,67,0.15);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        position: relative;
        backdrop-filter: blur(10px);
    }
    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(212,168,67,0.15);
        border-color: rgba(212,168,67,0.4);
    }
    .menu-img {
        width: 100%;
        height: 240px;
        object-fit: cover;
        background-color: #140a05;
        transition: transform 0.3s ease;
    }
    .menu-card:hover .menu-img {
        transform: scale(1.05);
    }
    .menu-img-wrapper {
        overflow: hidden;
        position: relative;
    }
    .badge-bestseller {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: linear-gradient(135deg, var(--danger), #e74c3c);
        color: #fff;
        padding: 0.35rem 0.85rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: 0 4px 10px rgba(192,57,43,0.3);
        z-index: 10;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* Flow Connectors */
    .flow-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        position: relative;
    }
    @media(min-width: 769px) {
        .flow-grid::before {
            content: '';
            position: absolute;
            top: 48px;
            left: 15%;
            right: 15%;
            height: 2px;
            background: dashed 2px var(--gold);
            opacity: 0.5;
            z-index: 0;
        }
    }
    .flow-item {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 2rem 1.5rem;
        background: rgba(30, 16, 9, 0.6);
        border: 1px solid rgba(212,168,67,0.1);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        transition: transform 0.3s;
        backdrop-filter: blur(10px);
    }
    .flow-item:hover {
        transform: translateY(-5px);
    }
    .flow-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--coffee-dark), var(--coffee-main));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem;
        color: var(--gold);
        box-shadow: 0 8px 20px rgba(107,58,31,0.3);
        border: 4px solid #fff;
    }

    /* Testimonials */
    .review-card {
        background: rgba(30, 16, 9, 0.6);
        border: 1px solid rgba(212,168,67,0.1);
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        backdrop-filter: blur(10px);
    }
    .stars {
        color: var(--gold);
        font-size: 1.1rem;
        letter-spacing: 2px;
        margin-bottom: 1rem;
    }

    /* CTA Section */
    .cta-section {
        background: url('{{ asset("assets/img/hero/BG.jpeg") }}') center/cover fixed;
        position: relative;
        padding: 6rem 1.5rem;
        text-align: center;
    }
    .cta-overlay {
        position: absolute;
        inset: 0;
        background: rgba(26,10,0,0.9);
    }
    .cta-content {
        position: relative;
        z-index: 1;
        max-width: 700px;
        margin: 0 auto;
    }
    
    @media(max-width: 768px) {
        .flow-grid { grid-template-columns: 1fr; }
        .hero-section { min-height: 80vh; }
    }
    /* Entrance Slide from Right */
    @keyframes revealRight {
        0% { opacity: 0; transform: translateX(100px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    .reveal-right { animation: revealRight 3.5s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }
    
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(1deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    .floating-img {
        animation: float 6s ease-in-out infinite;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        transition: all 0.4s ease;
    }
    .floating-img:hover { transform: scale(1.02); box-shadow: 0 30px 60px rgba(0,0,0,0.4); }

    /* New Card Floating Animation */
    @keyframes floatingCard {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    .card-animate {
        animation: floatingCard 4s ease-in-out infinite;
        border: 1px solid rgba(212,168,67,0.3);
    }
    .card-animate:nth-child(1) { animation-delay: 0.1s; }
    .card-animate:nth-child(2) { animation-delay: 0.3s; }
    .card-animate:nth-child(3) { animation-delay: 0.5s; }
    .card-animate:nth-child(4) { animation-delay: 0.2s; }
    .card-animate:nth-child(5) { animation-delay: 0.4s; }
    .card-animate:nth-child(6) { animation-delay: 0.6s; }

    .signature-tag {
        position: absolute;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, rgba(240, 201, 106, 0.95), rgba(212, 168, 67, 0.95));
        color: var(--coffee-dark);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        z-index: 10;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25), inset 0 1px 1px rgba(255,255,255,0.6);
        border: 1px solid rgba(255,255,255,0.3);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        text-shadow: 0 1px 1px rgba(255,255,255,0.3);
    }
    
    .hero-flex { display: flex; align-items: center; gap: 4rem; justify-content: space-between; }
    .hero-visual { flex: 1; position: relative; display: flex; justify-content: center; align-items: center; }
    
    @media(max-width: 992px) {
        .hero-flex { flex-direction: column; text-align: center; gap: 2rem; }
        .hero-visual { display: none; }
        .hero-section { min-height: auto; padding: 5rem 1.5rem; }
    }

    @media(max-width: 576px) {
        .stat-grid { grid-template-columns: 1fr; }
        .menu-card { max-width: 100%; }
        .section-title { font-size: 1.75rem !important; }
    }

    /* Premium Hero Buttons */
    .btn-premium-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.1rem;
        padding: 1.1rem 2.25rem;
        border-radius: 50px;
        background: linear-gradient(135deg, #f0c96a, #d4a843, #b8860b);
        background-size: 200% 200%;
        color: var(--coffee-dark) !important;
        font-weight: 800;
        box-shadow: 0 10px 30px rgba(212,168,67,0.4), inset 0 2px 0 rgba(255,255,255,0.3);
        border: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        z-index: 1;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .btn-premium-hero:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 15px 40px rgba(212,168,67,0.6), inset 0 2px 0 rgba(255,255,255,0.5);
        background-position: right center;
        color: #000 !important;
    }
    .btn-premium-hero::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 50%; height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
        transform: skewX(-25deg);
        animation: shine 6s infinite;
        z-index: -1;
    }
    @keyframes shine {
        0% { left: -100%; }
        20% { left: 200%; }
        100% { left: 200%; }
    }

    .btn-premium-hero-outline {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.1rem;
        padding: 1.1rem 2.25rem;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.05);
        color: #fff !important;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .btn-premium-hero-outline:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.6);
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        color: var(--gold-light) !important;
    }
</style>
@endpush

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div style="max-width:1200px;margin:0 auto;padding:4rem 1.5rem;position:relative;z-index:1;width: 100%;">
        <div class="hero-flex">
            <!-- Text Content -->
            <div style="max-width:600px;">
                <h1 style="font-family:'Inter', sans-serif; font-weight:800; font-size: clamp(3rem, 6vw, 4.5rem);color:#fff;line-height:1.1;margin-bottom:1.25rem;text-shadow: 0 4px 20px rgba(0,0,0,0.5);letter-spacing:-1px;">
                    Mari Nikmati<br>Secangkir <span style="color:var(--gold);">Kopi</span>
                </h1>
                
                <p style="font-size:1.15rem;color:rgba(255,255,255,.9);line-height:1.6;margin-bottom:2.5rem;text-shadow: 0 2px 4px rgba(0,0,0,0.6);font-weight:300;">
                    Hadirkan momen istimewa dengan racikan kopi premium dan suasana yang hangat. Temukan cita rasa autentik di setiap tegukan, hanya di Warkop DKI 93.
                </p>
                
                <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:0.5rem;">
                    <a href="{{ route('reservation.create') }}" class="btn btn-premium-hero">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:22px;height:22px;filter:drop-shadow(0 2px 2px rgba(0,0,0,0.15));">
                            <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 017.5 3v1.5h9V3A.75.75 0 0118 3v1.5h.75a3 3 0 013 3v11.25a3 3 0 01-3 3H5.25a3 3 0 01-3-3V7.5a3 3 0 013-3H6V3a.75.75 0 01.75-.75zm13.5 9a1.5 1.5 0 00-1.5-1.5H5.25a1.5 1.5 0 00-1.5 1.5v7.5a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-7.5z" clip-rule="evenodd" />
                        </svg>
                        Pesan Sekarang
                    </a>
                    <a href="{{ route('menu.index') }}" class="btn btn-premium-hero-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:22px;height:22px;filter:drop-shadow(0 2px 2px rgba(0,0,0,0.2));">
                            <path fill-rule="evenodd" d="M2.625 6.75a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875 0A.75.75 0 018.25 6h12a.75.75 0 010 1.5h-12a.75.75 0 01-.75-.75zM2.625 12a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875 0a.75.75 0 01.75-.75h12a.75.75 0 010 1.5h-12a.75.75 0 01-.75-.75zm-4.875 5.25a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875 0a.75.75 0 01.75-.75h12a.75.75 0 010 1.5h-12a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                        </svg>
                        Lihat Menu
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Featured Menu (Conversion-Focused) -->
<section class="section" style="background:#140a05;">
    <div class="section-inner">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:3rem;flex-wrap:wrap;gap:1rem;">
            <div>
                <span style="color:var(--gold);font-weight:700;letter-spacing:2px;font-size:.8rem;text-transform:uppercase;">Spesial Kami</span>
                <h2 class="section-title" style="margin-top:.5rem; color:#f5e6d3;">Menu Paling Laris</h2>
                <div class="divider" style="margin:.75rem 0 0;"></div>
            </div>
            <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat Semua Menu →</a>
        </div>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;">
            @foreach($featuredMenus as $index => $menu)
            <div class="menu-card card-animate">
                <div class="menu-img-wrapper">
                    @if($index < 2)
                        <div class="badge-bestseller">🔥 Bestseller</div>
                    @endif
                    <!-- Image dynamically sourced if available in hero folder -->
                    @php
                        $displayName = $menu->name;
                        $displayDesc = Str::limit($menu->description, 90);
                        $displayCategory = $menu->category->name ?? '';

                        $objectPosition = 'center';
                        if ($displayName === 'Blue Citrus Float') $objectPosition = 'center 20%';
                        if ($displayName === 'Pisang Goreng Keju') $objectPosition = 'center 30%';
                        if ($displayName === 'Mie Goreng') $objectPosition = 'center 30%';
                        
                        $heroImgPath = 'assets/img/hero/' . $displayName . '.jpeg';
                        $imgSrc = file_exists(public_path($heroImgPath)) ? asset($heroImgPath) : $menu->image_url;
                    @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $displayName }}" class="menu-img" style="object-position: {{ $objectPosition }};">
                </div>
                <div style="padding:1.5rem;flex:1;display:flex;flex-direction:column;gap:.75rem;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                        <span style="font-size:.7rem;color:#f5e6d3;font-weight:700;text-transform:uppercase;letter-spacing:1px;background:rgba(212,168,67,0.2);padding:.25rem .75rem;border-radius:12px;border:1px solid rgba(212,168,67,0.3);">{{ strtoupper($displayCategory) }}</span>
                    </div>
                    <h3 style="font-size:1.25rem;font-family:'Playfair Display',serif;color:#f5e6d3;">{{ $displayName }}</h3>
                    <p style="font-size:.9rem;color:#a68a76;line-height:1.6;flex:1;">{{ $displayDesc }}</p>
                    
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:1rem;border-top:1px solid rgba(255,255,255,0.05);">
                        <span style="font-size:1.15rem;font-weight:800;color:var(--gold-light);">{{ $menu->formatted_price }}</span>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                            <button type="submit" class="btn btn-gold btn-sm" style="font-weight:800;padding:.5rem 1.25rem;border-radius:50px;">+ Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Storytelling: Cara Memesan -->
<section style="background: linear-gradient(180deg, #140a05 0%, #1a0d07 100%); padding:6rem 1.5rem;">
    <div class="section-inner" style="max-width:1200px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:4rem;">
            <span style="color:var(--gold);font-weight:700;letter-spacing:2px;font-size:.8rem;text-transform:uppercase;">Proses Reservasi</span>
            <h2 class="section-title" style="margin-top:.5rem; color:#f5e6d3;">Pengalaman Tanpa Kendala.</h2>
            <div class="divider" style="margin:1rem auto 0;"></div>
            <p style="color:#a68a76;margin-top:1rem;font-size:1.1rem;">Pesan sekarang, meja dan hidangan Anda siap saat Anda tiba.</p>
        </div>
        
        <div class="flow-grid">
            <div class="flow-item card-animate">
                <div class="flow-icon">
                    @if(file_exists(public_path('assets/img/flow/step1.png')))
                        <img src="{{ asset('assets/img/flow/step1.png') }}" alt="Step 1" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12"/><path d="M4 14h9"/><path d="M19 6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6Z"/></svg>
                    @endif
                </div>
                <div style="font-size:1.25rem;font-weight:700;font-family:'Playfair Display',serif;margin-bottom:.75rem; color:#f5e6d3;">1. Pilih Menu Favorit</div>
                <p style="font-size:.95rem;color:#a68a76;line-height:1.6;">Jelajahi menu spesial kami, tambahkan ke keranjang, dan pesan instan. Tidak ada lagi antrean.</p>
            </div>
            <div class="flow-item card-animate">
                <div class="flow-icon">
                    @if(file_exists(public_path('assets/img/flow/step2.png')))
                        <img src="{{ asset('assets/img/flow/step2.png') }}" alt="Step 2" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    @endif
                </div>
                <div style="font-size:1.25rem;font-weight:700;font-family:'Playfair Display',serif;margin-bottom:.75rem; color:#f5e6d3;">2. Amankan Meja</div>
                <p style="font-size:.95rem;color:#a68a76;line-height:1.6;">Pilih tanggal, waktu, dan meja spesifik yang Anda inginkan. Slot terbatas, jadi pesanlah tempat terbaik lebih awal.</p>
            </div>
            <div class="flow-item card-animate">
                <div class="flow-icon">
                    @if(file_exists(public_path('assets/img/flow/step3.png')))
                        <img src="{{ asset('assets/img/flow/step3.png') }}" alt="Step 3" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
                    @endif
                </div>
                <div style="font-size:1.25rem;font-weight:700;font-family:'Playfair Display',serif;margin-bottom:.75rem; color:#f5e6d3;">3. Tiba & Nikmati</div>
                <p style="font-size:.95rem;color:#a68a76;line-height:1.6;">Cukup sebutkan nama atau tunjukkan kode reservasi. Duduk manis, dan kami akan menyajikan pesanan Anda dalam keadaan segar dan hangat.</p>
            </div>
        </div>
    </div>
</section>

<!-- Social Proof / Testimonials -->
<section style="background: linear-gradient(180deg, #1a0d07 0%, #140a05 100%); padding:5rem 1.5rem;">
    <div class="section-inner" style="max-width:1200px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:3.5rem;">
            <h2 class="section-title" style="color:#f5e6d3;">Apa Kata Mereka</h2>
            <div class="divider" style="margin:1rem auto;"></div>
        </div>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:2rem;">
            <!-- Review 1 (Fitriana Harjati) -->
            <div class="review-card card-animate">
                <div class="stars">★★★★★</div>
                <h4 style="font-size:1.1rem;margin-bottom:.75rem;color:#f5e6d3;">APPROVED ALL! 10/10</h4>
                <p style="color:#a68a76;font-size:.95rem;line-height:1.6;margin-bottom:1.5rem;">"Semuanya enakkkkkkk, good service. Tempatnya luas trus ada yg jaga parkir jd gak worry. harganya sgt ramah dikantoooongg. Cocok bgt buat nyantai n chill nugas dan kuliah disini jg bisa hehehee"</p>
                <div style="display:flex;align-items:center;gap:0.75rem;margin-top:auto;padding-top:1.25rem;border-top:1px solid rgba(212,168,67,0.15);">
                    <div style="width: 25px; height: 2px; background: var(--gold);"></div>
                    <div style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.1rem;color:var(--gold-light);letter-spacing:0.5px;">Fitriana Harjati</div>
                </div>
            </div>
            
            <!-- Review 2 (Abdul Mukti) -->
            <div class="review-card card-animate">
                <div class="stars">★★★★★</div>
                <h4 style="font-size:1.1rem;margin-bottom:.75rem;color:#f5e6d3;">Warkop Sejuta Kejutan</h4>
                <p style="color:#a68a76;font-size:.95rem;line-height:1.6;margin-bottom:1.5rem;">"Warkop dengan sejuta kejutan 🥳😎👍.. Dengan CEO yang humble.. menikmati WARKOP dengan nuansa baru.. nice WARKOP DKI.. Pokoknya tempat ngopi paling asik deh di Tangerang."</p>
                <div style="display:flex;align-items:center;gap:0.75rem;margin-top:auto;padding-top:1.25rem;border-top:1px solid rgba(212,168,67,0.15);">
                    <div style="width: 25px; height: 2px; background: var(--gold);"></div>
                    <div style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.1rem;color:var(--gold-light);letter-spacing:0.5px;">Abdul Mukti</div>
                </div>
            </div>

            <!-- Review 3 (Sahriyadi Maulana) -->
            <div class="review-card card-animate">
                <div class="stars">★★★★★</div>
                <h4 style="font-size:1.1rem;margin-bottom:.75rem;color:#f5e6d3;">Spot Ngopi Cozy Abis!</h4>
                <p style="color:#a68a76;font-size:.95rem;line-height:1.6;margin-bottom:1.5rem;">"Vibe-nya cozy abis dan bikin betah. Konsep 'Diatas Keridhoan Ibu' ini bener-bener berkesan – kayak ngingetin kita buat selalu bersyukur dan restu orang tua. Bukan sekadar nongkrong, tapi juga refleksi diri."</p>
                <div style="display:flex;align-items:center;gap:0.75rem;margin-top:auto;padding-top:1.25rem;border-top:1px solid rgba(212,168,67,0.15);">
                    <div style="width: 25px; height: 2px; background: var(--gold);"></div>
                    <div style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.1rem;color:var(--gold-light);letter-spacing:0.5px;">Sahriyadi Maulana</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section (Urgency Focused) -->
<section class="cta-section">
    <div class="cta-overlay"></div>
    <div class="cta-content">
        <h2 style="font-size: clamp(2rem, 4vw, 3rem);margin-bottom:1.25rem;color:#fff;font-family:'Playfair Display',serif;">Amankan Meja Anda <br>Sebelum Kehabisan.</h2>
        <p style="color:rgba(255,255,255,.8);margin-bottom:2.5rem;font-size:1.15rem;line-height:1.7;">
            Suasana nyaman, WiFi kecepatan tinggi, dan resep terbaik kami menunggu Anda. Jam sibuk seringkali cepat penuh!
        </p>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('reservation.create') }}" class="btn btn-gold btn-lg" style="padding:1.25rem 2.5rem;font-size:1.1rem;box-shadow:0 8px 25px rgba(212,168,67,.5);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9l20-7z"/></svg>
                Pesan Meja Sekarang
            </a>
            <a href="https://wa.me/{{ config('warkop.whatsapp_number') }}" target="_blank" class="btn btn-outline btn-lg" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.3);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
                Butuh Bantuan? Chat Kami
            </a>
        </div>
    </div>
</section>

@endsection
