
@extends('public.layouts.app')

@section('title', 'Kedai Jan Elon — Belanja Sayur dan Buah Segar')

@section('content')

{{-- =====================================================
     BANNER PROMOSI
===================================================== --}}
<section id="banner-carousel" class="relative w-full overflow-hidden bg-green-900">

    <div class="relative h-[280px] sm:h-[340px] lg:h-[420px]">

        {{-- SLIDE 1 --}}
        <div class="banner-slide absolute inset-0 opacity-100 transition-opacity duration-700">
            <img
                src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=1600"
                alt="Sayuran segar"
                class="absolute inset-0 w-full h-full object-cover"
            >

            <div class="absolute inset-0 bg-black/50"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 h-full flex items-center">
                <div class="max-w-2xl text-white">
                    <span class="inline-block bg-orange-500 px-4 py-2 rounded-full text-sm font-bold mb-5">
                        KEDAI JAN ELON
                    </span>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight mb-4">
                        Sayur Segar Setiap Hari!
                    </h2>

                    <p class="text-sm sm:text-lg text-white/90 mb-7">
                        Pilihan sayur dan buah berkualitas untuk kebutuhan keluarga.
                    </p>

                    <a href="{{ url('/produk') }}"
                       class="inline-flex items-center gap-2 bg-primary hover:bg-green-800 text-white px-6 py-3 rounded-lg font-bold transition">
                        Belanja Sekarang
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- SLIDE 2 --}}
        <div class="banner-slide absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-700">
            <img
                src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1600"
                alt="Buah dan makanan sehat"
                class="absolute inset-0 w-full h-full object-cover"
            >

            <div class="absolute inset-0 bg-black/50"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 h-full flex items-center">
                <div class="max-w-2xl text-white">
                    <span class="inline-block bg-orange-500 px-4 py-2 rounded-full text-sm font-bold mb-5">
                        PILIHAN TERBAIK
                    </span>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight mb-4">
                        Buah Segar, Hidup Lebih Sehat!
                    </h2>

                    <p class="text-sm sm:text-lg text-white/90 mb-7">
                        Temukan berbagai buah pilihan untuk menemani hari-harimu.
                    </p>

                    <a href="{{ url('/produk') }}"
                       class="inline-flex items-center gap-2 bg-primary hover:bg-green-800 text-white px-6 py-3 rounded-lg font-bold transition">
                        Lihat Produk
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- SLIDE 3 --}}
        <div class="banner-slide absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-700">
            <img
                src="https://images.unsplash.com/photo-1543168256-418811576931?w=1600"
                alt="Belanja kebutuhan makanan"
                class="absolute inset-0 w-full h-full object-cover"
            >

            <div class="absolute inset-0 bg-black/50"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 h-full flex items-center">
                <div class="max-w-2xl text-white">
                    <span class="inline-block bg-orange-500 px-4 py-2 rounded-full text-sm font-bold mb-5">
                        BELANJA PRAKTIS
                    </span>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight mb-4">
                        Kebutuhan Dapur Lebih Mudah!
                    </h2>

                    <p class="text-sm sm:text-lg text-white/90 mb-7">
                        Pesan kebutuhan harianmu dengan mudah melalui Kedai Jan Elon.
                    </p>

                    <a href="{{ url('/produk') }}"
                       class="inline-flex items-center gap-2 bg-primary hover:bg-green-800 text-white px-6 py-3 rounded-lg font-bold transition">
                        Mulai Belanja
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- TOMBOL NAVIGASI --}}
    <button type="button"
            id="banner-prev"
            aria-label="Banner sebelumnya"
            class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/90 hover:bg-white text-primary flex items-center justify-center shadow-lg transition">
        <span class="material-symbols-outlined">chevron_left</span>
    </button>

    <button type="button"
            id="banner-next"
            aria-label="Banner selanjutnya"
            class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/90 hover:bg-white text-primary flex items-center justify-center shadow-lg transition">
        <span class="material-symbols-outlined">chevron_right</span>
    </button>

    {{-- INDIKATOR SLIDE --}}
    <div class="absolute bottom-5 left-0 right-0 z-20 flex justify-center gap-2">
        <button type="button" class="banner-dot w-8 h-2 rounded-full bg-white transition-all" aria-label="Slide 1"></button>
        <button type="button" class="banner-dot w-2 h-2 rounded-full bg-white/50 transition-all" aria-label="Slide 2"></button>
        <button type="button" class="banner-dot w-2 h-2 rounded-full bg-white/50 transition-all" aria-label="Slide 3"></button>
    </div>

