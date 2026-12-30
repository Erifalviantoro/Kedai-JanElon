@extends('admin.layouts.app')

@section('title', 'Data Kategori - Kedai Jan Elon')

@section('content')

<div class="space-y-6">

    {{-- Ringkasan Kategori --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Kategori</p>
            <h3 class="text-2xl font-extrabold text-green-700 mt-2">
                {{ $categories->total() }}
            </h3>
            <p class="text-xs text-gray-400 mt-1">
                Kategori produk terdaftar
            </p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Kategori Ditampilkan</p>
            <h3 class="text-2xl font-extrabold text-gray-800 mt-2">
                {{ $categories->count() }}
            </h3>
            <p class="text-xs text-gray-400 mt-1">
                Pada halaman ini
            </p>
        </div>

    </div>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Data Kategori
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola kategori produk Kedai Jan Elon.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
            + Tambah Kategori
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-lg bg-green-100 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg bg-red-100 px-4 py-3 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Kategori --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-center">Jumlah Produk</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($categories as $category)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-600">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $category->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $category->description ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">
                                    {{ $category->products_count }} produk
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                Belum ada data kategori.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="border-t border-gray-100 px-6 py-4">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection