
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Laporan Stok Barang
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Pantau jumlah persediaan seluruh produk.
        </p>
        <div class="flex justify-end">
        <a href="{{ route('admin.stock-reports.print') }}"
        target="_blank"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
            Cetak Laporan
        </a>
</div>
    </div>

    {{-- RINGKASAN STOK --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Produk</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ $totalProduk }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Stok</p>
            <h2 class="text-2xl font-bold text-blue-600 mt-2">
                {{ number_format($totalStok, 0, ',', '.') }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Stok Menipis</p>
            <h2 class="text-2xl font-bold text-yellow-600 mt-2">
                {{ $stokMenipis }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Stok Habis</p>
            <h2 class="text-2xl font-bold text-red-600 mt-2">
                {{ $stokHabis }}
            </h2>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="bg-white rounded-xl shadow-sm p-5">

        <form action="{{ route('admin.stock-reports.index') }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama produk..."
                class="border border-gray-300 rounded-lg px-4 py-2">

            <select
                name="stock_status"
                class="border border-gray-300 rounded-lg px-4 py-2">

                <option value="">Semua Kondisi Stok</option>
                <option value="tersedia"
                    {{ request('stock_status') == 'tersedia' ? 'selected' : '' }}>
                    Stok Tersedia
                </option>
                <option value="menipis"
                    {{ request('stock_status') == 'menipis' ? 'selected' : '' }}>
                    Stok Menipis
                </option>
                <option value="habis"
                    {{ request('stock_status') == 'habis' ? 'selected' : '' }}>
                    Stok Habis
                </option>

            </select>

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white rounded-lg px-4 py-2">
                Cari
            </button>

        </form>

    </div>

    {{-- TABEL PRODUK --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="font-semibold text-gray-800">
                Daftar Persediaan Produk
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Nama Produk</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Stok</th>
                        <th class="px-5 py-3">Kondisi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $index => $product)

                    <tr>
                        <td class="px-5 py-4">
                            {{ $products->firstItem() + $index }}
                        </td>

                        <td class="px-5 py-4 font-medium text-gray-800">
                            {{ $product->name }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $product->category->name ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="px-5 py-4 font-semibold">
                            {{ $product->stock }}
                        </td>

                        <td class="px-5 py-4">

                            @if($product->stock == 0)
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                    Habis
                                </span>
                            @elseif($product->stock <= 5)
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                    Menipis
                                </span>
                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                    Tersedia
                                </span>
                            @endif

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6"
                            class="px-5 py-8 text-center text-gray-500">
                            Tidak ada data produk ditemukan.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5">
            {{ $products->links() }}
        </div>

    </div>

</div>
@endsection