</section>


{{-- =====================================================
     HERO SECTION
===================================================== --}}
<section class="bg-surface py-12 lg:py-16">

    <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

        <div>
            <span class="text-primary font-bold text-sm uppercase tracking-wider">
                Selamat Datang di Kedai Jan Elon
            </span>

            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-secondary-dark leading-tight">
                Belanja Sayur dan Buah Segar, Gampang!
            </h1>

            <p class="mt-5 text-base sm:text-lg text-on-surface-muted leading-relaxed">
                Semua kebutuhan dapur segar dipilih untuk menemani kebutuhan harian keluarga.
                Belanja lebih mudah, praktis, dan nyaman bersama Kedai Jan Elon.
            </p>

            <form action="{{ url('/produk') }}" method="GET" class="mt-7">

                <div class="flex flex-col sm:flex-row gap-3">

                    <div class="flex items-center flex-1 bg-white border border-outline-strong rounded-lg px-4 shadow-sm">
                        <span class="material-symbols-outlined text-primary">search</span>

                        <input
                            type="search"
                            name="search"
                            placeholder="Cari sayur, buah, beras..."
                            class="w-full border-0 focus:ring-0 bg-transparent py-3 px-3"
                        >
                    </div>

                    <button type="submit"
                            class="bg-primary hover:bg-green-800 text-white px-7 py-3 rounded-lg font-bold transition">
                        Cari Produk
                    </button>

                </div>

            </form>

            <a href="#spesial-hari-ini"
               class="inline-flex items-center gap-2 mt-5 text-primary font-bold hover:text-secondary-dark transition">
                Lihat produk pilihan
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>

        <div class="relative">
            <div class="absolute -inset-4 bg-primary-light/50 rounded-3xl rotate-3"></div>

            <img
                src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=1000"
                alt="Sayuran segar Kedai Jan Elon"
                class="relative w-full h-[280px] sm:h-[380px] object-cover rounded-3xl shadow-xl"
            >

            <div class="absolute bottom-5 left-5 right-5 bg-white/95 backdrop-blur-sm rounded-xl p-4 shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-primary-tint flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-2xl">eco</span>
                    </div>

                    <div>
                        <p class="font-bold text-on-surface">Pilihan Segar Setiap Hari</p>
                        <p class="text-sm text-on-surface-muted">Untuk kebutuhan dapur keluarga</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>


{{-- =====================================================
     KATEGORI BELANJA
===================================================== --}}
<section id="kategori" class="bg-white py-12 lg:py-16">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
            <div>
                <span class="text-primary font-bold text-sm">PILIH KEBUTUHANMU</span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface mt-2">
                    Kategori Belanja
                </h2>

                <p class="text-on-surface-muted mt-2">
                    Temukan berbagai kebutuhan harian berdasarkan kategori.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

            @forelse ($categories as $category)

                <a href="{{ url('/kategori/'.$category->id) }}"
                   class="group bg-surface border border-outline rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition duration-300">

                    <div class="h-36 sm:h-44 bg-primary-tint flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-6xl group-hover:scale-110 transition">
                            grocery
                        </span>
                    </div>

                    <div class="p-4 flex items-center justify-between gap-2">
                        <h3 class="font-bold text-on-surface group-hover:text-primary transition">
                            {{ $category->name }}
                        </h3>

                        <span class="material-symbols-outlined text-primary">
                            arrow_forward
                        </span>
                    </div>

                </a>

            @empty

                <div class="col-span-full bg-surface border border-dashed border-outline rounded-2xl p-10 text-center">
                    <span class="material-symbols-outlined text-5xl text-primary-light">
                        category
                    </span>

                    <p class="font-bold text-on-surface mt-3">
                        Belum ada kategori
                    </p>

                    <p class="text-sm text-on-surface-muted mt-1">
                        Kategori produk akan ditampilkan di sini.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- =====================================================
     PRODUK SPESIAL HARI INI
