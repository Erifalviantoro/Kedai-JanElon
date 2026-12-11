
@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Pelanggan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi pelanggan dan riwayat pesanannya.
            </p>
        </div>

        <a href="{{ route('admin.customers.index') }}"
           class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Kembali
        </a>
    </div>

    {{-- Informasi Pelanggan --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="mb-5 text-lg font-bold text-gray-800">
            Informasi Pelanggan
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Nama Lengkap</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $customer->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $customer->email }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Bergabung</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $customer->created_at?->format('d F Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Total Pesanan</p>
                <p class="mt-1 font-semibold text-green-700">
                    {{ $customer->orders_count }} pesanan
                </p>
            </div>

        </div>

    </div>

    {{-- Riwayat Pesanan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-800">
                Riwayat Pesanan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar transaksi yang pernah dilakukan pelanggan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nomor Pesanan</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($orders as $order)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-600">
                                {{ $orders->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $order->order_number }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $statusClass = match ($order->status) {
                                        'menunggu' => 'bg-yellow-100 text-yellow-700',
                                        'diproses' => 'bg-blue-100 text-blue-700',
                                        'dikirim' => 'bg-purple-100 text-purple-700',
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'dibatalkan' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                Pelanggan belum memiliki pesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="border-t border-gray-100 px-6 py-4">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection
