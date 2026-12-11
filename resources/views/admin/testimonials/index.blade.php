
@extends('admin.layouts.app')

@section('title', 'Pengelolaan Testimoni')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Pengelolaan Testimoni
        </h1>

        <p class="mt-2 text-gray-500">
            Lihat dan kelola ulasan yang diberikan pelanggan.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- FILTER STATUS --}}
    <form method="GET"
          action="{{ route('admin.testimonials.index') }}"
          class="mb-6 flex flex-col gap-3 sm:flex-row">

        <select name="status"
                class="rounded-lg border-gray-300">

            <option value="">Semua Status</option>

            @foreach(['menunggu', 'disetujui', 'ditolak'] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach

        </select>

        <button type="submit"
                class="rounded-lg bg-green-700 px-6 py-2 text-white">
            Filter
        </button>

        <a href="{{ route('admin.testimonials.index') }}"
           class="rounded-lg bg-gray-200 px-6 py-2 text-center text-gray-700">
            Reset
        </a>
    </form>

    {{-- TABEL TESTIMONI --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Pelanggan</th>
                    <th class="p-4">Produk</th>
                    <th class="p-4">Rating</th>
                    <th class="p-4">Testimoni</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($testimonials as $testimonial)
                    <tr class="border-t align-top">

                        <td class="p-4">
                            {{ $testimonials->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4">
                            {{ $testimonial->user->name ?? 'Pelanggan' }}
                        </td>

                        <td class="p-4">
                            {{ $testimonial->product->name ?? 'Umum' }}
                        </td>

                        <td class="p-4">
                            <span class="text-yellow-500">
                                {{ str_repeat('★', $testimonial->rating) }}
                            </span>
                            <span class="text-gray-400">
                                {{ $testimonial->rating }}/5
                            </span>
                        </td>

                        <td class="max-w-xs p-4">
                            {{ $testimonial->review }}
                        </td>

                        <td class="p-4">
                            @if($testimonial->status === 'disetujui')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                    Disetujui
                                </span>
                            @elseif($testimonial->status === 'ditolak')
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs text-red-700">
                                    Ditolak
                                </span>
                            @else
                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs text-yellow-700">
                                    Menunggu
                                </span>
                            @endif
                        </td>

                        <td class="min-w-44 p-4">
                            <div class="flex flex-col gap-2">

                                {{-- UPDATE STATUS --}}
                                <form action="{{ route('admin.testimonials.updateStatus', $testimonial->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <select name="status"
                                            class="mb-2 w-full rounded-lg border-gray-300 text-xs">

                                        @foreach(['menunggu', 'disetujui', 'ditolak'] as $status)
                                            <option value="{{ $status }}"
                                                @selected($testimonial->status === $status)>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach

                                    </select>

                                    <button type="submit"
                                            class="w-full rounded-lg bg-green-700 px-3 py-2 text-xs text-white">
                                        Simpan Status
                                    </button>
                                </form>

                                {{-- HAPUS TESTIMONI --}}
                                <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="w-full rounded-lg bg-red-600 px-3 py-2 text-xs text-white">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7"
                            class="p-8 text-center text-gray-500">
                            Belum ada testimoni pelanggan.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <div class="mt-6">
        {{ $testimonials->links() }}
    </div>

</div>
@endsection
