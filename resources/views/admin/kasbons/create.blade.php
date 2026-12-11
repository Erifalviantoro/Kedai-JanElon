
@extends('admin.layouts.app')

@section('title', 'Tambah Kasbon')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('admin.kasbons.index') }}"
           class="text-sm text-green-700 hover:underline">
            ← Kembali ke Daftar Kasbon
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Tambah Kasbon
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Catat transaksi kasbon pelanggan.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <form action="{{ route('admin.kasbons.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            {{-- Pelanggan --}}
            <div>
                <label for="user_id"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Pelanggan <span class="text-red-500">*</span>
                </label>

                <select
                    name="user_id"
                    id="user_id"
                    required
                    class="w-full rounded-lg border-gray-300 focus:ring-green-600 focus:border-green-600">

                    <option value="">Pilih Pelanggan</option>

                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            @selected(old('user_id') == $customer->id)>
                            {{ $customer->name }} - {{ $customer->email }}
                        </option>
                    @endforeach

                </select>

                @error('user_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                @if($customers->isEmpty())
                    <p class="text-sm text-red-600 mt-2">
                        Belum ada akun pelanggan yang tersedia.
                    </p>
                @endif
            </div>

            {{-- Nomor Pesanan --}}
            <div>
                <label for="order_id"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    ID Pesanan (Opsional)
                </label>

                <input
                    type="number"
                    name="order_id"
                    id="order_id"
                    min="1"
                    value="{{ old('order_id') }}"
                    placeholder="Masukkan ID pesanan jika ada"
                    class="w-full rounded-lg border-gray-300 focus:ring-green-600 focus:border-green-600">

                @error('order_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-500 mt-1">
                    Isi dengan ID pesanan yang dimiliki pelanggan tersebut.
                </p>
            </div>

            {{-- Nominal Kasbon --}}
            <div>
                <label for="amount"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Nominal Kasbon (Rp) <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    name="amount"
                    id="amount"
                    min="1"
                    step="0.01"
                    value="{{ old('amount') }}"
                    required
                    placeholder="Contoh: 150000"
                    class="w-full rounded-lg border-gray-300 focus:ring-green-600 focus:border-green-600">

                @error('amount')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jatuh Tempo --}}
            <div>
                <label for="due_date"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Jatuh Tempo
                </label>

                <input
                    type="date"
                    name="due_date"
                    id="due_date"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('due_date') }}"
                    class="w-full rounded-lg border-gray-300 focus:ring-green-600 focus:border-green-600">

                @error('due_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Catatan --}}
            <div>
                <label for="notes"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                    maxlength="2000"
                    placeholder="Tambahkan keterangan kasbon jika diperlukan..."
                    class="w-full rounded-lg border-gray-300 focus:ring-green-600 focus:border-green-600">{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-3">

                <button
                    type="submit"
                    @disabled($customers->isEmpty())
                    class="px-6 py-3 bg-green-700 text-white rounded-lg hover:bg-green-800 disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan Kasbon
                </button>

                <a href="{{ route('admin.kasbons.index') }}"
                   class="px-6 py-3 text-center bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>
@endsection
