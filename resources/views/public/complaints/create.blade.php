
@extends('public.layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Buat Pengaduan
        </h1>

        <p class="mt-2 text-gray-500">
            Sampaikan keluhan atau kendala yang kamu alami.
            Pengelola akan memeriksa pengaduan kamu.
        </p>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow">

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('complaints.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="mb-2 block font-semibold text-gray-700">
                    Kategori Pengaduan
                </label>

                <select name="category"
                        required
                        class="w-full rounded-lg border-gray-300">

                    <option value="">Pilih kategori</option>

                    @foreach([
                        'produk' => 'Masalah Produk',
                        'pesanan' => 'Masalah Pesanan',
                        'pelayanan' => 'Pelayanan',
                        'pembayaran' => 'Pembayaran',
                        'lainnya' => 'Lainnya'
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('category') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-semibold text-gray-700">
                    Subjek Pengaduan
                </label>

                <input type="text"
                       name="subject"
                       value="{{ old('subject') }}"
                       required
                       maxlength="255"
                       placeholder="Contoh: Produk yang diterima tidak sesuai"
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div class="mb-6">
                <label class="mb-2 block font-semibold text-gray-700">
                    Deskripsi Pengaduan
                </label>

                <textarea name="description"
                          rows="6"
                          required
                          minlength="10"
                          maxlength="3000"
                          placeholder="Jelaskan masalah yang kamu alami..."
                          class="w-full rounded-lg border-gray-300">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit"
                        class="rounded-lg bg-green-700 px-6 py-3 font-semibold text-white hover:bg-green-800">
                    Kirim Pengaduan
                </button>

                <a href="{{ route('complaints.index') }}"
                   class="rounded-lg bg-gray-200 px-6 py-3 text-center font-semibold text-gray-700">
                    Lihat Riwayat Pengaduan
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
