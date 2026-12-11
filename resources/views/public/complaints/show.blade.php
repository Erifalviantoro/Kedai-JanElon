
@extends('public.layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">

    <a href="{{ route('complaints.index') }}"
       class="mb-6 inline-block font-semibold text-green-700 hover:underline">
        ← Kembali ke Riwayat Pengaduan
    </a>

    <div class="rounded-2xl bg-white p-6 shadow">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Detail Pengaduan
        </h1>

        <div class="mb-5">
            <p class="text-sm text-gray-500">Kategori</p>
            <p class="font-semibold">
                {{ ucfirst($complaint->category) }}
            </p>
        </div>

        <div class="mb-5">
            <p class="text-sm text-gray-500">Subjek</p>
            <p class="font-semibold">
                {{ $complaint->subject }}
            </p>
        </div>

        <div class="mb-5">
            <p class="text-sm text-gray-500">Deskripsi</p>
            <p class="whitespace-pre-line leading-relaxed text-gray-700">{{ $complaint->description }}</p>
        </div>

        <div class="mb-5">
            <p class="text-sm text-gray-500">Status</p>
            <p class="font-semibold">
                {{ ucfirst($complaint->status) }}
            </p>
        </div>

        <div class="border-t pt-5">
            <h2 class="mb-3 font-bold text-gray-800">
                Tanggapan Pengelola
            </h2>

            @if($complaint->admin_response)
                <p class="whitespace-pre-line leading-relaxed text-gray-700">{{ $complaint->admin_response }}</p>

                @if($complaint->responded_at)
                    <p class="mt-3 text-xs text-gray-400">
                        Ditanggapi pada:
                        {{ $complaint->responded_at->format('d/m/Y H:i') }}
                    </p>
                @endif
            @else
                <p class="text-gray-500">
                    Belum ada tanggapan dari pengelola.
                </p>
            @endif
        </div>

    </div>
</div>
@endsection
