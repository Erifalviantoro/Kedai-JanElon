@extends('public.layouts.app')

@section('title', 'Katalog Produk — Kedai Jan Elon')

@section('content')

<section class="bg-surface py-12">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- JUDUL --}}
        <div class="mb-8">
            <span class="text-primary font-bold text-sm">
                KEDAI JAN ELON
            </span>

            <h1 class="text-3xl font-extrabold text-on-surface mt-2">
                Katalog Produk
            </h1>

            <p class="text-on-surface-muted mt-2">
                Temukan berbagai kebutuhan dapur dan rumah tangga.
            </p>
        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('products.index') }}"
              method="GET"
              class="bg-white border border-outline rounded-xl p-4 mb-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold mb-2">
                        Cari Produk
                    </label>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama produk..."
                        class="w-full rounded-lg border-outline-strong focus:border-primary focus:ring-primary"
                    >
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">
                        Kategori
                    </label>

                    <select
                        name="category"
                        class="w-full rounded-lg border-outline-strong focus:border-primary focus:ring-primary"
                    >
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $item)
                            <option
                                value="{{ $item->id }}"
                                @selected(request('category') == $item->id || (isset($category) && $category->id == $item->id))
                            >
                                {{ $item->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            <div class="flex gap-3 mt-4">
                <button type="submit"
                        class="bg-primary text-white px-6 py-3 rounded-lg font-bold hover:bg-green-800">
                    Cari Produk
                </button>

                <a href="{{ route('products.index') }}"
                   class="border border-outline px-6 py-3 rounded-lg font-bold hover:bg-surface">
                    Reset
                </a>
            </div>

        </form>

        {{-- JUMLAH PRODUK --}}
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-on-surface">
                Daftar Produk
            </h2>

            <span class="text-sm text-on-surface-muted">
                {{ $products->total() }} produk ditemukan
            </span>
        </div>

        {{-- DAFTAR PRODUK --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

            @forelse ($products as $product)

                <article class="bg-white rounded-xl border border-outline overflow-hidden hover:shadow-lg transition flex flex-col">

                    {{-- GAMBAR PRODUK --}}
                    <div class="aspect-square bg-green-50 overflow-hidden relative">

                        @if ($product->image)

                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition duration-300 hover:scale-105"
                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                            >

                        @endif

                        <div class="{{ $product->image ? 'hidden' : '' }} absolute inset-0 flex flex-col items-center justify-center bg-green-50">

                            <span class="material-symbols-outlined text-6xl text-green-700">
                                grocery
                            </span>

                            <p class="text-xs text-green-700 mt-2 font-medium">
                                Foto belum tersedia
                            </p>

                        </div>

                    </div>

                    <div class="p-4 flex flex-col flex-1">

                        {{-- KATEGORI --}}
                        <span class="text-xs text-primary font-bold">
                            {{ $product->category->name ?? 'Tanpa Kategori' }}
                        </span>

                        {{-- NAMA PRODUK --}}
                        <h3 class="font-bold text-on-surface mt-2">
                            {{ $product->name }}
                        </h3>

                        {{-- DESKRIPSI --}}
                        <p class="text-sm text-on-surface-muted mt-2 line-clamp-2">
                            {{ $product->description ?? 'Produk pilihan Kedai Jan Elon.' }}
                        </p>

                        <div class="mt-auto pt-4">

                            {{-- HARGA --}}
                            <p class="text-lg font-extrabold text-primary">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            {{-- STOK --}}
                            <p class="text-xs text-on-surface-muted mt-1">
                                Stok: {{ $product->stock }}
                            </p>

                            {{-- LIHAT DETAIL --}}
                            <a href="{{ route('products.show', $product->id) }}"
                               class="block text-center border border-primary text-primary rounded-lg py-3 mt-4 font-bold hover:bg-primary-tint transition">
                                Lihat Detail
                            </a>

                            {{-- TOMBOL BERDASARKAN STATUS LOGIN --}}
                            @if ($product->stock > 0)

                                @auth

                                    {{-- TAMBAH KERANJANG UNTUK PELANGGAN --}}
                                    @if (Auth::user()->role === 'pelanggan')

                                        <form action="{{ route('cart.add', $product->id) }}"
                                              method="POST"
                                              class="mt-2">

                                            @csrf

                                            <button type="submit"
                                                    class="w-full bg-primary text-white rounded-lg py-3 font-bold hover:bg-green-800 transition">

                                                <span class="material-symbols-outlined align-middle mr-1">
                                                    shopping_cart
                                                </span>

                                                Tambah ke Keranjang

                                            </button>

                                        </form>

                                    @endif

                                @else

                                    {{-- LOGIN UNTUK MEMBELI --}}
                                    <a href="{{ route('login') }}"
                                       class="block text-center bg-primary text-white rounded-lg py-3 mt-2 font-bold hover:bg-green-800 transition">

                                        <span class="material-symbols-outlined align-middle mr-1">
                                            login
                                        </span>

                                        Login untuk Membeli

                                    </a>

                                @endauth

                            @else

                                {{-- STOK HABIS --}}
                                <button type="button"
                                        disabled
                                        class="w-full bg-gray-200 text-gray-500 rounded-lg py-3 mt-2 font-bold cursor-not-allowed">

                                    Stok Habis

                                </button>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="col-span-full text-center bg-white rounded-xl border border-outline p-12">

                    <span class="material-symbols-outlined text-5xl text-primary">
                        search_off
                    </span>

                    <h3 class="font-bold text-lg mt-3">
                        Produk Tidak Ditemukan
                    </h3>

                    <p class="text-sm text-on-surface-muted mt-2">
                        Coba gunakan kata kunci atau kategori lainnya.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="mt-8">
            {{ $products->links() }}
        </div>

    </div>

</section>

@endsection