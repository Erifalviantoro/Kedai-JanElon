```blade
@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Pesanan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap transaksi pelanggan.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.orders.invoice', $order->id) }}"
               target="_blank"
               class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white">
                Cetak Invoice
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700">
                Kembali
            </a>
        </div>
    </div>

    {{-- INFORMASI PESANAN --}}
    <div class="grid gap-6 md:grid-cols-2">

        <div class="rounded-xl border bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-gray-800">
                Informasi Transaksi
            </h2>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Nomor Pesanan</span>
                    <span class="font-semibold">{{ $order->order_number }}</span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Tanggal</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Status</span>
                    <span class="font-semibold">{{ ucfirst($order->status) }}</span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Total Pembayaran</span>
                    <span class="font-bold text-green-700">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="rounded-xl border bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-gray-800">
                Informasi Pelanggan
            </h2>

            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Nama Pelanggan</p>
                    <p class="font-semibold">{{ $order->user->name }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-semibold">{{ $order->user->email }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR PRODUK --}}
    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">

        <div class="border-b px-6 py-5">
            <h2 class="text-lg font-bold text-gray-800">
                Produk yang Dipesan
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4 text-center">Jumlah</th>
                        <th class="px-6 py-4 text-right">Harga</th>
                        <th class="px-6 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-6 py-4 font-medium">
                                {{ $item->product_name }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                {{ $item->quantity }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right font-semibold">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr class="bg-gray-50">
                        <td colspan="3" class="px-6 py-4 text-right font-bold">
                            Total Pembayaran
                        </td>

                        <td class="px-6 py-4 text-right font-bold text-green-700">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

</div>
@endsection
```