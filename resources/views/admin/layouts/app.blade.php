
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Pengelola - Kedai Jan Elon')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f7f5;
        }

        .sidebar {
            background: #164e35;
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="sidebar w-64 min-h-screen text-white flex flex-col">

        <div class="px-6 py-7 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="bg-white rounded-xl p-2 text-green-800">
                    <span class="material-symbols-outlined">eco</span>
                </div>

                <div>
                    <h1 class="font-extrabold text-lg">Kedai Jan Elon</h1>
                    <p class="text-xs text-green-200">Admin Dashboard</p>
                </div>
            </div>
        </div>

        <div class="px-5 py-6">

            <p class="text-xs font-semibold text-green-300 uppercase tracking-wider mb-4">
                Menu Utama
            </p>

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.dashboard') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>

            <!-- PESANAN -->
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.orders.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">receipt_long</span>
                <span>Pengelolaan Pesanan</span>
            </a>

            <!-- PRODUK -->
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.products.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">inventory_2</span>
                <span>Data Produk</span>
            </a>

            <!-- KATEGORI -->
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.categories.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">category</span>
                <span>Data Kategori</span>
            </a>

            <!-- PELANGGAN -->
            <a href="{{ route('admin.customers.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.customers.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">group</span>
                <span>Data Pelanggan</span>
            </a>

            <!-- LAPORAN PENJUALAN -->
            <a href="{{ route('admin.reports.sales') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.reports.sales') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">bar_chart</span>
                <span>Laporan Penjualan</span>
            </a>

            <!-- TESTIMONI -->
            <a href="{{ route('admin.testimonials.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.testimonials.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">reviews</span>
                <span>Pengelolaan Testimoni</span>
            </a>

            <!-- PENGADUAN -->
            <a href="{{ route('admin.complaints.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.complaints.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">support_agent</span>
                <span>Pengelolaan Pengaduan</span>
            </a>

            <!-- PROMOSI -->
            <a href="{{ route('admin.promotions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.promotions.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">campaign</span>
                <span>Manajemen Promosi</span>
            </a>

            <!-- POIN LOYALITAS -->
            <a href="{{ route('admin.loyalty-points.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.loyalty-points.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">stars</span>
                <span>Program Poin Loyalitas</span>
            </a>

            <!-- LAPORAN STOK -->
            <a href="{{ route('admin.stock-reports.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.stock-reports.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">inventory</span>
                <span>Laporan Stok Barang</span>
            </a>

            <!-- KASBON -->
            <a href="{{ route('admin.kasbons.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition
               {{ request()->routeIs('admin.kasbons.*') ? 'bg-white text-green-900 font-bold shadow' : 'text-green-100 hover:bg-white/10' }}">
                <span class="material-symbols-outlined">account_balance_wallet</span>
                <span>Manajemen Kasbon</span>
            </a>

        </div>

        <!-- BAGIAN BAWAH SIDEBAR -->
        <div class="mt-auto p-5 border-t border-white/10">

            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-200 hover:bg-white/10 transition">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="text-sm">Keluar</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between">

            <div>
                <h2 class="font-bold text-gray-800 text-lg">
                    Dashboard Pengelola
                </h2>

                <p class="text-sm text-gray-500">
                    Sistem Manajemen Kedai Jan Elon
                </p>
            </div>

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-green-100 text-green-800 flex items-center justify-center">
                    <span class="material-symbols-outlined">person</span>
                </div>

                <div>
                    <p class="text-sm font-bold text-gray-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-gray-500">
                        Pengelola
                    </p>
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="p-8">
            @yield('content')
        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>
