@extends('public.layouts.app')

@section('title', 'Detail Pesanan - Kedai Jan Elon')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    {{-- HEADER --}}
    <div class="mb-8">
        <a href="{{ route('orders.index') }}"
           class="text-green-700 hover:text-green-900 font-medium">
            ← Kembali ke Riwayat Pesanan
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-4">
            Detail Pesanan
        </h1>

        <p class="text-gray-500 mt-2">
            Informasi lengkap pesanan kamu.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $statusClass = match($order->status) {
            'menunggu' => 'bg-yellow-100 text-yellow-700',
            'diproses' => 'bg-blue-100 text-blue-700',
            'dikirim' => 'bg-purple-100 text-purple-700',
            'selesai' => 'bg-green-100 text-green-700',
            'dibatalkan' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };

        $paymentMethodLabels = [
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
            'cash' => 'Tunai / Cash',
        ];

        $paymentStatusLabels = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'berhasil' => 'Pembayaran Berhasil',
            'ditolak' => 'Pembayaran Ditolak',
        ];

        $paymentStatusClasses = [
            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
            'menunggu_verifikasi' => 'bg-blue-100 text-blue-700',
            'berhasil' => 'bg-green-100 text-green-700',
            'ditolak' => 'bg-red-100 text-red-700',
        ];

        $paymentMethod = $paymentMethodLabels[$order->payment_method] ?? 'Belum dipilih';
        $paymentStatus = $paymentStatusLabels[$order->payment_status] ?? 'Belum diketahui';
        $paymentClass = $paymentStatusClasses[$order->payment_status] ?? 'bg-gray-100 text-gray-700';
    @endphp

    {{-- INFORMASI UTAMA PESANAN --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">

        <div class="flex flex-col md:flex-row md:justify-between gap-4">
            <div>
                <p class="text-sm text-gray-500">Nomor Pesanan</p>

                <h2 class="text-xl font-bold text-gray-800">
                    {{ $order->order_number }}
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    {{ $order->created_at->format('d F Y, H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">
                    Status Pesanan
                </p>

                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusClass }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

    </div>

    {{-- INFORMASI PESANAN DAN PELANGGAN --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        {{-- INFORMASI PESANAN --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4">
                Informasi Pesanan
            </h3>

            <div class="space-y-3 text-sm">

                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Jenis Pesanan</span>

                    <span class="font-medium text-gray-800">
                        {{ $order->order_type === 'pickup' ? 'Ambil di Kedai' : 'Antar ke Alamat' }}
                    </span>
                </div>

                @if($order->order_type === 'delivery')
                    <div>
                        <p class="text-gray-500 mb-1">
                            Alamat Pengiriman
                        </p>

                        <p class="font-medium text-gray-800">
                            {{ $order->delivery_address }}
                        </p>
                    </div>
                @endif

                @if($order->notes)
                    <div>
                        <p class="text-gray-500 mb-1">Catatan</p>

                        <p class="font-medium text-gray-800">
                            {{ $order->notes }}
                        </p>
                    </div>
                @endif

            </div>
        </div>

        {{-- INFORMASI PELANGGAN --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4">
                Informasi Pelanggan
            </h3>

            <div class="space-y-3 text-sm">

                <div>
                    <p class="text-gray-500">Nama Pelanggan</p>

                    <p class="font-medium text-gray-800">
                        {{ $order->user->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Email</p>

                    <p class="font-medium text-gray-800">
                        {{ $order->user->email ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">

        <h3 class="text-xl font-bold text-gray-800 mb-5">
            Informasi Pembayaran
        </h3>

        <div class="space-y-4 text-sm">

            <div class="flex justify-between gap-4">
                <span class="text-gray-500">Metode Pembayaran</span>

                <span class="font-semibold text-gray-800">
                    {{ $paymentMethod }}
                </span>
            </div>

            <div class="flex justify-between items-center gap-4">
                <span class="text-gray-500">Status Pembayaran</span>

                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $paymentClass }}">
                    {{ $paymentStatus }}
                </span>
            </div>

            @if($order->paid_at)
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Tanggal Pembayaran</span>

                    <span class="font-medium text-gray-800">
                        {{ $order->paid_at->format('d-m-Y H:i') }}
                    </span>
                </div>
            @endif

            @if($order->verified_at)
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Tanggal Verifikasi</span>

                    <span class="font-medium text-gray-800">
                        {{ $order->verified_at->format('d-m-Y H:i') }}
                    </span>
                </div>
            @endif

        </div>

        {{-- BUKTI PEMBAYARAN --}}
        @if($order->payment_proof)
            <div class="border-t mt-5 pt-5">

                <h4 class="font-semibold text-gray-800 mb-3">
                    Bukti Pembayaran
                </h4>

                <a href="{{ asset('storage/' . $order->payment_proof) }}"
                   target="_blank"
                   class="inline-block">

                    <img
                        src="{{ asset('storage/' . $order->payment_proof) }}"
                        alt="Bukti Pembayaran"
                        class="max-w-full w-72 rounded-xl border shadow-sm"
                    >
                </a>

                <p class="text-xs text-gray-500 mt-2">
                    Klik gambar untuk melihat ukuran penuh.
                </p>

            </div>
        @endif

        {{-- CATATAN PEMBAYARAN --}}
        @if($order->payment_note)
            <div class="mt-5 rounded-lg border p-4
                {{ $order->payment_status === 'ditolak' ? 'bg-red-50 border-red-200' : 'bg-blue-50 border-blue-200' }}">

                <p class="font-semibold text-gray-800 mb-1">
                    Catatan Pengelola
                </p>

                <p class="text-sm text-gray-700">
                    {{ $order->payment_note }}
                </p>

            </div>
        @endif

        {{-- TOMBOL PEMBAYARAN --}}
        @if(
            in_array($order->payment_status, ['menunggu_pembayaran', 'ditolak'])
            && $order->status !== 'dibatalkan'
        )
            <div class="mt-6">

                @if($order->payment_status === 'ditolak')
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        Pembayaran sebelumnya ditolak. Silakan periksa catatan pengelola dan kirim ulang bukti pembayaran.
                    </div>
                @endif

                <a href="{{ route('checkout.payment', $order->id) }}"
                   class="inline-block w-full rounded-lg bg-green-700 hover:bg-green-800 text-white text-center font-semibold py-3">
                    {{ $order->payment_status === 'ditolak' ? 'Kirim Ulang Pembayaran' : 'Lakukan Pembayaran' }}
                </a>

            </div>

        @elseif($order->payment_status === 'menunggu_verifikasi')

            <div class="mt-6 rounded-lg bg-blue-50 border border-blue-200 p-4 text-sm text-blue-700">
                Bukti pembayaran sudah dikirim. Silakan tunggu verifikasi dari pengelola kedai.
            </div>

        @elseif($order->payment_status === 'berhasil')

            <div class="mt-6 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                Pembayaran telah berhasil dikonfirmasi.
            </div>

        @endif

    </div>

    {{-- PRODUK YANG DIPESAN --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">

        <h3 class="text-xl font-bold text-gray-800 mb-5">
            Produk yang Dipesan
        </h3>

        <div class="space-y-4">

            @foreach($order->orderItems as $item)
                <div class="flex justify-between items-center gap-4 border-b border-gray-100 pb-4">

                    <div>
                        <p class="font-semibold text-gray-800">
                            {{ $item->product->name ?? 'Produk tidak tersedia' }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $item->quantity }} ×
                            Rp{{ number_format($item->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <p class="font-semibold text-gray-800 whitespace-nowrap">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>

                </div>
            @endforeach

        </div>

        {{-- RINCIAN PEMBAYARAN --}}
        <div class="border-t border-gray-200 mt-5 pt-5">

            <h3 class="font-bold text-gray-800 mb-4">
                Rincian Pembayaran
            </h3>

            <div class="space-y-3 text-sm">

                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Subtotal</span>

                    <span class="font-medium text-gray-800">
                        Rp{{ number_format($order->subtotal_amount ?? $order->total_amount, 0, ',', '.') }}
                    </span>
                </div>

                @if($order->loyaltyVoucher)
                    <div class="bg-green-50 border border-green-100 rounded-lg p-4">

                        <p class="text-sm font-semibold text-green-800">
                            Voucher Digunakan
                        </p>

                        <p class="text-sm text-green-700 mt-1">
                            {{ $order->loyaltyVoucher->title }}
                        </p>

                        <p class="text-sm font-bold text-green-800 mt-1">
                            {{ $order->loyaltyVoucher->code }}
                        </p>

                    </div>
                @endif

                @if(($order->discount_amount ?? 0) > 0)
                    <div class="flex justify-between gap-4">

                        <span class="text-gray-500">
                            Potongan Harga
                        </span>

                        <span class="font-semibold text-red-600">
                            -Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                        </span>

                    </div>
                @endif

            </div>

            <div class="border-t border-gray-200 mt-5 pt-5 flex justify-between items-center gap-4">

                <span class="text-lg font-bold text-gray-800">
                    Total Pembayaran
                </span>

                <span class="text-2xl font-bold text-green-700">
                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                </span>

            </div>

        </div>

    </div>

    {{-- PEMBATALAN PESANAN --}}
    @if(
        in_array($order->status, ['menunggu', 'diproses'])
        && $order->payment_status !== 'berhasil'
    )
        <div class="mt-6 rounded-xl border border-red-200 bg-white p-6">

            <h3 class="font-bold text-gray-800">
                Pembatalan Pesanan
            </h3>

            <p class="text-sm text-gray-600 mt-2">
                Kamu masih dapat membatalkan pesanan ini selama pembayaran belum berhasil.
                Stok dan voucher akan diproses kembali oleh sistem.
            </p>

            @if(\Illuminate\Support\Facades\Route::has('orders.cancel'))
                <form action="{{ route('orders.cancel', $order->id) }}"
                      method="POST"
                      class="mt-4"
                      onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-3">
                        Batalkan Pesanan
                    </button>

                </form>
            @endif

        </div>
    @elseif($order->payment_status === 'berhasil' && in_array($order->status, ['menunggu', 'diproses']))
        <div class="mt-6 rounded-xl border border-yellow-200 bg-yellow-50 p-5">

            <p class="font-semibold text-yellow-800">
                Pesanan sudah dibayar.
            </p>

            <p class="text-sm text-yellow-700 mt-1">
                Pembatalan memerlukan proses pengembalian dana melalui pengelola kedai.
            </p>

        </div>
    @endif

    {{-- TOMBOL BELANJA LAGI --}}
    <div class="mt-6 text-center">

        <a href="{{ route('products.index') }}"
           class="inline-block bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-semibold">
            Belanja Lagi
        </a>

    </div>

</div>
@endsection