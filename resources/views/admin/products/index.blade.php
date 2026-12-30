@extends('admin.layouts.app')

@section('title', 'Data Produk - Kedai Jan Elon')

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-800">
            Data Produk
        </h1>
        <p class="text-sm text-gray-500 mt-2">
            Kelola seluruh produk yang tersedia di Kedai Jan Elon.
        </p>
    </div>

    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
        <span class="material-symbols-outlined">add</span>
        Tambah Produk
    </a>
</div>

@if(session('success'))
    <div class="mb-6 rounded-xl bg-green-100 p-4 text-green-700">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 rounded-xl bg-red-100 p-4 text-red-700">
        {{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="mb-6 rounded-xl bg-red-100 p-4 text-red-700">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- FILTER DAN PENCARIAN -->
<div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">

    <form method="GET" action="{{ route('admin.products.index') }}"
          class="flex flex-col md:flex-row gap-3">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama produk..."
            class="flex-1 rounded-xl border-gray-300 text-sm"
        >

        <select name="category_id"
                class="rounded-xl border-gray-300 text-sm md:w-56">
            <option value="">Semua Kategori</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit"
                class="rounded-xl bg-green-700 px-6 py-2 text-sm font-semibold text-white">
            Cari
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="rounded-xl bg-gray-100 px-6 py-2 text-sm font-semibold text-gray-600 text-center">
            Reset
        </a>
    </form>

</div>

<!-- TABEL PRODUK -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="p-6 border-b border-gray-100">
        <h2 class="font-bold text-gray-800">
            Daftar Produk
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Total {{ $products->total() }} produk ditemukan.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Produk</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Stok</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr class="border-t border-gray-100 hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ $products->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3 min-w-[200px]">

                                <div class="relative w-14 h-14 flex-shrink-0 rounded-xl overflow-hidden bg-green-50">

                                    @if($product->image)
                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="w-full h-full object-cover"
                                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                        >
                                    @endif

                                    <div class="{{ $product->image ? 'hidden' : '' }} absolute inset-0 flex items-center justify-center bg-green-50">
                                        <span class="material-symbols-outlined text-3xl text-green-700">
                                            grocery
                                        </span>
                                    </div>

                                </div>

                                <div>
                                    <p class="font-semibold text-gray-800">
                                        {{ $product->name }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        ID Produk: #{{ $product->id }}
                                    </p>
                                </div>

                            </div>
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $product->category->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4 font-semibold">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $product->stock }}
                        </td>

                        <td class="px-6 py-4">
                            @if($product->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">

                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                   class="rounded-lg bg-blue-50 p-2 text-blue-700 hover:bg-blue-100"
                                   title="Edit produk">
                                    <span class="material-symbols-outlined text-lg">
                                        edit
                                    </span>
                                </a>

                                <form
                                    action="{{ route('admin.products.destroy', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg bg-red-50 p-2 text-red-700 hover:bg-red-100"
                                            title="Hapus produk">
                                        <span class="material-symbols-outlined text-lg">
                                            delete
                                        </span>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            Belum ada produk yang ditemukan.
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

@endsection