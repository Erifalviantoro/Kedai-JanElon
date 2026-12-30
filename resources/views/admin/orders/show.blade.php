@extends('admin.layouts.app')

@section('title', 'Detail Pesanan - Kedai Jan Elon')

@section('content')

@php
    $statusClass = match($order->status) {
        'menunggu' => 'bg-yellow-100 text-yellow-700',
        'diproses' => 'bg-blue-100 text-blue-700',
        'dikirim' => 'bg-purple-100 text-purple-700',
        'selesai' => 'bg-green-100 text-green-700',
        'dibatalkan' => 'bg-red-100 text-red-700',
        default => 'bg-gray-100 text-gray-700',
    };

    $paymentStatuses = [
        'menunggu_pembayaran' => [
            'Menunggu Pembayaran',
            'bg-yellow-100 text-yellow-700'
        ],
        'menunggu_verifikasi' => [
            'Menunggu Verifikasi',
            'bg-blue-100 text-blue-700'
        ],
        'berhasil' => [
            'Pembayaran Berhasil',
            'bg-green-100 text-green-700'
        ],
        'ditolak' => [
            'Pembayaran Ditolak',
            'bg-red-100 text-red-700'
        ],
    ];

    $paymentInfo = $paymentStatuses[$order->payment_status]
        ?? ['Tidak Diketahui', 'bg-gray-100 text-gray-700'];
@endphp

{{-- HEADER --}}
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>
        <h1 class="text-2xl font-extrabold text-gray-800">
            Detail Pesanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Informasi lengkap pesanan dan pembayaran pelanggan.
        </p>
    </div>

    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-gray-100 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-200">

        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali

    </a>

</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-700">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-700">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-700">
        <p class="font-semibold mb-2">Terjadi kesalahan:</p>

        <ul class="list-disc pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- INFORMASI PESANAN --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            Informasi Pesanan
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-gray-500">Nomor Pesanan</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $order->order_number }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Pesanan</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $order->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jenis Pesanan</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $order->order_type === 'pickup' ? 'Ambil di Kedai' : 'Delivery' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Pesanan</p>

                <div class="mt-2">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            @if($order->delivery_address)
                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500">Alamat Pengiriman</p>
                    <p class="font-medium text-gray-800 mt-1">
                        {{ $order->delivery_address }}
                    </p>
                </div>
            @endif

            @if($order->notes)
                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500">Catatan</p>
                    <p class="font-medium text-gray-800 mt-1">
                        {{ $order->notes }}
                    </p>
                </div>
            @endif

        </div>
    </div>

    {{-- INFORMASI PELANGGAN --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            Informasi Pelanggan
        </h2>

        <p class="text-sm text-gray-500">Nama Pelanggan</p>
        <p class="font-semibold text-gray-800 mt-1">
            {{ $order->user->name ?? 'Pelanggan' }}
        </p>

        <p class="text-sm text-gray-500 mt-5">Email</p>
        <p class="font-medium text-gray-800 mt-1 break-all">
            {{ $order->user->email ?? '-' }}
        </p>

    </div>

</div>

{{-- DAFTAR PRODUK --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm mt-6 overflow-hidden">

    <div class="p-6 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-800">
            Produk yang Dipesan
        </h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Jumlah</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Subtotal</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($order->orderItems as $item)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $item->product->name ?? 'Produk tidak tersedia' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->quantity }}
                        </td>

                        <td class="px-6 py-4">
                            Rp{{ number_format($item->price, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 font-semibold">
                            Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada produk dalam pesanan ini.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

    {{-- RINCIAN PEMBAYARAN --}}
    <div class="border-t border-gray-100 bg-gray-50 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            Rincian Pembayaran
        </h2>

        <div class="ml-auto max-w-md space-y-3">

            <div class="flex justify-between gap-4 text-sm">
                <span class="text-gray-600">Subtotal Produk</span>

                <span class="font-semibold text-gray-800">
                    Rp{{ number_format($order->subtotal_amount ?? $order->total_amount, 0, ',', '.') }}
                </span>
            </div>

            @if($order->loyaltyVoucher)
                <div class="rounded-lg bg-green-50 p-3">
                    <p class="text-sm font-semibold text-green-700">
                        Voucher Digunakan
                    </p>

                    <p class="mt-1 text-sm text-gray-700">
                        {{ $order->loyaltyVoucher->title }}
                    </p>

                    <p class="text-xs text-gray-500">
                        Kode: {{ $order->loyaltyVoucher->code }}
                    </p>
                </div>
            @endif

            <div class="flex justify-between gap-4 text-sm">
                <span class="text-gray-600">Potongan Diskon</span>

                <span class="font-semibold text-red-600">
                    -Rp{{ number_format($order->discount_amount ?? 0, 0, ',', '.') }}
                </span>
            </div>

            <div class="border-t border-gray-200 pt-4 flex justify-between gap-4">
                <span class="font-bold text-gray-800">
                    Total Pembayaran
                </span>

                <span class="text-xl font-extrabold text-green-700">
                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                </span>
            </div>

        </div>

    </div>

</div>

{{-- VERIFIKASI PEMBAYARAN --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm mt-6 p-6">

    <h2 class="text-lg font-bold text-gray-800 mb-5">
        Verifikasi Pembayaran
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">

        <div>
            <p class="text-sm text-gray-500">Metode Pembayaran</p>

            <p class="font-semibold text-gray-800 mt-1">
                @switch($order->payment_method)
                    @case('qris')
                        QRIS
                        @break

                    @case('transfer')
                        Transfer Bank
                        @break

                    @case('cash')
                        Tunai
                        @break

                    @default
                        Belum ditentukan
                @endswitch
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Status Pembayaran</p>

            <div class="mt-2">
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $paymentInfo[1] }}">
                    {{ $paymentInfo[0] }}
                </span>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-500">Waktu Pengiriman Bukti</p>

            <p class="font-medium text-gray-800 mt-1">
                {{ $order->paid_at ? $order->paid_at->format('d-m-Y H:i') : '-' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Waktu Verifikasi</p>

            <p class="font-medium text-gray-800 mt-1">
                {{ $order->verified_at ? $order->verified_at->format('d-m-Y H:i') : '-' }}
            </p>
        </div>

        @if($order->verifier)
            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Diverifikasi Oleh</p>

                <p class="font-medium text-gray-800 mt-1">
                    {{ $order->verifier->name }}
                </p>
            </div>
        @endif

    </div>

    {{-- GAMBAR BUKTI PEMBAYARAN --}}
    @if($order->payment_proof)

        <div class="border-t border-gray-100 pt-5 mb-6">

            <h3 class="font-semibold text-gray-800 mb-3">
                Bukti Pembayaran Pelanggan
            </h3>

            <a
                href="{{ asset('storage/' . $order->payment_proof) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-block"
            >
                <img
                    src="{{ asset('storage/' . $order->payment_proof) }}"
                    alt="Bukti Pembayaran"
                    class="max-w-full w-80 max-h-96 object-contain rounded-xl border border-gray-200"
                >
            </a>

            <p class="text-xs text-gray-500 mt-2">
                Klik gambar untuk melihat ukuran penuh.
            </p>

        </div>

    @endif

    {{-- CATATAN PEMBAYARAN --}}
    @if($order->payment_note)

        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 mb-6">
            <p class="text-sm font-semibold text-gray-700">
                Catatan Pembayaran
            </p>

            <p class="text-sm text-gray-600 mt-1">
                {{ $order->payment_note }}
            </p>
        </div>

    @endif

    {{-- TOMBOL VERIFIKASI QRIS / TRANSFER --}}
    @if(
        in_array($order->payment_method, ['qris', 'transfer'])
        && $order->payment_status === 'menunggu_verifikasi'
        && $order->payment_proof
    )

        <div class="border-t border-gray-100 pt-5">

            <div class="rounded-xl bg-yellow-50 border border-yellow-200 p-4 mb-5">
                <p class="text-sm text-yellow-800">
                    Periksa bukti pembayaran dan cocokkan nominal serta transaksi melalui kanal pembayaran resmi sebelum menyetujui pembayaran.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">

                {{-- VERIFIKASI BERHASIL --}}
                <form
                    action="{{ route('admin.orders.verifyPayment', $order->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah pembayaran sudah benar-benar diterima dan ingin diverifikasi?')"
                    class="flex-1"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800"
                    >
                        <span class="material-symbols-outlined align-middle mr-1">check_circle</span>
                        Verifikasi Pembayaran
                    </button>
                </form>

            </div>

            {{-- TOLAK PEMBAYARAN --}}
            <form
                action="{{ route('admin.orders.rejectPayment', $order->id) }}"
                method="POST"
                class="mt-5 border-t border-gray-100 pt-5"
            >
                @csrf
                @method('PATCH')

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Alasan Penolakan Pembayaran
                </label>

                <textarea
                    name="payment_note"
                    rows="3"
                    required
                    maxlength="1000"
                    placeholder="Contoh: Nominal pembayaran tidak sesuai dengan total pesanan."
                    class="w-full rounded-xl border border-gray-300 p-3 text-sm focus:border-red-500 focus:ring-red-500"
                >{{ old('payment_note') }}</textarea>

                <button
                    type="submit"
                    onclick="return confirm('Apakah Anda yakin ingin menolak pembayaran ini?')"
                    class="mt-3 rounded-xl bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700"
                >
                    <span class="material-symbols-outlined align-middle mr-1">cancel</span>
                    Tolak Pembayaran
                </button>

            </form>

        </div>

    @endif

    {{-- KONFIRMASI PEMBAYARAN TUNAI --}}
    @if(
        $order->payment_method === 'cash'
        && $order->payment_status === 'menunggu_pembayaran'
    )

        <div class="border-t border-gray-100 pt-5">

            <div class="rounded-xl bg-orange-50 border border-orange-200 p-4 mb-5">
                <p class="text-sm text-orange-800">
                    Pastikan uang tunai sudah benar-benar diterima dari pelanggan sebelum melakukan konfirmasi.
                </p>
            </div>

            <form
                action="{{ route('admin.orders.confirmCashPayment', $order->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah uang tunai sudah diterima?')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="rounded-xl bg-orange-600 px-5 py-3 font-semibold text-white hover:bg-orange-700"
                >
                    <span class="material-symbols-outlined align-middle mr-1">payments</span>
                    Konfirmasi Pembayaran Tunai
                </button>
            </form>

        </div>

    @endif

    {{-- PEMBAYARAN SELESAI --}}
    @if($order->payment_status === 'berhasil')

        <div class="border-t border-gray-100 pt-5">
            <div class="rounded-xl bg-green-50 border border-green-200 p-4 text-green-800">
                <p class="font-semibold">
                    <span class="material-symbols-outlined align-middle mr-1">verified</span>
                    Pembayaran Telah Dikonfirmasi
                </p>

                <p class="text-sm mt-1">
                    Pembayaran pesanan ini sudah berhasil diverifikasi oleh pengelola.
                </p>
            </div>
        </div>

    @endif

</div>

{{-- INFORMASI PEMBATALAN --}}
@if($order->status === 'dibatalkan')

    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-5">

        <h3 class="font-bold text-red-700">
            Pesanan Dibatalkan
        </h3>

        <p class="mt-1 text-sm text-red-600">
            Pesanan ini telah dibatalkan. Sistem telah menjalankan proses pengembalian stok produk dan memeriksa pengembalian voucher pelanggan.
        </p>

    </div>

@endif

@endsection