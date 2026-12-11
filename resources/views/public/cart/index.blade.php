
@extends('public.layouts.app')

@section('title', 'Keranjang Belanja - Kedai Jan Elon')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-12">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            Keranjang Belanja
        </h1>
        <p class="text-gray-500 mt-2">
            Periksa kembali produk yang ingin Anda beli.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if (count($cart) > 0)

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Daftar Produk --}}
            <div class="lg:col-span-2 space-y-4">

                @foreach ($cart as $id => $item)
                    <div class="bg-white border rounded-xl p-5 flex flex-col md:flex-row gap-5">

                        {{-- Foto --}}
                        <div class="w-full md:w-32 h-32 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if (!empty($item['image']))
                                <img src="{{ asset('storage/' . $item['image']) }}"
                                     alt="{{ $item['name'] }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">
                                    Tidak ada foto
                                </div>
                            @endif
                        </div>

                        {{-- Informasi --}}
                        <div class="flex-1">

                            <h3 class="font-bold text-lg text-gray-900">
                                {{ $item['name'] }}
                            </h3>

                            <p class="text-green-700 font-semibold mt-2">
                                Rp{{ number_format($item['price'], 0, ',', '.') }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                Subtotal:
                                Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 mt-4">

                                {{-- Update Jumlah --}}
                                <form action="{{ route('cart.update', $id) }}"
                                      method="POST"
                                      class="flex items-center gap-2">

                                    @csrf
                                    @method('PATCH')

                                    <input type="number"
                                           name="quantity"
                                           value="{{ $item['quantity'] }}"
                                           min="1"
                                           class="border rounded-lg px-3 py-2 w-20">

                                    <button type="submit"
                                            class="text-sm bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">
                                        Update
                                    </button>
                                </form>

                                {{-- Hapus Produk --}}
                                <form action="{{ route('cart.remove', $id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus produk ini dari keranjang?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-sm text-red-600 hover:text-red-800">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            {{-- Ringkasan Belanja --}}
            <div class="bg-gray-50 border rounded-xl p-6 h-fit">

                <h2 class="text-xl font-bold mb-6">
                    Ringkasan Belanja
                </h2>

                <div class="flex justify-between mb-4 text-gray-600">
                    <span>Total produk</span>
                    <span>{{ collect($cart)->sum('quantity') }} item</span>
                </div>

                <div class="border-t pt-4 flex justify-between font-bold text-lg">
                    <span>Total Harga</span>
                    <span class="text-green-700">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <a href="{{ route('checkout.index') }}"
                class="block w-full text-center bg-green-700 hover:bg-green-800 text-white font-bold py-3 rounded-lg">
                    Lanjut ke Checkout
                </a>

                <p class="text-xs text-gray-500 mt-3 text-center">
                    Fitur checkout akan dibuat pada tahap berikutnya.
                </p>

                <a href="{{ route('products.index') }}"
                   class="block text-center text-green-700 font-semibold mt-5 hover:underline">
                    ← Lanjut Belanja
                </a>

            </div>
        </div>

    @else

        {{-- Keranjang Kosong --}}
        <div class="bg-gray-50 rounded-2xl p-12 text-center">

            <div class="text-6xl mb-5">🛒</div>

            <h2 class="text-2xl font-bold text-gray-800 mb-3">
                Keranjang Anda Masih Kosong
            </h2>

            <p class="text-gray-500 mb-6">
                Silakan pilih produk terlebih dahulu untuk mulai berbelanja.
            </p>

            <a href="{{ route('products.index') }}"
               class="inline-block bg-green-700 text-white px-8 py-3 rounded-lg hover:bg-green-800">
                Mulai Belanja
            </a>

        </div>

    @endif

</section>
@endsection
