
@extends('public.layouts.app')

@section('title', 'Checkout - Kedai Jan Elon')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Checkout</h1>
        <p class="text-gray-500 mt-2">
            Lengkapi informasi untuk menyelesaikan pesanan.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Form Checkout --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border p-6">

            <h2 class="text-xl font-bold mb-6">Informasi Pesanan</h2>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Nama Pelanggan
                    </label>

                    <input type="text"
                           value="{{ auth()->user()->name }}"
                           readonly
                           class="w-full rounded-lg border-gray-300 bg-gray-100">
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-3">
                        Jenis Pesanan
                    </label>

                    <div class="space-y-3">

                        <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                            <input type="radio"
                                   name="order_type"
                                   value="pickup"
                                   {{ old('order_type', 'pickup') == 'pickup' ? 'checked' : '' }}
                                   onchange="toggleAddress()">

                            <div>
                                <p class="font-semibold">Ambil di Kedai (Pickup)</p>
                                <p class="text-sm text-gray-500">
                                    Pelanggan mengambil pesanan langsung di kedai.
                                </p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                            <input type="radio"
                                   name="order_type"
                                   value="delivery"
                                   {{ old('order_type') == 'delivery' ? 'checked' : '' }}
                                   onchange="toggleAddress()">

                            <div>
                                <p class="font-semibold">Antar ke Alamat (Delivery)</p>
                                <p class="text-sm text-gray-500">
                                    Pesanan dikirim ke alamat pelanggan.
                                </p>
                            </div>
                        </label>

                    </div>
                </div>

                <div id="address-field" class="mb-6 hidden">
                    <label class="block font-semibold mb-2">
                        Alamat Pengiriman
                    </label>

                    <textarea name="delivery_address"
                              rows="4"
                              class="w-full rounded-lg border-gray-300"
                              placeholder="Masukkan alamat lengkap...">{{ old('delivery_address') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Catatan Pesanan (Opsional)
                    </label>

                    <textarea name="notes"
                              rows="3"
                              class="w-full rounded-lg border-gray-300"
                              placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3 rounded-lg">
                    Buat Pesanan
                </button>

            </form>

        </div>

        {{-- Ringkasan Pesanan --}}
        <div class="bg-white rounded-xl shadow-sm border p-6 h-fit">

            <h2 class="text-xl font-bold mb-6">Ringkasan Pesanan</h2>

            <div class="space-y-4">

                @foreach ($cart as $item)
                    <div class="flex justify-between gap-3 border-b pb-3">

                        <div>
                            <p class="font-semibold">
                                {{ $item['name'] }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $item['quantity'] }} ×
                                Rp{{ number_format($item['price'], 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="font-semibold whitespace-nowrap">
                            Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                        </p>

                    </div>
                @endforeach

            </div>

            <div class="flex justify-between mt-6 pt-4 border-t">
                <span class="font-bold text-lg">Total</span>

                <span class="font-bold text-green-700 text-lg">
                    Rp{{ number_format($total, 0, ',', '.') }}
                </span>
            </div>

            <a href="{{ route('cart.index') }}"
               class="block text-center mt-5 text-green-700 hover:underline">
                Kembali ke Keranjang
            </a>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    function toggleAddress() {
        const selected = document.querySelector('input[name="order_type"]:checked');
        const addressField = document.getElementById('address-field');

        addressField.classList.toggle(
            'hidden',
            !selected || selected.value !== 'delivery'
        );
    }

    document.addEventListener('DOMContentLoaded', toggleAddress);
</script>
@endpush
