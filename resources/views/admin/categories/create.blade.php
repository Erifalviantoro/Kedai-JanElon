
@extends('admin.layouts.app')

@section('content')

<div class="max-w-3xl space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Kategori
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Tambahkan kategori baru untuk mengelompokkan produk.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form action="{{ route('admin.categories.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            {{-- Nama Kategori --}}
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                    Nama Kategori
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Minuman"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-green-600 focus:outline-none focus:ring-1 focus:ring-green-600">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">
                    Deskripsi
                </label>

                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Masukkan deskripsi kategori..."
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-green-600 focus:outline-none focus:ring-1 focus:ring-green-600">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

                <a href="{{ route('admin.categories.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                    Simpan Kategori
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
