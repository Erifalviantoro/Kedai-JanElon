
@extends('public.layouts.app')

@section('title', 'Berikan Testimoni - Kedai Jan Elon')

@section('content')

@php
    $ratingAwal = (int) old('rating', 0);
@endphp

<div class="min-h-screen bg-gray-50 py-10">

    <div class="mx-auto max-w-4xl px-4">

        {{-- HEADER --}}
        <div class="mb-8">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-green-700 hover:text-green-900 mb-5">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Kembali ke Beranda
            </a>

            <h1 class="text-3xl font-extrabold text-gray-800">
                Bagikan Pengalamanmu!
            </h1>

            <p class="mt-2 text-gray-500">
                Pendapatmu membantu kami memberikan pelayanan dan produk yang lebih baik.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined">check_circle</span>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold mb-2">Periksa kembali isian berikut:</p>
                <ul class="list-inside list-disc text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- INFORMASI SAMPING --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl bg-green-800 p-6 text-white shadow-sm">

                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15">
                        <span class="material-symbols-outlined text-4xl">
                            rate_review
                        </span>
                    </div>

                    <h2 class="text-xl font-bold">
                        Suaramu Berarti!
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-green-100">
                        Setiap rating dan ulasan yang kamu berikan menjadi bahan evaluasi kami untuk terus meningkatkan kualitas Kedai Jan Elon.
                    </p>

                    <div class="mt-7 space-y-4">

                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-yellow-300">star</span>
                            <p class="text-sm text-green-50">
                                Berikan penilaian jujur.
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-yellow-300">chat</span>
                            <p class="text-sm text-green-50">
                                Ceritakan pengalamanmu.
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-yellow-300">favorite</span>
                            <p class="text-sm text-green-50">
                                Bantu kami menjadi lebih baik.
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- FORM TESTIMONI --}}
            <div class="lg:col-span-2">

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="border-b border-gray-100 px-6 py-5">
                        <h2 class="text-xl font-bold text-gray-800">
                            Tulis Testimoni
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Isi penilaian sesuai pengalaman berbelanja kamu.
                        </p>
                    </div>

                    <form action="{{ route('testimonials.store') }}"
                          method="POST"
                          class="p-6">

                        @csrf

                        {{-- PILIH PRODUK --}}
                        <div class="mb-7">

                            <label for="product_id"
                                   class="mb-2 block text-sm font-bold text-gray-700">
                                Produk yang Dinilai
                            </label>

                            <select name="product_id"
                                    id="product_id"
                                    class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-green-600 focus:ring-green-600">

                                <option value="">Testimoni umum (tanpa produk)</option>

                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                        @selected(old('product_id') == $product->id)>
                                        {{ $product->name }}
                                    </option>
                                @endforeach

                            </select>

                            <p class="mt-2 text-xs text-gray-400">
                                Pilih produk jika ingin memberikan penilaian khusus.
                            </p>
                        </div>

                        {{-- RATING BINTANG --}}
                        <div class="mb-8">

                            <label class="mb-3 block text-sm font-bold text-gray-700">
                                Bagaimana pengalaman belanjamu?
                            </label>

                            <input type="hidden"
                                   name="rating"
                                   id="rating"
                                   value="{{ $ratingAwal }}"
                                   required>

                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-5">

                                <div class="flex flex-wrap items-center gap-2">

                                    <div id="star-container"
                                         class="flex items-center gap-1">

                                        @foreach(range(1, 5) as $star)
                                            <button type="button"
                                                    data-rating="{{ $star }}"
                                                    aria-label="Beri {{ $star }} bintang"
                                                    aria-pressed="{{ $ratingAwal >= $star ? 'true' : 'false' }}"
                                                    class="star-button rounded-lg p-1 transition duration-150 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-yellow-400">

                                                <span class="material-symbols-outlined text-4xl {{ $ratingAwal >= $star ? 'text-yellow-400' : 'text-gray-300' }}">
                                                    star
                                                </span>

                                            </button>
                                        @endforeach

                                    </div>

                                    <div class="ml-2">
                                        <p id="rating-text"
                                           class="font-bold text-gray-700">
                                            {{ $ratingAwal > 0 ? [1 => 'Sangat Buruk', 2 => 'Buruk', 3 => 'Cukup', 4 => 'Puas', 5 => 'Sangat Puas'][$ratingAwal] : 'Belum ada rating' }}
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            <span id="rating-number">{{ $ratingAwal }}</span> dari 5 bintang
                                        </p>
                                    </div>

                                </div>

                                <p class="mt-4 text-xs text-gray-500">
                                    Klik bintang untuk memberikan penilaian.
                                </p>

                            </div>
                        </div>

                        {{-- ULASAN --}}
                        <div class="mb-7">

                            <label for="review"
                                   class="mb-2 block text-sm font-bold text-gray-700">
                                Ceritakan Pengalamanmu
                            </label>

                            <textarea
                                name="review"
                                id="review"
                                rows="6"
                                required
                                minlength="5"
                                maxlength="2000"
                                placeholder="Bagaimana kualitas produknya? Bagaimana pelayanan kami? Ceritakan pengalamanmu di sini..."
                                class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-green-600 focus:ring-green-600"
                            >{{ old('review') }}</textarea>

                            <div class="mt-2 flex justify-between text-xs text-gray-400">
                                <span>Minimal 5 karakter.</span>
                                <span><span id="char-count">0</span>/2000 karakter</span>
                            </div>

                        </div>

                        {{-- TOMBOL --}}
                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                            <a href="{{ route('home') }}"
                               class="rounded-xl bg-gray-100 px-6 py-3 text-center text-sm font-bold text-gray-600 transition hover:bg-gray-200">
                                Batal
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-7 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-800">
                                <span class="material-symbols-outlined text-lg">send</span>
                                Kirim Testimoni
                            </button>

                        </div>

                    </form>
                </div>

            </div>

        </div>

    </div>
</div>

{{-- JAVASCRIPT RATING --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const ratingInput = document.getElementById('rating');
    const starButtons = document.querySelectorAll('.star-button');
    const ratingText = document.getElementById('rating-text');
    const ratingNumber = document.getElementById('rating-number');
    const reviewInput = document.getElementById('review');
    const charCount = document.getElementById('char-count');

    const ratingLabels = {
        1: 'Sangat Buruk',
        2: 'Buruk',
        3: 'Cukup',
        4: 'Puas',
        5: 'Sangat Puas'
    };

    function updateRating(rating) {

        ratingInput.value = rating;
        ratingNumber.textContent = rating;
        ratingText.textContent = ratingLabels[rating];

        starButtons.forEach((button) => {

            const value = Number(button.dataset.rating);
            const icon = button.querySelector('span');

            if (value <= rating) {
                icon.classList.remove('text-gray-300');
                icon.classList.add('text-yellow-400');
                button.setAttribute('aria-pressed', 'true');
            } else {
                icon.classList.remove('text-yellow-400');
                icon.classList.add('text-gray-300');
                button.setAttribute('aria-pressed', 'false');
            }

        });
    }

    starButtons.forEach((button) => {
        button.addEventListener('click', function () {
            updateRating(Number(this.dataset.rating));
        });
    });

    // Mempertahankan rating jika validasi sebelumnya gagal
    const initialRating = Number(ratingInput.value);

    if (initialRating >= 1 && initialRating <= 5) {
        updateRating(initialRating);
    }

    // Penghitung karakter ulasan
    function updateCharCount() {
        charCount.textContent = reviewInput.value.length;
    }

    reviewInput.addEventListener('input', updateCharCount);
    updateCharCount();

});
</script>

@endsection
