
@extends('public.layouts.app')

@section('title', 'Berikan Testimoni - Kedai Jan Elon')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Berikan Testimoni
        </h1>

        <p class="mt-2 text-gray-500">
            Bagikan pengalaman berbelanja kamu di Kedai Jan Elon.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form action="{{ route('testimonials.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="product_id"
                       class="mb-2 block font-semibold text-gray-700">
                    Produk yang Dinilai
                </label>

                <select name="product_id"
                        id="product_id"
                        class="w-full rounded-lg border-gray-300">

                    <option value="">Testimoni umum (tanpa produk)</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            @selected(old('product_id') == $product->id)>
                            {{ $product->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-6">
                <label for="rating"
                       class="mb-2 block font-semibold text-gray-700">
                    Rating
                </label>

                <select name="rating"
                        id="rating"
                        required
                        class="w-full rounded-lg border-gray-300">

                    <option value="">Pilih rating</option>

                    @foreach(range(5, 1) as $rating)
                        <option value="{{ $rating }}"
                            @selected(old('rating') == $rating)>
                            {{ $rating }} Bintang
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-6">
                <label for="review"
                       class="mb-2 block font-semibold text-gray-700">
                    Isi Testimoni
                </label>

                <textarea
                    name="review"
                    id="review"
                    rows="5"
                    required
                    maxlength="2000"
                    placeholder="Tuliskan pengalaman kamu berbelanja di sini..."
                    class="w-full rounded-lg border-gray-300"
                >{{ old('review') }}</textarea>

                <p class="mt-1 text-xs text-gray-500">
                    Minimal 5 karakter dan maksimal 2000 karakter.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit"
                        class="rounded-lg bg-green-700 px-6 py-3 font-semibold text-white hover:bg-green-800">
                    Kirim Testimoni
                </button>

                <a href="{{ route('home') }}"
                   class="rounded-lg bg-gray-200 px-6 py-3 text-center font-semibold text-gray-700 hover:bg-gray-300">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>
@endsection
