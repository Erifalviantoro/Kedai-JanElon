
@extends('admin.layouts.app')

@section('title', 'Edit Produk - Kedai Jan Elon')

@section('content')

<div class="mb-8">
    <a href="{{ route('admin.products.index') }}"
       class="inline-flex items-center gap-2 text-sm text-green-700 hover:text-green-900 mb-4">
        <span class="material-symbols-outlined">arrow_back</span>
        Kembali ke Data Produk
    </a>

    <h1 class="text-2xl font-extrabold text-gray-800">
        Edit Produk
    </h1>

    <p class="text-sm text-gray-500 mt-2">
        Perbarui informasi produk {{ $product->name }}.
    </p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">

    @if($errors->any())
        <div class="mb-6 rounded-xl bg-red-100 p-4 text-red-700">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- NAMA PRODUK -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Produk *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       required
                       class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
            </div>

            <!-- KATEGORI -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Kategori *
                </label>

                <select name="category_id"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- HARGA -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Harga Produk (Rp) *
                </label>

                <input type="number"
                       name="price"
                       value="{{ old('price', $product->price) }}"
                       min="0"
                       step="1"
                       required
                       class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
            </div>

            <!-- STOK -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Stok Produk *
                </label>

                <input type="number"
                       name="stock"
                       value="{{ old('stock', $product->stock) }}"
                       min="0"
                       required
                       class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
            </div>

            <!-- STATUS -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Status Produk *
                </label>

                <select name="is_active"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">

                    <option value="1"
                        @selected(old('is_active', (string) $product->is_active) == '1')>
                        Aktif
                    </option>

                    <option value="0"
                        @selected(old('is_active', (string) $product->is_active) == '0')>
                        Tidak Aktif
                    </option>

                </select>
            </div>

            <!-- FOTO -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Foto Produk
                </label>

                @if($product->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-28 h-28 rounded-xl object-cover">
                        <p class="text-xs text-gray-500 mt-2">
                            Foto saat ini
                        </p>
                    </div>
                @endif

                <input type="file"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full rounded-xl border border-gray-300 p-2 text-sm">

                <p class="text-xs text-gray-400 mt-2">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </p>
            </div>

            <!-- DESKRIPSI -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi Produk
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('description', $product->description) }}</textarea>
            </div>

        </div>

        <!-- TOMBOL -->
        <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t">

            <a href="{{ route('admin.products.index') }}"
               class="rounded-xl bg-gray-100 px-6 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-200">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-green-700 px-6 py-3 text-sm font-semibold text-white hover:bg-green-800">
                <span class="material-symbols-outlined text-sm align-middle mr-1">save</span>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection
