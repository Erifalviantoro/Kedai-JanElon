
@extends('admin.layouts.app')

@section('title', 'Manajemen Kasbon')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manajemen Kasbon
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola kasbon dan pembayaran pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.kasbons.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-green-700 text-white rounded-lg hover:bg-green-800">
            + Tambah Kasbon
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <p class="text-sm text-gray-500">Total Kasbon</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                Rp{{ number_format($totalKasbon, 0, ',', '.') }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <p class="text-sm text-gray-500">Total Terbayar</p>
            <h2 class="text-2xl font-bold text-green-600 mt-2">
                Rp{{ number_format($totalTerbayar, 0, ',', '.') }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <p class="text-sm text-gray-500">Sisa Kasbon</p>
            <h2 class="text-2xl font-bold text-red-600 mt-2">
                Rp{{ number_format($totalSisa, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    {{-- Pencarian dan Filter --}}
    <div class="bg-white p-5 rounded-xl shadow-sm border">

        <form method="GET"
              action="{{ route('admin.kasbons.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau email pelanggan..."
                class="border-gray-300 rounded-lg focus:ring-green-600 focus:border-green-600"
            >

            <select name="status"
                    class="border-gray-300 rounded-lg focus:ring-green-600 focus:border-green-600">

                <option value="">Semua Status</option>
                <option value="belum_lunas" @selected(request('status') === 'belum_lunas')>
                    Belum Lunas
                </option>
                <option value="lunas" @selected(request('status') === 'lunas')>
                    Lunas
                </option>

            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="px-5 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800">
                    Cari
                </button>

                <a href="{{ route('admin.kasbons.index') }}"
                   class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                    Reset
                </a>
            </div>

        </form>

    </div>

    {{-- Tabel Kasbon --}}
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="font-bold text-gray-800">
                Daftar Kasbon Pelanggan
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Total Kasbon</th>
                        <th class="px-5 py-4">Terbayar</th>
                        <th class="px-5 py-4">Sisa</th>
                        <th class="px-5 py-4">Jatuh Tempo</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($kasbons as $kasbon)
                        <tr>
                            <td class="px-5 py-4">
                                {{ $kasbons->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $kasbon->user->name }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $kasbon->user->email }}
                                </div>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp{{ number_format($kasbon->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-green-600">
                                Rp{{ number_format($kasbon->paid_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-semibold text-red-600">
                                Rp{{ number_format($kasbon->remaining_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $kasbon->due_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($kasbon->status === 'lunas')
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">
                                        Lunas
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs">
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <a href="{{ route('admin.kasbons.show', $kasbon->id) }}"
                                   class="text-green-700 font-semibold hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data kasbon.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5">
            {{ $kasbons->links() }}
        </div>

    </div>

</div>
@endsection
