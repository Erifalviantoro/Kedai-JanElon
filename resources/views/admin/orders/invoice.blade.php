```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice {{ $order->order_number }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }

            .invoice-container {
                box-shadow: none !important;
                margin: 0 auto !important;
                max-width: 100% !important;
                border: none !important;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>

<body class="bg-gray-100 p-6">

    {{-- TOMBOL --}}
    <div class="no-print mx-auto mb-5 flex max-w-3xl justify-end gap-3">

        <button onclick="window.print()"
            class="rounded-lg bg-green-700 px-5 py-2.5 font-semibold text-white hover:bg-green-800">
            Cetak Invoice
        </button>

        <a href="{{ route('admin.orders.index') }}"
            class="rounded-lg bg-gray-600 px-5 py-2.5 font-semibold text-white hover:bg-gray-700">
            Kembali
        </a>

    </div>

    <div class="invoice-container mx-auto max-w-3xl rounded-xl bg-white p-8 shadow-sm">

        {{-- HEADER --}}
        <div class="flex justify-between border-b pb-6">

            <div>
                <h1 class="text-2xl font-bold text-green-800">
                    KEDAI JAN ELON
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Invoice Transaksi Pelanggan
                </p>
            </div>

            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-800">
                    INVOICE
                </h2>

                <p class="mt-2 text-sm text-gray-600">
                    {{ $order->order_number }}
                </p>

                <p class="text-sm text-gray-600">
                    {{ $order->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

        </div>

        {{-- INFORMASI PELANGGAN DAN PESANAN --}}
        <div class="grid grid-cols-2 gap-6 py-6">

            <div>
                <h3 class="mb-2 font-bold text-gray-800">
                    Informasi Pelanggan
                </h3>

                <p class="text-sm text-gray-600">
                    {{ $order->user->name ?? '-' }}
                </p>

                <p class="text-sm text-gray-600">
                    {{ $order->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <h3 class="mb-2 font-bold text-gray-800">
                    Informasi Pesanan
                </h3>

                <p class="text-sm text-gray-600">
                    Status:
                    <span class="font-semibold">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>

                <p class="text-sm text-gray-600">
                    Jenis Pesanan:
                    {{ $order->order_type === 'pickup' ? 'Ambil di Toko' : 'Antar ke Alamat' }}
                </p>

                @if($order->order_type === 'delivery')
                    <p class="mt-1 text-sm text-gray-600">
                        Alamat: {{ $order->delivery_address ?? '-' }}
                    </p>
                @endif

                @if($order->notes)
                    <p class="mt-1 text-sm text-gray-600">
                        Catatan: {{ $order->notes }}
                    </p>
                @endif
            </div>

        </div>

        {{-- DAFTAR PRODUK --}}
        <h3 class="mb-3 font-bold text-gray-800">
            Daftar Produk
        </h3>

        <table class="w-full border-collapse text-sm">

            <thead>
                <tr class="border-y bg-gray-50">
                    <th class="px-3 py-3 text-left">Produk</th>
                    <th class="px-3 py-3 text-center">Jumlah</th>
                    <th class="px-3 py-3 text-right">Harga</th>
                    <th class="px-3 py-3 text-right">Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @forelse($order->orderItems as $item)

                    <tr class="border-b">

                        <td class="px-3 py-3">
                            {{ $item->product->name ?? 'Produk tidak tersedia' }}
                        </td>

                        <td class="px-3 py-3 text-center">
                            {{ $item->quantity }}
                        </td>

                        <td class="px-3 py-3 text-right">
                            Rp{{ number_format($item->price, 0, ',', '.') }}
                        </td>

                        <td class="px-3 py-3 text-right">
                            Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="px-3 py-6 text-center text-gray-500">
                            Tidak ada produk dalam pesanan ini.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        {{-- RINCIAN PEMBAYARAN --}}
        <div class="mt-6 flex justify-end">

            <div class="w-72">

                <h3 class="mb-3 font-bold text-gray-800">
                    Rincian Pembayaran
                </h3>

                <div class="space-y-3 text-sm">

                    {{-- SUBTOTAL --}}
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-600">
                            Subtotal Produk
                        </span>

                        <span class="font-medium">
                            Rp{{ number_format($order->subtotal_amount ?? $order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- VOUCHER --}}
                    @if($order->loyaltyVoucher)

                        <div class="border-t pt-3">

                            <p class="font-semibold text-green-700">
                                Voucher Digunakan
                            </p>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ $order->loyaltyVoucher->title }}
                            </p>

                            <p class="font-bold text-green-700">
                                {{ $order->loyaltyVoucher->code }}
                            </p>

                        </div>

                    @endif

                    {{-- DISKON --}}
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-600">
                            Potongan Diskon
                        </span>

                        <span class="font-semibold text-red-600">
                            -Rp{{ number_format($order->discount_amount ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- TOTAL --}}
                    <div class="flex justify-between border-t pt-4 text-lg font-bold">

                        <span>Total Pembayaran</span>

                        <span class="text-green-800">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>

                    </div>

                </div>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="mt-12 border-t pt-6 text-center">

            <p class="font-semibold text-gray-800">
                Terima kasih telah berbelanja!
            </p>

            <p class="mt-1 text-sm text-gray-500">
                Kedai Jan Elon
            </p>

            <p class="mt-3 text-xs text-gray-400">
                Invoice ini merupakan bukti transaksi yang diterbitkan oleh sistem Kedai Jan Elon.
            </p>

        </div>

    </div>

</body>
</html>