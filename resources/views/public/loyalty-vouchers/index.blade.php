
@extends('public.layouts.app')

@section('title', 'Tukar Poin - Kedai Jan Elon')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Tukar Poin Loyalitas
        </h1>
        <p class="text-gray-500 mt-2">
            Tukarkan poin yang kamu kumpulkan dengan berbagai hadiah menarik.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- SALDO POIN --}}
    <div class="bg-green-700 rounded-2xl p-6 text-white mb-10">
        <p class="text-green-100 text-sm">
            Total Poin Anda
        </p>

        <h2 class="text-4xl font-extrabold mt-2">
            {{ number_format($totalPoints, 0, ',', '.') }}
            <span class="text-xl">Poin</span>
        </h2>

        <p class="text-green-100 text-sm mt-3">
            Kumpulkan poin dari pendaftaran dan transaksi pembelian.
        </p>
    </div>

    {{-- PILIHAN HADIAH --}}
    <div class="mb-10">
        <h2 class="text-xl font-bold text-gray-800 mb-5">
            Pilihan Hadiah
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- DISKON 5% --}}
            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <div class="text-3xl mb-3">🎟️</div>

                <h3 class="font-bold text-lg text-gray-800">
                    Diskon 5%
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    Diskon maksimal Rp10.000 untuk pembelian.
                </p>

                <p class="font-bold text-green-700 mt-4">
                    100 Poin
                </p>

                <form action="{{ route('loyalty-vouchers.redeem') }}"
                      method="POST"
                      class="mt-4">
                    @csrf
                    <input type="hidden" name="reward" value="diskon5">

                    <button type="submit"
                            @disabled($totalPoints < 100)
                            class="w-full rounded-lg px-4 py-2 font-semibold text-white
                            {{ $totalPoints >= 100
                                ? 'bg-green-700 hover:bg-green-800'
                                : 'bg-gray-400 cursor-not-allowed' }}">
                        Tukarkan Poin
                    </button>
                </form>
            </div>

            {{-- DISKON 10% --}}
            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <div class="text-3xl mb-3">🎁</div>

                <h3 class="font-bold text-lg text-gray-800">
                    Diskon 10%
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    Diskon maksimal Rp20.000 untuk pembelian.
                </p>

                <p class="font-bold text-green-700 mt-4">
                    200 Poin
                </p>

                <form action="{{ route('loyalty-vouchers.redeem') }}"
                      method="POST"
                      class="mt-4">
                    @csrf
                    <input type="hidden" name="reward" value="diskon10">

                    <button type="submit"
                            @disabled($totalPoints < 200)
                            class="w-full rounded-lg px-4 py-2 font-semibold text-white
                            {{ $totalPoints >= 200
                                ? 'bg-green-700 hover:bg-green-800'
                                : 'bg-gray-400 cursor-not-allowed' }}">
                        Tukarkan Poin
                    </button>
                </form>
            </div>

            {{-- GRATIS ONGKIR --}}
            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <div class="text-3xl mb-3">🚚</div>

                <h3 class="font-bold text-lg text-gray-800">
                    Gratis Ongkir
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    Potongan biaya pengiriman maksimal Rp10.000.
                </p>

                <p class="font-bold text-green-700 mt-4">
                    150 Poin
                </p>

                <form action="{{ route('loyalty-vouchers.redeem') }}"
                      method="POST"
                      class="mt-4">
                    @csrf
                    <input type="hidden" name="reward" value="gratisongkir">

                    <button type="submit"
                            @disabled($totalPoints < 150)
                            class="w-full rounded-lg px-4 py-2 font-semibold text-white
                            {{ $totalPoints >= 150
                                ? 'bg-green-700 hover:bg-green-800'
                                : 'bg-gray-400 cursor-not-allowed' }}">
                        Tukarkan Poin
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- DAFTAR VOUCHER --}}
    <div>
        <h2 class="text-xl font-bold text-gray-800 mb-5">
            Voucher Saya
        </h2>

        @forelse ($vouchers as $voucher)
            <div class="bg-white border rounded-xl p-5 mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <h3 class="font-bold text-gray-800 text-lg">
                        {{ $voucher->title }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Kode:
                        <span class="font-bold text-green-700">
                            {{ $voucher->code }}
                        </span>
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        Berlaku sampai:
                        {{ $voucher->expires_at?->format('d-m-Y H:i') ?? '-' }}
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        Poin ditukarkan:
                        {{ $voucher->points_used }} poin
                    </p>
                </div>

                <div>
                    @if ($voucher->is_used)
                        <span class="inline-block rounded-full bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-600">
                            Sudah Digunakan
                        </span>
                    @elseif ($voucher->expires_at && $voucher->expires_at->isPast())
                        <span class="inline-block rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-600">
                            Kedaluwarsa
                        </span>
                    @else
                        <span class="inline-block rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                            Aktif
                        </span>
                    @endif
                </div>

            </div>
        @empty
            <div class="bg-gray-50 border border-dashed rounded-xl p-8 text-center">
                <p class="text-gray-500">
                    Kamu belum memiliki voucher.
                </p>
            </div>
        @endforelse

    </div>

</div>
@endsection
