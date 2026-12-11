
@extends('admin.layouts.app')

@section('title', 'Tambah Promosi')

@section('content')
<div class="max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Promosi</h1>
        <p class="mt-1 text-sm text-gray-500">
            Masukkan informasi promosi baru.
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        <form action="{{ route('admin.promotions.store') }}" method="POST"
              class="space-y-5">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Nama Promosi
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       required
                       placeholder="Contoh: Promo Belanja Hemat"
                       class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">

                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Deskripsi
                </label>

                <textarea name="description"
                          rows="4"
                          placeholder="Jelaskan informasi promosi..."
                          class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Jenis Diskon
                    </label>

                    <select name="discount_type" required
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
                        <option value="">Pilih Jenis Diskon</option>
                        <option value="persen" {{ old('discount_type') == 'persen' ? 'selected' : '' }}>
                            Persentase (%)
                        </option>
                        <option value="nominal" {{ old('discount_type') == 'nominal' ? 'selected' : '' }}>
                            Nominal (Rupiah)
                        </option>
                    </select>

                    @error('discount_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Nilai Diskon
                    </label>

                    <input type="number"
                           name="discount_value"
                           value="{{ old('discount_value') }}"
                           min="0.01"
                           step="0.01"
                           required
                           placeholder="Contoh: 10"
                           class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">

                    @error('discount_value')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-gray-500">
                        Persentase maksimal 100%.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal Mulai
                    </label>

                    <input type="date"
                           name="start_date"
                           value="{{ old('start_date') }}"
                           required
                           class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">

                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal Berakhir
                    </label>

                    <input type="date"
                           name="end_date"
                           value="{{ old('end_date') }}"
                           required
                           class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">

                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Status Promosi
                </label>

                <select name="is_active" required
                        class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t pt-5">
                <a href="{{ route('admin.promotions.index') }}"
                   class="rounded-lg bg-gray-100 px-5 py-2.5 text-gray-700 hover:bg-gray-200">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-green-600 px-5 py-2.5 font-semibold text-white hover:bg-green-700">
                    Simpan Promosi
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