===================================================== --}}
<section id="spesial-hari-ini" class="bg-surface py-12 lg:py-16">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">

            <div>
                <span class="text-primary font-bold text-sm">REKOMENDASI UNTUKMU</span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface mt-2">
                    Spesial Hari Ini
                </h2>

                <p class="text-on-surface-muted mt-2">
                    Produk pilihan untuk melengkapi kebutuhan sehari-hari.
                </p>
            </div>

            <a href="{{ url('/produk') }}"
               class="inline-flex items-center gap-2 text-primary font-bold hover:text-secondary-dark transition">
                Lihat Semua Produk
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>

        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

            @forelse ($products as $product)

                <article class="bg-white rounded-2xl border border-outline overflow-hidden hover:shadow-lg transition duration-300 flex flex-col">

                    <div class="relative aspect-square bg-primary-tint overflow-hidden">

                        @if ($product->image)

                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-500"
                            >

                        @else

                            <div class="w-full h-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-6xl">
                                    grocery
                                </span>
                            </div>

                        @endif

                    </div>

                    <div class="p-4 flex flex-col flex-1">

                        <h3 class="font-bold text-on-surface line-clamp-2">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-on-surface-muted mt-2 line-clamp-2">
                            {{ $product->description ?? 'Produk pilihan Kedai Jan Elon.' }}
                        </p>

                        <div class="mt-auto pt-4">

                            <p class="text-lg font-extrabold text-primary">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-on-surface-muted mt-1">
                                Stok tersedia: {{ $product->stock }}
                            </p>

                            <a href="{{ url('/produk/'.$product->id) }}"
                               class="mt-4 flex items-center justify-center gap-2 w-full bg-primary hover:bg-green-800 text-white py-3 rounded-lg font-bold text-sm transition">
                                <span class="material-symbols-outlined text-lg">visibility</span>
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </article>

            @empty

                <div class="col-span-full bg-white border border-dashed border-outline rounded-2xl p-10 text-center">
                    <span class="material-symbols-outlined text-5xl text-primary-light">
                        inventory_2
                    </span>

                    <p class="font-bold text-on-surface mt-3">
                        Belum ada produk tersedia
                    </p>

                    <p class="text-sm text-on-surface-muted mt-1">
                        Produk yang tersedia akan ditampilkan di bagian ini.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- =====================================================
     PANDUAN BELANJA
===================================================== --}}
<section class="bg-white py-12 lg:py-16">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-10">

            <span class="text-primary font-bold text-sm">
                MUDAH DAN PRAKTIS
            </span>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface mt-2">
                Cara Belanja di Kedai Jan Elon
            </h2>

            <p class="text-on-surface-muted mt-3">
                Hanya dengan tiga langkah, kebutuhan harianmu bisa dipesan dengan mudah.
            </p>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- LANGKAH 1 --}}
            <div class="bg-surface border border-outline rounded-2xl p-7 text-center hover:shadow-md transition">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-primary-tint flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-4xl">
                        shopping_basket
                    </span>
                </div>

                <h3 class="font-bold text-lg text-on-surface mt-5">
                    1. Pilih Barang
                </h3>

                <p class="text-sm text-on-surface-muted mt-2 leading-relaxed">
                    Cari sayur, buah, atau sembako yang kamu butuhkan.
                </p>

            </div>

            {{-- LANGKAH 2 --}}
            <div class="bg-surface border border-outline rounded-2xl p-7 text-center hover:shadow-md transition">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-primary-tint flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-4xl">
                        receipt_long
                    </span>
                </div>

                <h3 class="font-bold text-lg text-on-surface mt-5">
                    2. Buat Pesanan
                </h3>

                <p class="text-sm text-on-surface-muted mt-2 leading-relaxed">
                    Periksa barang pilihan dan lengkapi informasi pemesanan.
                </p>

            </div>

            {{-- LANGKAH 3 --}}
            <div class="bg-surface border border-outline rounded-2xl p-7 text-center hover:shadow-md transition">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-primary-tint flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-4xl">
                        local_shipping
                    </span>
                </div>

                <h3 class="font-bold text-lg text-on-surface mt-5">
                    3. Terima Pesanan
                </h3>

                <p class="text-sm text-on-surface-muted mt-2 leading-relaxed">
                    Pesanan siap diterima sesuai pilihan layanan yang tersedia.
                </p>

            </div>

        </div>

    </div>

</section>

