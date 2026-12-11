
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - Kedai Jan Elon')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-extrabold text-gray-800">
        Dashboard Admin
    </h1>
    <p class="text-gray-500 mt-2">
        Selamat datang di halaman pengelolaan Kedai Jan Elon.
    </p>
</div>

<!-- RINGKASAN PESANAN -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <p class="text-sm text-gray-500 font-medium">Total Pesanan</p>
            <span class="material-symbols-outlined text-green-700">receipt_long</span>
        </div>
        <h2 class="text-3xl font-extrabold text-gray-800 mt-4">
            {{ $totalPesanan }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">Seluruh pesanan pelanggan</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <p class="text-sm text-gray-500 font-medium">Menunggu</p>
            <span class="material-symbols-outlined text-yellow-600">schedule</span>
        </div>
        <h2 class="text-3xl font-extrabold text-yellow-600 mt-4">
            {{ $pesananMenunggu }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">Pesanan belum diproses</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <p class="text-sm text-gray-500 font-medium">Diproses</p>
            <span class="material-symbols-outlined text-blue-600">inventory</span>
        </div>
        <h2 class="text-3xl font-extrabold text-blue-600 mt-4">
            {{ $pesananDiproses }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">Pesanan sedang diproses</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <p class="text-sm text-gray-500 font-medium">Selesai</p>
            <span class="material-symbols-outlined text-green-600">check_circle</span>
        </div>
        <h2 class="text-3xl font-extrabold text-green-600 mt-4">
            {{ $pesananSelesai }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">Pesanan telah selesai</p>
    </div>

</div>

<!-- PESANAN TERBARU -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h2 class="font-bold text-lg text-gray-800">
                Pesanan Terbaru
            </h2>
            {{-- PRODUK STOK MENIPIS --}}
            <div class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h2 class="text-lg font-bold text-gray-800">
                        Produk dengan Stok Menipis
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Daftar produk dengan persediaan 5 atau kurang.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Nama Produk</th>
                                <th class="px-6 py-4">Stok Tersisa</th>
                                <th class="px-6 py-4">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($stokMenipis as $index => $produk)
                                <tr>
                                    <td class="px-6 py-4">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $produk->name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $produk->stock }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Stok Menipis
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Semua produk memiliki stok yang cukup.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
            <p class="text-sm text-gray-500 mt-1">
                Lima pesanan yang terakhir masuk.
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="text-sm font-semibold text-green-700 hover:text-green-900">
            Lihat Semua
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Nomor Pesanan</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesananTerbaru as $order)
                    <tr class="border-t border-gray-100 hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>

                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $order->order_number }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $order->user->name ?? 'Pelanggan' }}
                        </td>

                        <td class="px-6 py-4">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold
                                @if($order->status === 'menunggu') bg-yellow-100 text-yellow-700
                                @elseif($order->status === 'diproses') bg-blue-100 text-blue-700
                                @elseif($order->status === 'dikirim') bg-purple-100 text-purple-700
                                @elseif($order->status === 'selesai') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $order->created_at->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
