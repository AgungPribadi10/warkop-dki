<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login Karyawan - Warkop DKI 93</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <style>
            :root {
                --coffee-dark: #1a0a00;
                --gold: #d4a843;
            }
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('{{ asset('assets/images/bg-login/login-background.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
            }
            .glass-card {
                background: rgba(26, 10, 0, 0.65);
                backdrop-filter: blur(15px);
                border: 1px solid rgba(212, 168, 67, 0.2);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            }
            .gold-text {
                color: var(--gold);
                font-family: 'Playfair Display', serif;
            }
            .btn-premium {
                background: linear-gradient(135deg, #d4a843, #f0c96a);
                color: #1a0a00;
                transition: all 0.3s ease;
            }
            .btn-premium:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(212, 168, 67, 0.3);
            }
            .input-premium {
                background: rgba(255, 255, 255, 0.05) !important;
                border: 1px solid rgba(255, 255, 255, 0.1) !important;
                color: white !important;
            }
            .input-premium:focus {
                border-color: var(--gold) !important;
                ring-color: var(--gold) !important;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="mb-8 text-center">
                <a href="/">
                    <h1 class="text-white text-5xl font-black tracking-tighter uppercase leading-none">WARKOP DKI</h1>
                    <p class="gold-text text-2xl italic mt-1 font-semibold">Dibawah Keridhoan Ibu</p>
                    <p class="text-white/40 text-sm mt-2 tracking-[0.4em] font-light uppercase">Since 1993</p>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-10 glass-card overflow-hidden rounded-3xl">
                {{ $slot }}
            </div>
            
            <p class="mt-8 text-white/30 text-xs">© 2026 Warkop DKI 93. Authorized Personnel Only.</p>
        </div>
    </body>
</html>
