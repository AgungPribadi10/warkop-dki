<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warkop DKI 93') - Warkop DKI 93</title>
    <meta name="description" content="@yield('description', 'Warkop DKI 93 - Kopi terbaik, suasana terbaik. Reservasi meja dan pesan menu favorit Anda.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --coffee-dark:   #1a0a00;
            --coffee-deep:   #2d1200;
            --coffee-main:   #6b3a1f;
            --coffee-light:  #c47c3e;
            --coffee-cream:  #f5e6d3;
            --coffee-warm:   #fff8f0;
            --gold:          #d4a843;
            --gold-light:    #f0c96a;
            --text-primary:  #1a0a00;
            --text-muted:    #7a6052;
            --success:       #2d7a4f;
            --danger:        #c0392b;
            --warning:       #e67e22;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background: var(--coffee-warm); color: var(--text-primary); min-height: 100vh; }
        h1,h2,h3,h4 { font-family: 'Playfair Display', serif; }

        /* ── Navbar ── */
        .navbar { background: rgba(26,10,0,0.97); backdrop-filter: blur(10px); position: sticky; top:0; z-index:1000; padding: 0 1.5rem; border-bottom: 1px solid rgba(212,168,67,0.2); }
        .navbar-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .navbar-brand { display:flex; align-items:center; gap:.85rem; text-decoration:none; }
        .navbar-brand .brand-logo { 
            background: #f1c40f; 
            width: 48px; 
            height: 48px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1.5rem; 
            box-shadow: 0 0 15px rgba(241, 196, 15, 0.4);
            border: 2px solid #fff;
        }
        .navbar-brand .brand-details { display: flex; flex-direction: column; line-height: 1.1; }
        .navbar-brand .brand-text { 
            font-family: 'Inter', sans-serif; 
            font-size: 1.4rem; 
            font-weight: 900; 
            color: #fff; 
            text-transform: uppercase; 
            letter-spacing: -0.5px;
        }
        .navbar-brand .brand-slogan { 
            font-family: 'Playfair Display', serif; 
            font-style: italic;
            font-size: 0.75rem; 
            color: var(--gold-light); 
            font-weight: 500;
        }
        .navbar-brand .brand-sub { 
            font-size: 0.6rem; 
            color: rgba(255,255,255,0.5); 
            letter-spacing: 1.5px; 
            text-transform: uppercase; 
            margin-top: 2px;
        }
        .navbar-nav { display:flex; align-items:center; gap:.25rem; list-style:none; }
        .navbar-nav a { color:rgba(255,255,255,.8); text-decoration:none; font-size:.875rem; font-weight:500; padding:.5rem .9rem; border-radius:6px; transition:all .2s; }
        .navbar-nav a:hover, .navbar-nav a.active { color:#fff; background:rgba(212,168,67,.15); }
        .cart-badge { position:relative; display:inline-flex; align-items:center; }
        .cart-badge .count { position:absolute; top:-6px; right:-6px; background:var(--gold); color:var(--coffee-dark); font-size:.65rem; font-weight:700; min-width:18px; height:18px; border-radius:9px; display:flex; align-items:center; justify-content:center; }
        .btn-reserve { background:linear-gradient(135deg,var(--coffee-light),var(--gold)); color:var(--coffee-dark)!important; font-weight:600!important; padding:.5rem 1.2rem!important; border-radius:25px!important; transition:all .2s!important; }
        .btn-reserve:hover { opacity:.9; transform:translateY(-1px); box-shadow:0 4px 15px rgba(212,168,67,.4); }

        /* ── Flash Messages ── */
        .flash-container { max-width:1200px; margin:.75rem auto 0; padding:0 1.5rem; }
        .alert { padding:.875rem 1.25rem; border-radius:10px; font-size:.875rem; font-weight:500; display:flex; align-items:center; gap:.75rem; margin-bottom:.75rem; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        .alert-info    { background:#d1ecf1; color:#0c5460; border:1px solid #bee5eb; }

        /* ── Main ── */
        main { min-height: calc(100vh - 64px - 200px); }

        /* ── Footer ── */
        footer { background:var(--coffee-dark); color:rgba(255,255,255,.7); padding:3rem 1.5rem 1.5rem; margin-top:4rem; }
        .footer-inner { max-width:1200px; margin:0 auto; display:grid; grid-template-columns:1fr 1fr 1fr; gap:2rem; }
        .footer-brand h3 { font-family:'Playfair Display',serif; color:#fff; font-size:1.3rem; margin-bottom:.75rem; }
        .footer-brand p { font-size:.85rem; line-height:1.7; }
        .footer-links h4 { color:var(--gold-light); font-size:.8rem; letter-spacing:1.5px; text-transform:uppercase; margin-bottom:1rem; }
        .footer-links ul { list-style:none; }
        .footer-links ul li { margin-bottom:.5rem; }
        .footer-links ul a { color:rgba(255,255,255,.6); text-decoration:none; font-size:.875rem; transition:color .2s; }
        .footer-links ul a:hover { color:var(--gold-light); }
        .footer-bottom { max-width:1200px; margin:2rem auto 0; padding-top:1.5rem; border-top:1px solid rgba(255,255,255,.1); text-align:center; font-size:.8rem; color:rgba(255,255,255,.4); }
        @media(max-width:768px) { .footer-inner { grid-template-columns:1fr; gap:1.5rem; } .navbar-nav .btn-reserve { display:none; } }

        /* ── Buttons ── */
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:.5rem; padding:.65rem 1.5rem; border-radius:8px; font-size:.875rem; font-weight:600; cursor:pointer; text-decoration:none; border:none; transition:all .2s; }
        .btn-primary { background:linear-gradient(135deg,var(--coffee-main),var(--coffee-light)); color:#fff; }
        .btn-primary:hover { opacity:.9; transform:translateY(-1px); box-shadow:0 4px 12px rgba(107,58,31,.4); }
        .btn-gold { background:linear-gradient(135deg,var(--gold),var(--gold-light)); color:var(--coffee-dark); }
        .btn-gold:hover { opacity:.9; transform:translateY(-1px); box-shadow:0 4px 12px rgba(212,168,67,.4); }
        .btn-outline { background:transparent; color:var(--coffee-main); border:2px solid var(--coffee-main); }
        .btn-outline:hover { background:var(--coffee-main); color:#fff; }
        .btn-danger { background:#c0392b; color:#fff; }
        .btn-danger:hover { background:#a93226; }
        .btn-sm { padding:.4rem 1rem; font-size:.8rem; }
        .btn-lg { padding:.875rem 2rem; font-size:1rem; }
        .btn-full { width:100%; }

        /* ── Cards ── */
        .card { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 12px rgba(26,10,0,.08); transition:transform .2s,box-shadow .2s; }
        .card:hover { transform:translateY(-3px); box-shadow:0 8px 25px rgba(26,10,0,.12); }

        /* ── Badges ── */
        .badge { display:inline-flex; align-items:center; padding:.25rem .75rem; border-radius:20px; font-size:.75rem; font-weight:600; }
        .badge-warning  { background:#fff3cd; color:#856404; }
        .badge-success  { background:#d4edda; color:#155724; }
        .badge-danger   { background:#f8d7da; color:#721c24; }
        .badge-secondary{ background:#f0ebe5; color:#6b3a1f; }

        /* ── Forms ── */
        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; font-size:.875rem; font-weight:600; color:var(--text-primary); margin-bottom:.4rem; }
        .form-control { width:100%; padding:.7rem 1rem; border:2px solid #e8ddd5; border-radius:8px; font-size:.9rem; font-family:inherit; background:#fff; color:var(--text-primary); transition:border-color .2s; }
        .form-control:focus { outline:none; border-color:var(--coffee-light); box-shadow:0 0 0 3px rgba(196,124,62,.15); }
        .form-control.is-invalid { border-color:var(--danger); }
        .invalid-feedback { color:var(--danger); font-size:.8rem; margin-top:.3rem; display:block; }

        /* ── Section ── */
        .section { padding:4rem 1.5rem; }
        .section-inner { max-width:1200px; margin:0 auto; }
        .section-title { font-size:2rem; margin-bottom:.5rem; }
        .section-subtitle { color:var(--text-muted); font-size:1rem; margin-bottom:2.5rem; }
        .divider { width:60px; height:3px; background:linear-gradient(to right,var(--coffee-main),var(--gold)); border-radius:2px; margin:.75rem 0 2rem; }

        /* ── Hamburger (mobile) ── */
        .nav-toggler { display:none; background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer; }
        @media(max-width:640px) {
            .nav-toggler { display:block; }
            .navbar-nav { display:none; flex-direction:column; position:absolute; top:64px; left:0; right:0; background:var(--coffee-dark); padding:1rem; gap:.5rem; }
            .navbar-nav.open { display:flex; }
        }
        /* ── Pagination ── */
        .pagination-wrapper { margin-top: 3rem; display: flex; justify-content: center; }
        .pagination { display: flex; list-style: none; gap: .5rem; padding: 0; align-items: center; border: none; }
        .pagination li { display: inline-flex; }
        .pagination li a, .pagination li span { 
            padding: .6rem 1rem; 
            border-radius: 8px; 
            background: #fff; 
            color: var(--coffee-dark); 
            text-decoration: none; 
            font-weight: 600; 
            font-size: .9rem;
            border: 1px solid #e8ddd5;
            transition: all .2s;
        }
        .pagination li.active span { background: var(--coffee-main)!important; color: #fff!important; border-color: var(--coffee-main)!important; }
        .pagination li a:hover { background: var(--coffee-cream); border-color: var(--coffee-light); }
        .pagination li.disabled span { opacity: 0.5; cursor: not-allowed; }
        .pagination svg { width: 16px; height: 16px; display: inline-block; vertical-align: middle; }
        .pagination .hidden { display: none; } /* Hide the 'showing X to Y results' text if any */

        /* ── Toasts ── */
        #toast-container { position: fixed; bottom: 2rem; right: 2rem; z-index: 9999; display: flex; flex-direction: column; gap: .75rem; }
        .toast { 
            background: #fff; 
            color: var(--coffee-dark); 
            padding: 1rem 1.5rem; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
            display: flex; 
            align-items: center; 
            gap: .75rem; 
            font-size: .9rem; 
            font-weight: 600; 
            transform: translateX(120%); 
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-left: 4px solid var(--gold);
        }
        .toast.show { transform: translateX(0); }
        .toast-success { border-left-color: var(--success); }
        .toast-error { border-left-color: var(--danger); }

        /* Spinner */
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner { 
            display: inline-block; 
            width: 1rem; 
            height: 1rem; 
            border: 2px solid rgba(255,255,255,.3); 
            border-radius: 50%; 
            border-top-color: #fff; 
            animation: spin .6s linear infinite; 
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="toast-container"></div>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('home') }}" class="navbar-brand">
            <div class="brand-details">
                <span class="brand-text">WARKOP DKI</span>
                <span class="brand-slogan">Dibawah Keridhoan Ibu</span>
                <span class="brand-sub">Since 1993</span>
            </div>
        </a>
        <button class="nav-toggler" id="navToggler">☰</button>
        <ul class="navbar-nav" id="navMenu">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">Menu</a></li>
            <li>
                <a href="{{ route('cart.index') }}" class="cart-badge {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    🛒 Keranjang
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="count">{{ $cartCount }}</span>
                    @endif
                </a>
            </li>
            <li><a href="{{ route('reservation.create') }}" class="btn-reserve">Reservasi Meja</a></li>
        </ul>
    </div>
</nav>

<!-- Flash Messages -->
<div class="flash-container">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">ℹ️ {{ session('info') }}</div>
    @endif
</div>

<main>
    @yield('content')
</main>

<footer>
    <div class="footer-inner" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 3rem;">
        <div class="footer-brand">
            <h3 style="display:flex;align-items:center;gap:0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
                Warkop DKI 93
            </h3>
            <p style="margin-bottom:1rem;">Tempat kopi favorit Anda sejak 1993. Kopi premium, suasana hangat, dan resep lezat yang dibuat untuk mencerahkan hari Anda.</p>
            <div style="display:flex;gap:1rem;margin-top:1rem;">
                <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;border-radius:50%;color:var(--gold);text-decoration:none;">IG</a>
                <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;border-radius:50%;color:var(--gold);text-decoration:none;">FB</a>
                <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;border-radius:50%;color:var(--gold);text-decoration:none;">TT</a>
            </div>
        </div>
        
        <div class="footer-links">
            <h4>Tautan Cepat</h4>
            <ul>
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('menu.index') }}">Menu Kami</a></li>
                <li><a href="{{ route('reservation.create') }}">Reservasi Meja</a></li>
            </ul>
        </div>
        
        <div class="footer-links">
            <h4>Kontak & Lokasi</h4>
            <ul style="color:rgba(255,255,255,.6);font-size:.875rem;line-height:1.6;">
                <li style="margin-bottom:1rem;">
                    <strong style="color:var(--gold-light);display:inline-flex;align-items:center;gap:0.35rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        Alamat:
                    </strong><br>
                    Jl. Raya Bumi Indah, Sukamantri, Kec. Ps. Kemis, Kabupaten Tangerang, Banten 15560
                </li>
                <li style="margin-bottom:1rem;">
                    <strong style="color:var(--gold-light);display:inline-flex;align-items:center;gap:0.35rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        WhatsApp:
                    </strong><br>
                    <a href="https://wa.me/6289613392699" target="_blank" style="color:rgba(255,255,255,.6);">0896-1339-2699</a>
                </li>
            </ul>
        </div>
        
        <div class="footer-links">
            <h4>Jam Operasional</h4>
            <ul style="color:rgba(255,255,255,.6);font-size:.875rem;line-height:1.6;">
                <li style="display:flex;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,.1);padding-bottom:.5rem;margin-bottom:.5rem;">
                    <span>Sen - Jum:</span> <span>13:00 - 22:00</span>
                </li>
                <li style="display:flex;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,.1);padding-bottom:.5rem;margin-bottom:.5rem;">
                    <span>Sabtu:</span> <span>14:00 - 23:00</span>
                </li>
                <li style="display:flex;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,.1);padding-bottom:.5rem;margin-bottom:.5rem;">
                    <span>Minggu:</span> <span>14:00 - 23:00</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} Warkop DKI 93. Hak Cipta Dilindungi.</p>
    </div>
</footer>

<script>
    // Navbar Toggler
    const toggler = document.getElementById('navToggler');
    const menu = document.getElementById('navMenu');
    if (toggler) {
        toggler.addEventListener('click', () => menu.classList.toggle('open'));
    }

    // Auto-hide flash alerts
    document.querySelectorAll('.alert').forEach(el => {
        setTimeout(() => el.style.opacity = '0', 3500);
        setTimeout(() => el.remove(), 4000);
    });

    // AJAX Cart Handler
    document.addEventListener('submit', function(e) {
        // Match forms that add to cart (localized or original)
        const isCartAdd = e.target.closest('form[action*="/keranjang/tambah"]') || 
                          e.target.closest('form[action*="/cart/add"]');
        
        if (isCartAdd) {
            e.preventDefault();
            const form = e.target.closest('form');
            const formData = new FormData(form);
            const button = form.querySelector('button[type="submit"]');
            const originalText = button ? button.innerHTML : '+';

            if (button) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner"></span>';
            }

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP error');
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartBadge(data.cart_count);
                } else {
                    showToast(data.message || 'Gagal menambahkan menu', 'error');
                }
            })
            .catch(error => {
                console.error('Cart Error:', error);
                showToast('Gagal memproses pesanan', 'error');
            })
            .finally(() => {
                if (button) {
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            });
        }
    });

    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = (type === 'success' ? '✅ ' : '❌ ') + message;
        container.appendChild(toast);
        
        setTimeout(() => toast.classList.add('show'), 10);
        
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    function updateCartBadge(count) {
        const badges = document.querySelectorAll('.cart-badge .count');
        const cartLinks = document.querySelectorAll('.cart-badge');
        
        if (count > 0) {
            badges.forEach(badge => {
                badge.innerText = count;
                badge.style.display = 'flex';
            });
            
            // If no badge exists but count > 0, we might need to create it
            if (badges.length === 0) {
                cartLinks.forEach(link => {
                    const span = document.createElement('span');
                    span.className = 'count';
                    span.innerText = count;
                    link.appendChild(span);
                });
            }
        } else {
            badges.forEach(badge => badge.style.display = 'none');
        }
    }
</script>
@stack('scripts')
</body>
</html>
