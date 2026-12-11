
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Barang - Kedai Jan Elon</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 30px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .header p {
            margin: 4px 0;
            font-size: 13px;
        }

        .date {
            text-align: right;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .summary {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
        }

        .summary div {
            flex: 1;
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        .summary strong {
            display: block;
            font-size: 20px;
            margin-top: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #777;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #eee;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 35px;
            text-align: right;
            font-size: 12px;
        }

        .print-button {
            background: #15803d;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        @media print {
            body {
                margin: 10mm;
            }

            .print-button {
                display: none;
            }

            .summary {
                display: flex;
            }

            .summary div {
                flex: 1;
            }
        }
    </style>
</head>

<body>

    <button class="print-button" onclick="window.print()">
        Cetak Laporan
    </button>

    <div class="header">
        <h1>KEDAI JAN ELON</h1>
        <p>LAPORAN PERSEDIAAN STOK BARANG</p>
        <p>Data Persediaan Produk</p>
    </div>

    <div class="date">
        Tanggal Cetak:
        {{ now()->translatedFormat('d F Y, H:i') }}
    </div>

    <div class="summary">
        <div>
            Total Produk
            <strong>{{ $totalProduk }}</strong>
        </div>

        <div>
            Total Stok
            <strong>{{ number_format($totalStok, 0, ',', '.') }}</strong>
        </div>

        <div>
            Stok Menipis
            <strong>{{ $stokMenipis }}</strong>
        </div>

        <div>
            Stok Habis
            <strong>{{ $stokHabis }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Jumlah Stok</th>
                <th>Kondisi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $index => $product)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>{{ $product->name }}</td>

                    <td>{{ $product->category->name ?? '-' }}</td>

                    <td>
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    <td class="center">{{ $product->stock }}</td>

                    <td class="center">
                        @if($product->stock == 0)
                            Habis
                        @elseif($product->stock <= 5)
                            Menipis
                        @else
                            Tersedia
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh Pengelola</p>
        <br><br>
        <p>(................................)</p>
    </div>

    <script>
        // Cetak dilakukan melalui tombol Cetak Laporan.
    </script>

</body>
</html>