{{-- TESTIMONI PELANGGAN --}}
<section class="bg-gray-50 py-16">
    <div class="mx-auto max-w-7xl px-4">

        <div class="mb-10 text-center">
            <span class="font-semibold text-green-700">
                TESTIMONI PELANGGAN
            </span>

            <h2 class="mt-2 text-3xl font-bold text-gray-800">
                Apa Kata Pelanggan Kami?
            </h2>

            <p class="mt-3 text-gray-500">
                Pengalaman pelanggan setelah berbelanja di Kedai Jan Elon.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse($testimonials as $testimonial)
                <div class="rounded-2xl bg-white p-6 shadow-sm">

                    <div class="mb-4 flex items-center justify-between">
                        <div class="font-semibold text-gray-800">
                            {{ $testimonial->user->name ?? 'Pelanggan' }}
                        </div>

                        <div class="text-sm text-yellow-500">
                            {{ str_repeat('★', $testimonial->rating) }}
                            <span class="text-gray-400">
                                {{ $testimonial->rating }}/5
                            </span>
                        </div>
                    </div>

                    <p class="leading-relaxed text-gray-600">
                        "{{ $testimonial->review }}"
                    </p>

                    <div class="mt-5 border-t pt-4 text-sm text-gray-400">
                        Produk:
                        {{ $testimonial->product->name ?? 'Kedai Jan Elon' }}
                    </div>

                </div>

            @empty
                <div class="col-span-full rounded-xl bg-white p-8 text-center text-gray-500">
                    Belum ada testimoni yang dipublikasikan.
                </div>
            @endforelse

        </div>

    </div>
</section>

{{-- PROMOSI --}}
@if(isset($promotions) && $promotions->isNotEmpty())
<section class="py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Promo Spesial
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Nikmati penawaran menarik dari Kedai Jan Elon.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($promotions as $promotion)
                <div class="overflow-hidden rounded-2xl bg-gradient-to-br from-green-700 to-green-500 p-6 text-white shadow-md">

                    <div class="mb-4 flex items-center justify-between">
                        <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                            PROMO SPESIAL
                        </span>

                        <span class="material-symbols-outlined text-3xl">
                            local_offer
                        </span>
                    </div>

                    <h3 class="text-xl font-bold">
                        {{ $promotion->title }}
                    </h3>

                    <p class="mt-2 text-sm text-green-50">
                        {{ $promotion->description }}
                    </p>

                    <div class="my-5">
                        @if($promotion->discount_type === 'persen')
                            <p class="text-4xl font-extrabold">
                                {{ rtrim(rtrim(number_format($promotion->discount_value, 2, ',', '.'), '0'), ',') }}%
                            </p>
                            <p class="text-sm text-green-50">
                                Diskon persentase
                            </p>
                        @else
                            <p class="text-3xl font-extrabold">
                                Rp{{ number_format($promotion->discount_value, 0, ',', '.') }}
                            </p>
                            <p class="text-sm text-green-50">
                                Potongan harga
                            </p>
                        @endif
                    </div>

                    <div class="border-t border-white/30 pt-4 text-xs text-green-50">
                        Berlaku sampai
                        {{ $promotion->end_date->format('d F Y') }}
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>
@endif


{{-- =====================================================
     JAVASCRIPT BANNER OTOMATIS
===================================================== --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const slides = document.querySelectorAll('.banner-slide');
    const dots = document.querySelectorAll('.banner-dot');
    const prevButton = document.getElementById('banner-prev');
    const nextButton = document.getElementById('banner-next');

    if (!slides.length || !prevButton || !nextButton) {
        return;
    }

    let currentSlide = 0;
    let autoSlide;

    function showSlide(index) {

        slides.forEach((slide, i) => {
            slide.classList.toggle('opacity-100', i === index);
            slide.classList.toggle('opacity-0', i !== index);
            slide.classList.toggle('pointer-events-none', i !== index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('w-8', i === index);
            dot.classList.toggle('w-2', i !== index);
            dot.classList.toggle('bg-white', i === index);
            dot.classList.toggle('bg-white/50', i !== index);
        });

        currentSlide = index;
    }

    function nextSlide() {
        showSlide((currentSlide + 1) % slides.length);
    }

    function prevSlide() {
        showSlide((currentSlide - 1 + slides.length) % slides.length);
    }

    function startAutoSlide() {
        clearInterval(autoSlide);
        autoSlide = setInterval(nextSlide, 4000);
    }

    nextButton.addEventListener('click', function () {
        nextSlide();
        startAutoSlide();
    });

    prevButton.addEventListener('click', function () {
        prevSlide();
        startAutoSlide();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', function () {
            showSlide(index);
            startAutoSlide();
        });
    });

    startAutoSlide();

});
</script>
@endpush

@endsection
