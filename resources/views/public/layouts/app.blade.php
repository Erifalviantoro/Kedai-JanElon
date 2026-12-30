
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Kedai Jan Elon')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Konfigurasi Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-green': '#2E7D00',
                        'brand-orange': '#E08100',
                        'primary': '#2E7D00',
                        'primary-light': '#CEFFAE',
                        'primary-tint': '#F7FFEC',
                        'secondary': '#B06400',
                        'secondary-dark': '#8D4F00',
                        'secondary-tint': '#FFEEE1',
                        'surface': '#FAFAF7',
                        'on-surface': '#1A1A1A',
                        'on-surface-muted': '#454745',
                        'on-surface-card': '#1A1A1A',
                        'on-surface-footer': '#1A1A1A',
                        'surface-card': '#FFFFFF',
                        'surface-footer': '#E9F5DC',
                        'outline': '#E2E3E0',
                        'outline-strong': '#C9CCC5',
                    },

                    fontFamily: {
                        display: ['Montserrat', 'sans-serif'],
                        headline: ['Montserrat', 'sans-serif'],
                        body: ['Montserrat', 'sans-serif'],
                        label: ['Montserrat', 'sans-serif'],
                        title: ['Montserrat', 'sans-serif'],
                        price: ['Montserrat', 'sans-serif'],
                    },

                    fontSize: {
                        'display-lg-mobile': ['2rem', {
                            lineHeight: '1.2',
                            fontWeight: '800'
                        }],
                        'display-lg': ['3rem', {
                            lineHeight: '1.15',
                            fontWeight: '800'
                        }],
                        'headline-lg': ['2rem', {
                            lineHeight: '1.25',
                            fontWeight: '700'
                        }],
                        'headline-md': ['1.25rem', {
                            lineHeight: '1.4',
                            fontWeight: '700'
                        }],
                        'body-lg': ['1.125rem', {
                            lineHeight: '1.6'
                        }],
                        'body-md': ['1rem', {
                            lineHeight: '1.6'
                        }],
                        'body-sm': ['0.875rem', {
                            lineHeight: '1.5'
                        }],
                        'title-md': ['1rem', {
                            lineHeight: '1.5',
                            fontWeight: '600'
                        }],
                        'price-lg': ['1.25rem', {
                            lineHeight: '1.5',
                            fontWeight: '700'
                        }],
                    },

                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '56px',
                        'page-margin': '32px',
                    },
                }
            }
        };
    </script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
        }

        .hero-blob-shape {
            border-radius: 62% 38% 54% 46% / 44% 58% 42% 56%;
        }

        .hero-blob-offset {
            border-radius: 56% 44% 48% 52% / 52% 42% 58% 48%;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-surface text-on-surface font-body antialiased">

<div class="min-h-screen flex flex-col bg-surface">

    
<!-- NAVBAR -->
<header class="sticky top-0 z-30 w-full bg-white border-b border-outline shadow-sm">

    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <!-- BARIS ATAS: LOGO DAN AKUN -->
        <div class="flex items-center justify-between py-4 border-b border-outline">

            <!-- LOGO -->
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-3 shrink-0">

                <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-primary-tint text-primary">
                    <span class="material-symbols-outlined text-2xl">
                        eco
                    </span>
                </span>

                <span class="font-headline text-xl md:text-2xl text-secondary-dark font-extrabold">
                    Kedai Jan Elon
                </span>

            </a>

            <!-- AKUN PELANGGAN -->
            <div class="flex items-center gap-3">

                @auth

                    @if(Auth::user()->role === 'pelanggan')

                        <!-- NOTIFIKASI -->
                        <a href="{{ route('notifications.index') }}"
                        class="relative inline-flex items-center justify-center w-11 h-11 rounded-xl text-primary hover:bg-primary-tint transition"
                        title="Notifikasi">

                            <span class="material-symbols-outlined text-2xl">
                                notifications
                            </span>

                            @php
                                $unreadNotificationsCount = Auth::user()
                                    ->unreadNotifications()
                                    ->count();
                            @endphp

                            @if($unreadNotificationsCount > 0)

                                <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 flex items-center justify-center rounded-full bg-red-600 text-white text-xs font-bold border-2 border-white">

                                    {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}

                                </span>

                            @endif

                        </a>

                    @endif

                    <!-- NAMA PENGGUNA -->
                    <a href="{{ Auth::user()->role === 'pelanggan' ? route('profile.edit') : route('admin.dashboard') }}"
                    class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-lg text-on-surface font-semibold hover:bg-primary-tint transition">

                        <span class="material-symbols-outlined text-primary">
                            person
                        </span>

                        <span>
                            {{ Auth::user()->name }}
                        </span>

                    </a>

                    <!-- KELUAR -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-red-600 font-bold hover:bg-red-50 transition">

                            <span class="material-symbols-outlined">
                                logout
                            </span>

                            <span>Keluar</span>

                        </button>
                    </form>

                @endauth

                @guest

                    <!-- LOGIN -->
                    <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-on-surface font-semibold hover:bg-primary-tint transition">

                        <span class="material-symbols-outlined">login</span>
                        Login

                    </a>

                    <!-- DAFTAR -->
                    <a href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white font-bold hover:opacity-90 transition">

                        <span class="material-symbols-outlined">person_add</span>
                        Daftar

                    </a>

                @endguest

            </div>

        <!-- BARIS BAWAH: MENU NAVIGASI -->
        <div class="py-3">

            <nav class="flex items-center justify-start gap-2 overflow-x-auto whitespace-nowrap pb-1">

                <!-- BERANDA -->
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-4 py-3 rounded-lg font-bold transition shrink-0
                   {{ request()->routeIs('home') ? 'bg-primary text-white shadow-sm' : 'text-on-surface hover:bg-primary-tint hover:text-primary' }}">

                    <span class="material-symbols-outlined">home</span>
                    Beranda

                </a>

                <!-- PRODUK -->
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-3 rounded-lg font-bold transition shrink-0
                   {{ request()->routeIs('products.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface hover:bg-primary-tint hover:text-primary' }}">

                    <span class="material-symbols-outlined">storefront</span>
                    Produk

                </a>

                <!-- KERANJANG -->
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-3 rounded-lg font-bold border transition shrink-0
                   {{ request()->routeIs('cart.*') ? 'bg-primary text-white border-primary' : 'border-outline text-on-surface hover:bg-primary-tint hover:text-primary' }}">

                    <span class="material-symbols-outlined">shopping_cart</span>
                    Keranjang

                    <span id="cart-count-badge"
                          class="inline-flex items-center justify-center min-w-7 h-7 px-2 rounded-full text-sm font-bold
                          {{ request()->routeIs('cart.*') ? 'bg-white text-primary' : 'bg-primary text-white' }}">

                        <span id="cart-count-value">
                            {{ collect(session('cart', []))->sum('quantity') }}
                        </span>

                    </span>

                </a>

                @auth

                    <!-- RIWAYAT PESANAN -->
                    <a href="{{ route('orders.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 rounded-lg font-bold transition shrink-0
                       {{ request()->routeIs('orders.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface hover:bg-primary-tint hover:text-primary' }}">

                        <span class="material-symbols-outlined">receipt_long</span>
                        Riwayat Pesanan

                    </a>

                    <!-- POIN LOYALITAS -->
                    <a href="{{ route('loyalty-points.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 rounded-lg font-bold transition shrink-0
                       {{ request()->routeIs('loyalty-points.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface hover:bg-primary-tint hover:text-primary' }}">

                        <span class="material-symbols-outlined">stars</span>
                        Poin Loyalitas

                    </a>

                    <a href="{{ route('loyalty-vouchers.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                        <span class="material-symbols-outlined text-lg">
                            redeem
                        </span>
                        Voucher Saya
                    </a>


                    <!-- TESTIMONI -->
                    <a href="{{ route('testimonials.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 rounded-lg font-bold transition shrink-0
                       {{ request()->routeIs('testimonials.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface hover:bg-primary-tint hover:text-primary' }}">

                        <span class="material-symbols-outlined">reviews</span>
                        Testimoni

                    </a>

                    <!-- PENGADUAN -->
                    <a href="{{ route('complaints.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 rounded-lg font-bold transition shrink-0
                       {{ request()->routeIs('complaints.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface hover:bg-primary-tint hover:text-primary' }}">

                        <span class="material-symbols-outlined">support_agent</span>
                        Pengaduan

                    </a>

                @endauth

            </nav>

        </div>

    </div>

</header>


    <!-- KONTEN HALAMAN -->
    <main class="flex-1">

        @yield('content')

    </main>

    <!-- FOOTER -->
    <footer id="bantuan"
            class="w-full bg-surface-footer text-on-surface-footer border-t border-outline">

        <div class="max-w-7xl mx-auto px-gutter-md lg:px-page-margin py-gutter-xl flex flex-col gap-gutter-xl">

            <!-- BANTUAN WHATSAPP -->
            <div class="rounded border border-outline bg-surface-card p-gutter-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-md">

                <div>

                    <h2 class="font-headline text-headline-md font-bold text-on-surface">
                        Perlu Bantuan Memesan?
                    </h2>

                    <p class="text-on-surface-muted mt-2">
                        Tim Kedai Jan Elon siap membantu setiap hari.
                    </p>

                </div>

                <a href="#"
                   class="inline-flex items-center justify-center gap-gutter-sm min-h-12 px-gutter-lg py-3 rounded bg-primary text-white font-bold hover:bg-secondary-dark">

                    <span class="material-symbols-outlined">chat</span>
                    Butuh Bantuan? Chat WhatsApp

                </a>

            </div>

            <!-- INFORMASI FOOTER -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">

                <!-- IDENTITAS TOKO -->
                <div class="md:col-span-5">

                    <div class="inline-flex items-center gap-gutter-sm">

                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary text-white">

                            <span class="material-symbols-outlined">eco</span>

                        </span>

                        <span class="font-headline text-headline-md font-bold">
                            Kedai Jan Elon
                        </span>

                    </div>

                    <p class="mt-3 max-w-prose">
                        Toko lokal sayur segar, buah pilihan, dan kebutuhan pokok harian untuk seluruh keluarga.
                    </p>

                </div>

                <!-- ALAMAT DAN JAM BUKA -->
                <div class="md:col-span-4">

                    <h3 class="font-bold text-title-md mb-3">
                        Alamat & Jam Buka
                    </h3>

                    <p class="mb-2">

                        <span class="material-symbols-outlined text-primary">
                            storefront
                        </span>

                        Jl. Pasar Segar No. 18, Kebayoran Baru, Jakarta Selatan

                    </p>

                    <p>

                        <span class="material-symbols-outlined text-primary">
                            schedule
                        </span>

                        Buka Setiap Hari: 08.00 - 21.00

                    </p>

                </div>

                <!-- MEDIA SOSIAL -->
                <div class="md:col-span-3">

                    <h3 class="font-bold text-title-md mb-3">
                        Ikuti Kami
                    </h3>

                    <div class="flex flex-col gap-2">

                        <a href="#"
                           class="bg-white border border-outline rounded p-3 hover:bg-primary-tint transition">
                            Facebook
                        </a>

                        <a href="#"
                           class="bg-white border border-outline rounded p-3 hover:bg-primary-tint transition">
                            Instagram
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </footer>

</div>

@stack('scripts')

</body>
</html>
