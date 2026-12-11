
@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Laporan Penjualan
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan pendapatan dan transaksi Kedai Jan Elon.
                </p>
            </div>

            <button onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                <span class="material-symbols-outlined">print</span>
                Cetak Laporan
            </button>
        </div>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan pendapatan dan transaksi Kedai Jan Elon.
        </p>
    </div>

    {{-- Filter Tanggal --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

        <form action="{{ route('admin.reports.sales') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Tanggal Mulai
                </label>

                <input type="date"
                       name="start_date"
                       value="{{ request('start_date') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Tanggal Akhir
                </label>

                <input type="date"
                       name="end_date"
                       value="{{ request('end_date') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                    Terapkan
                </button>

                <a href="{{ route('admin.reports.sales') }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </form>

        @if ($errors->any())
            <div class="mt-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </div>

    {{-- Ringkasan Penjualan --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Total Pendapatan</p>
            <h2 class="mt-3 text-2xl font-bold text-green-700">
                Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
            </h2>
            <p class="mt-2 text-xs text-gray-400">
                Dari pesanan yang selesai
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Jumlah Transaksi</p>
            <h2 class="mt-3 text-2xl font-bold text-gray-800">
                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
            </h2>
            <p class="mt-2 text-xs text-gray-400">
                Total pesanan selesai
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Rata-rata Transaksi</p>
            <h2 class="mt-3 text-2xl font-bold text-gray-800">
                Rp{{ number_format($rataRataTransaksi, 0, ',', '.') }}
            </h2>
            <p class="mt-2 text-xs text-gray-400">
                Rata-rata nilai setiap transaksi
            </p>
        </div>

    </div>
    {{-- GRAFIK PENJUALAN --}}
    <div class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-800">
            Grafik Penjualan Harian
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Pendapatan berdasarkan tanggal transaksi selesai.
        </p>

        <div class="mt-6">
            <canvas id="grafikPenjualan" height="100"></canvas>
        </div>
    </div>
    {{-- PRODUK TERLARIS --}}
    <div class="mt-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-800">
                Produk Terlaris
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                10 produk dengan jumlah penjualan tertinggi.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Produk</th>
                        <th class="px-6 py-4">Jumlah Terjual</th>
                        <th class="px-6 py-4">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($produkTerlaris as $index => $produk)
                        <tr>
                            <td class="px-6 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $produk->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format($produk->total_terjual, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                Rp{{ number_format($produk->total_pendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Belum ada produk yang terjual dari transaksi selesai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{-- Tabel Transaksi --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-800">
                Detail Transaksi Penjualan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar pesanan yang telah selesai.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nomor Pesanan</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Total Pembayaran</th>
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

                            <td class="px-6 py-4 text-gray-700">
                                {{ $order->user->name ?? 'Pelanggan' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Selesai
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                Belum ada transaksi selesai pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="border-t border-gray-100 px-6 py-4">
            {{ $orders->links() }}
        </div>

    </div>

</div>
@push('styles')
<style>
    @media print {
        body {
            background: white !important;
        }

        aside,
        nav,
        header,
        footer,
        button,
        form,
        a {
            display: none !important;
        }

        main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .border {
            border: 1px solid #ddd !important;
        }

        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        th, td {
            border: 1px solid #ddd !important;
            padding: 8px !important;
        }

        body * {
            visibility: visible;
        }

        @page {
            size: A4 landscape;
            margin: 15mm;
        }
    }
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labelGrafik = @json($labelGrafik);
    const dataGrafik = @json($dataGrafik);

    const canvas = document.getElementById('grafikPenjualan');

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labelGrafik,

            datasets: [{
                label: 'Pendapatan (Rp)',
                data: dataGrafik,
                backgroundColor: '#15803d',
                borderRadius: 6
            }]
        },

        options: {
            responsive: true,

            plugins: {
                legend: {
                    display: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
