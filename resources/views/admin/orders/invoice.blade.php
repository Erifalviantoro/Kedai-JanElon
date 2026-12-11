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
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>

<body class="bg-gray-100 p-6">

    <div class="no-print mx-auto mb-5 flex max-w-3xl justify-end gap-3">
        <button onclick="window.print()"
            class="rounded-lg bg-green-700 px-5 py-2.5 font-semibold text-white">
            Cetak Invoice
        </button>

        <a href="{{ route('admin.orders.index') }}"
            class="rounded-lg bg-gray-600 px-5 py-2.5 font-semibold text-white">
            Kembali
        </a>
    </div>

    <div class="mx-auto max-w-3xl rounded-xl bg-white p-8 shadow-sm">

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

        <div class="grid grid-cols-2 gap-6 py-6">
            <div>
                <h3 class="mb-2 font-bold text-gray-800">
                    Informasi Pelanggan
                </h3>

                <p class="text-sm text-gray-600">
                    {{ $order->user->name }}
                </p>

                <p class="text-sm text-gray-600">
                    {{ $order->user->email }}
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
                    Nomor Pesanan:
                    {{ $order->order_number }}
                </p>
            </div>
        </div>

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
                @foreach ($order->items as $item)
                    <tr class="border-b">
                        <td class="px-3 py-3">
                            {{ $item->product_name }}
                        </td>

                        <td class="px-3 py-3 text-center">
                            {{ $item->quantity }}
                        </td>

                        <td class="px-3 py-3 text-right">
                            Rp{{ number_format($item->price, 0, ',', '.') }}
                        </td>

                        <td class="px-3 py-3 text-right">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex justify-end">
            <div class="w-64">
                <div class="flex justify-between border-t pt-4 text-lg font-bold">
                    <span>Total</span>

                    <span class="text-green-800">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="mt-12 border-t pt-6 text-center">
            <p class="font-semibold text-gray-800">
                Terima kasih telah berbelanja!
            </p>

            <p class="mt-1 text-sm text-gray-500">
                Kedai Jan Elon
            </p>
        </div>

    </div>

</body>
</html>