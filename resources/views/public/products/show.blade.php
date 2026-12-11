
@extends('public.layouts.app')

@section('title', $product->name . ' - Kedai Jan Elon')

@section('content')

<section class="bg-surface py-12">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- KEMBALI KE PRODUK --}}
        <div class="mb-8">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 text-primary font-semibold hover:underline">

                <span class="material-symbols-outlined">
                    arrow_back
                </span>

                Kembali ke Produk

            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            {{-- FOTO PRODUK --}}
            <div class="bg-primary-tint rounded-2xl overflow-hidden border border-outline">

                @if ($product->image)

                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-96 md:h-[500px] object-cover">

                @else

                    <div class="w-full h-96 md:h-[500px] flex flex-col items-center justify-center text-primary">

                        <span class="material-symbols-outlined text-7xl">
                            grocery
                        </span>

                        <p class="mt-3 font-semibold">
                            Foto belum tersedia
                        </p>

                    </div>

                @endif

            </div>


            {{-- INFORMASI PRODUK --}}
            <div class="flex flex-col justify-center">

                {{-- KATEGORI --}}
                <p class="text-sm text-primary font-bold mb-3">
                    {{ $product->category->name ?? 'Tanpa Kategori' }}
                </p>

                {{-- NAMA PRODUK --}}
                <h1 class="text-3xl md:text-4xl font-extrabold text-on-surface mb-4">
                    {{ $product->name }}
                </h1>

                {{-- HARGA --}}
                <p class="text-3xl font-extrabold text-primary mb-6">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </p>

                {{-- DESKRIPSI --}}
                <div class="mb-6">

                    <h2 class="font-bold text-on-surface mb-2">
                        Deskripsi Produk
                    </h2>

                    <p class="text-on-surface-muted leading-relaxed">
                        {{ $product->description ?? 'Belum ada deskripsi produk.' }}
                    </p>

                </div>

                {{-- INFORMASI STOK --}}
                <div class="mb-8 p-4 rounded-xl border border-outline bg-white">

                    <div class="flex items-center justify-between">

                        <span class="font-semibold text-on-surface">
                            Ketersediaan Stok
                        </span>

                        @if ($product->stock > 0)

                            <span class="text-green-700 font-bold">
                                {{ $product->stock }} tersedia
                            </span>

                        @else

                            <span class="text-red-600 font-bold">
                                Stok Habis
                            </span>

                        @endif

                    </div>

                </div>


                {{-- FORM TAMBAH KERANJANG --}}
                @if ($product->stock > 0)

                    @auth

                        @if (Auth::user()->role === 'pelanggan')

                            <form action="{{ route('cart.add', $product->id) }}"
                                  method="POST"
                                  class="space-y-5">

                                @csrf

                                {{-- JUMLAH --}}
                                <div>

                                    <label for="quantity"
                                           class="block font-bold text-on-surface mb-2">

                                        Jumlah Produk

                                    </label>

                                    <input type="number"
                                           id="quantity"
                                           name="quantity"
                                           value="1"
                                           min="1"
                                           max="{{ $product->stock }}"
                                           class="border border-outline-strong rounded-lg px-4 py-3 w-28 focus:border-primary focus:ring-primary"
                                           required>

                                    @error('quantity')
                                        <p class="text-red-600 text-sm mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- TOMBOL TAMBAH --}}
                                <button type="submit"
                                        class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-primary text-white px-8 py-3 rounded-lg font-bold hover:bg-green-800 transition">

                                    <span class="material-symbols-outlined">
                                        shopping_cart
                                    </span>

                                    Tambahkan ke Keranjang

                                </button>

                            </form>

                        @endif

                    @else

                        {{-- BELUM LOGIN --}}
                        <div class="bg-primary-tint border border-outline rounded-xl p-5">

                            <p class="font-semibold text-on-surface mb-3">
                                Silakan login terlebih dahulu untuk membeli produk ini.
                            </p>

                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-2 bg-primary text-white px-8 py-3 rounded-lg font-bold hover:bg-green-800 transition">

                                <span class="material-symbols-outlined">
                                    login
                                </span>

                                Login untuk Membeli

                            </a>

                        </div>

                    @endauth

                @else

                    {{-- STOK HABIS --}}
                    <button type="button"
                            disabled
                            class="w-full md:w-auto bg-gray-300 text-gray-500 px-8 py-3 rounded-lg font-bold cursor-not-allowed">

                        <span class="material-symbols-outlined align-middle mr-1">
                            remove_shopping_cart
                        </span>

                        Stok Habis

                    </button>

                @endif

                {{-- KEMBALI --}}
                <div class="mt-6">

                    <a href="{{ route('products.index') }}"
                       class="text-primary font-semibold hover:underline">

                        ← Lihat Produk Lainnya

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
