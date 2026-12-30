@extends('public.layouts.app')

@section('title', 'Pembayaran - Kedai Jan Elon')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">

        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-4xl">
                    payments
                </span>
            </div>

            <h1 class="text-2xl font-bold text-gray-800">
                Pembayaran Pesanan
            </h1>

            <p class="text-gray-500 mt-2">
                Silakan selesaikan pembayaran pesanan Anda.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMASI PESANAN --}}
        <div class="bg-gray-50 rounded-xl p-5 mb-6">
            <h2 class="font-semibold text-gray-800 mb-4">
                Informasi Pesanan
            </h2>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Nomor Pesanan</span>
                    <span class="font-semibold text-gray-800 text-right">
                        {{ $order->order_number }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Jenis Pesanan</span>
                    <span class="font-medium text-gray-800">
                        {{ $order->order_type === 'pickup' ? 'Ambil di Kedai' : 'Delivery' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Total Belanja</span>
                    <span class="font-medium text-gray-800">
                        Rp{{ number_format($order->subtotal_amount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Diskon</span>
                    <span class="font-medium text-green-600">
                        - Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="border-t pt-3 flex justify-between gap-4">
                    <span class="font-bold text-gray-800">
                        Total Pembayaran
                    </span>
                    <span class="font-bold text-xl text-green-700">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- METODE PEMBAYARAN --}}
        <div class="border border-gray-200 rounded-xl p-5 mb-6">

            <h2 class="font-semibold text-gray-800 mb-4">
                Metode Pembayaran
            </h2>

            @if($order->payment_method === 'qris')

                <div class="text-center">
                    <div class="inline-flex items-center gap-2 bg-green-50 text-green-700 px-4 py-2 rounded-full mb-4">
                        <span class="material-symbols-outlined">qr_code_2</span>
                        <span class="font-semibold">Pembayaran QRIS</span>
                    </div>

                    <p class="text-gray-600 text-sm mb-4">
                        Silakan pindai kode QRIS resmi kedai melalui aplikasi pembayaran Anda.
                    </p>

                @if(file_exists(public_path('images/qris.jpeg')))
                    <div class="flex justify-center mt-6">
                        <div class="w-full max-w-md rounded-2xl border bg-white p-4 shadow-sm">
                            <img
                                src="{{ asset('images/qris.jpeg') }}"
                                alt="QRIS Kedai Jan Elon"
                                class="block w-full h-auto object-contain rounded-lg"
                            >
                        </div>
                    </div>
                @else
                    <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-5 text-center text-yellow-800">
                        Gambar QRIS belum tersedia. Silakan hubungi pengelola kedai.
                    </div>
                @endif

                    <p class="text-sm text-gray-500 mt-4">
                        Pastikan nominal pembayaran sesuai dengan total pesanan.
                    </p>
                </div>

            @elseif($order->payment_method === 'transfer')

                <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
                    <div class="flex items-center gap-2 text-blue-800 mb-3">
                        <span class="material-symbols-outlined">account_balance</span>
                        <span class="font-semibold">Transfer Bank</span>
                    </div>

                    <p class="text-sm text-gray-600">
                        Silakan transfer sesuai nominal pesanan ke rekening resmi kedai.
                    </p>

                    <div class="bg-white rounded-lg p-4 mt-4 space-y-2">
                        <p class="text-sm text-gray-500">
                            Informasi rekening akan ditampilkan setelah rekening kedai dikonfirmasi oleh pengelola.
                        </p>
                    </div>
                </div>

            @elseif($order->payment_method === 'cash')

                <div class="bg-orange-50 border border-orange-100 rounded-xl p-5">
                    <div class="flex items-center gap-2 text-orange-800 mb-3">
                        <span class="material-symbols-outlined">payments</span>
                        <span class="font-semibold">Pembayaran Tunai</span>
                    </div>

                    <p class="text-sm text-gray-700">
                        Silakan lakukan pembayaran tunai ketika mengambil pesanan di kedai.
                    </p>

                    <p class="text-sm text-gray-500 mt-2">
                        Pembayaran akan dikonfirmasi oleh pengelola setelah diterima.
                    </p>
                </div>

            @endif
        </div>

        {{-- STATUS PEMBAYARAN --}}
        <div class="bg-gray-50 rounded-xl p-5 mb-6">
            <h2 class="font-semibold text-gray-800 mb-3">
                Status Pembayaran
            </h2>

            @php
                $paymentStatuses = [
                    'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bg-yellow-100 text-yellow-700'],
                    'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-blue-100 text-blue-700'],
                    'berhasil' => ['Pembayaran Berhasil', 'bg-green-100 text-green-700'],
                    'ditolak' => ['Pembayaran Ditolak', 'bg-red-100 text-red-700'],
                ];

                $paymentInfo = $paymentStatuses[$order->payment_status]
                    ?? ['Status Tidak Diketahui', 'bg-gray-100 text-gray-700'];
            @endphp

            <span class="inline-flex px-4 py-2 rounded-full text-sm font-semibold {{ $paymentInfo[1] }}">
                {{ $paymentInfo[0] }}
            </span>

            @if($order->payment_note)
                <p class="text-sm text-red-600 mt-3">
                    Catatan pengelola: {{ $order->payment_note }}
                </p>
            @endif

            @if($order->payment_proof)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-2">
                        Bukti pembayaran yang dikirim:
                    </p>

                    <a
                        href="{{ asset('storage/' . $order->payment_proof) }}"
                        target="_blank"
                        class="text-green-700 underline text-sm"
                    >
                        Lihat bukti pembayaran
                    </a>
                </div>
            @endif
        </div>

        {{-- FORM UPLOAD BUKTI --}}
        @if(
            in_array($order->payment_method, ['qris', 'transfer']) &&
            in_array($order->payment_status, ['menunggu_pembayaran', 'ditolak'])
        )

            <form
                action="{{ route('checkout.submitPayment', $order->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="border border-gray-200 rounded-xl p-5"
            >
                @csrf

                <h2 class="font-semibold text-gray-800 mb-2">
                    Unggah Bukti Pembayaran
                </h2>

                <p class="text-sm text-gray-500 mb-4">
                    Unggah bukti transaksi yang sesuai dengan nominal pesanan.
                </p>

                <input
                    type="file"
                    name="payment_proof"
                    accept="image/png,image/jpeg"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3 text-sm"
                >

                <button
                    type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 rounded-xl mt-4 transition"
                >
                    Kirim Bukti Pembayaran
                </button>
            </form>

        @elseif($order->payment_status === 'menunggu_verifikasi')

            <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-xl p-4 text-sm">
                Bukti pembayaran sudah dikirim. Silakan tunggu pengelola melakukan verifikasi.
            </div>

        @elseif($order->payment_status === 'berhasil')

            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 text-sm">
                Pembayaran sudah berhasil diverifikasi. Terima kasih telah berbelanja di Kedai Jan Elon.
            </div>

        @endif

        <div class="mt-6 flex flex-col sm:flex-row gap-3">
            <a
                href="{{ route('orders.show', $order->id) }}"
                class="flex-1 text-center border border-gray-300 text-gray-700 font-semibold py-3 rounded-xl hover:bg-gray-50"
            >
                Lihat Detail Pesanan
            </a>

            <a
                href="{{ route('orders.index') }}"
                class="flex-1 text-center bg-gray-100 text-gray-700 font-semibold py-3 rounded-xl hover:bg-gray-200"
            >
                Riwayat Pesanan
            </a>
        </div>

    </div>
</div>
@endsection