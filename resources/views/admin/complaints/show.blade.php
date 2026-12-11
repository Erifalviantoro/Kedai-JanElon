
@extends('admin.layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10">

    <a href="{{ route('admin.complaints.index') }}"
       class="mb-6 inline-block font-semibold text-green-700 hover:underline">
        ← Kembali ke Pengaduan
    </a>

    <div class="rounded-xl bg-white p-6 shadow">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Detail Pengaduan
        </h1>

        @if(session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- INFORMASI PELANGGAN --}}
        <div class="mb-6 rounded-lg bg-gray-50 p-4">
            <h2 class="mb-3 font-bold text-gray-800">
                Informasi Pelanggan
            </h2>

            <p>
                Nama:
                <strong>{{ $complaint->user->name ?? 'Pelanggan' }}</strong>
            </p>

            <p>
                Email:
                {{ $complaint->user->email ?? '-' }}
            </p>
        </div>

        {{-- INFORMASI PENGADUAN --}}
        <div class="mb-6 space-y-4">

            <div>
                <p class="text-sm text-gray-500">Kategori</p>
                <p class="font-semibold">
                    {{ ucfirst($complaint->category) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Subjek</p>
                <p class="font-semibold">
                    {{ $complaint->subject }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Deskripsi</p>
                <p class="whitespace-pre-line leading-relaxed text-gray-700">{{ $complaint->description }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Pengaduan</p>
                <p>
                    {{ $complaint->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

        </div>

        <hr class="my-6">

        {{-- FORM TANGGAPAN --}}
        <h2 class="mb-4 text-xl font-bold text-gray-800">
            Tanggapan Pengelola
        </h2>

        <form action="{{ route('admin.complaints.update', $complaint->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="mb-2 block font-semibold text-gray-700">
                    Status Pengaduan
                </label>

                <select name="status"
                        required
                        class="w-full rounded-lg border-gray-300">

                    <option value="baru"
                        @selected(old('status', $complaint->status) === 'baru')>
                        Baru
                    </option>

                    <option value="diproses"
                        @selected(old('status', $complaint->status) === 'diproses')>
                        Diproses
                    </option>

                    <option value="selesai"
                        @selected(old('status', $complaint->status) === 'selesai')>
                        Selesai
                    </option>

                </select>
            </div>

            <div class="mb-6">
                <label class="mb-2 block font-semibold text-gray-700">
                    Tanggapan untuk Pelanggan
                </label>

                <textarea name="admin_response"
                          rows="5"
                          maxlength="3000"
                          placeholder="Tuliskan tanggapan atau solusi untuk pelanggan..."
                          class="w-full rounded-lg border-gray-300">{{ old('admin_response', $complaint->admin_response) }}</textarea>
            </div>

            <button type="submit"
                    class="rounded-lg bg-green-700 px-6 py-3 font-semibold text-white hover:bg-green-800">
                Simpan Perubahan
            </button>

        </form>

    </div>
</div>
@endsection
