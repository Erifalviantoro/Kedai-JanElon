
@extends('admin.layouts.app')

@section('title', 'Manajemen Promosi')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Promosi</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola diskon dan periode promosi Kedai Jan Elon.
            </p>
        </div>

        <a href="{{ route('admin.promotions.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-green-600 px-5 py-3 text-white font-semibold hover:bg-green-700">
            + Tambah Promosi
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-100 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg bg-red-100 px-4 py-3 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.promotions.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Cari Promosi
                </label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Masukkan judul promosi"
                       class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>
                <select name="status"
                        class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="rounded-lg bg-green-600 px-5 py-2.5 text-white hover:bg-green-700">
                    Cari
                </button>

                <a href="{{ route('admin.promotions.index') }}"
                   class="rounded-lg bg-gray-100 px-5 py-2.5 text-gray-700 hover:bg-gray-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama Promosi</th>
                        <th class="px-5 py-4">Diskon</th>
                        <th class="px-5 py-4">Periode</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($promotions as $promotion)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $promotions->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $promotion->title }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ Str::limit($promotion->description, 55) }}
                                </p>
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                @if($promotion->discount_type === 'persen')
                                    {{ rtrim(rtrim(number_format($promotion->discount_value, 2, ',', '.'), '0'), ',') }}%
                                @else
                                    Rp{{ number_format($promotion->discount_value, 0, ',', '.') }}
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $promotion->start_date->format('d/m/Y') }}
                                <span class="text-gray-400">sampai</span>
                                {{ $promotion->end_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($promotion->is_ongoing)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Sedang Berlangsung
                                    </span>
                                @elseif(!$promotion->is_active)
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        Nonaktif
                                    </span>
                                @elseif($promotion->start_date->isFuture())
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        Akan Datang
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Berakhir
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.promotions.edit', $promotion->id) }}"
                                       class="rounded-lg bg-blue-100 px-3 py-2 text-blue-700 hover:bg-blue-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.promotions.destroy', $promotion->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus promosi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg bg-red-100 px-3 py-2 text-red-700 hover:bg-red-200">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data promosi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $promotions->links() }}
        </div>
    </div>

</div>
@endsection
