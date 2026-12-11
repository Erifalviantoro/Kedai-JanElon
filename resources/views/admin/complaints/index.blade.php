
@extends('admin.layouts.app')

@section('title', 'Pengelolaan Pengaduan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Pengelolaan Pengaduan
        </h1>

        <p class="mt-2 text-gray-500">
            Kelola dan tangani pengaduan dari pelanggan.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- PENCARIAN DAN FILTER --}}
    <form method="GET"
          action="{{ route('admin.complaints.index') }}"
          class="mb-6 flex flex-col gap-3 md:flex-row">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari pelanggan atau subjek..."
               class="flex-1 rounded-lg border-gray-300">

        <select name="status"
                class="rounded-lg border-gray-300">

            <option value="">Semua Status</option>

            @foreach(['baru', 'diproses', 'selesai'] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach

        </select>

        <button type="submit"
                class="rounded-lg bg-green-700 px-6 py-2 text-white">
            Cari
        </button>

        <a href="{{ route('admin.complaints.index') }}"
           class="rounded-lg bg-gray-200 px-6 py-2 text-center text-gray-700">
            Reset
        </a>
    </form>

    {{-- TABEL PENGADUAN --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Pelanggan</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Subjek</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($complaints as $complaint)
                    <tr class="border-t align-top">

                        <td class="p-4">
                            {{ $complaints->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4">
                            <div class="font-semibold text-gray-800">
                                {{ $complaint->user->name ?? 'Pelanggan' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $complaint->user->email ?? '-' }}
                            </div>
                        </td>

                        <td class="p-4">
                            {{ ucfirst($complaint->category) }}
                        </td>

                        <td class="p-4">
                            {{ $complaint->subject }}
                        </td>

                        <td class="p-4">
                            {{ $complaint->created_at->format('d/m/Y') }}
                        </td>

                        <td class="p-4">
                            @if($complaint->status === 'selesai')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                    Selesai
                                </span>
                            @elseif($complaint->status === 'diproses')
                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs text-blue-700">
                                    Diproses
                                </span>
                            @else
                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs text-yellow-700">
                                    Baru
                                </span>
                            @endif
                        </td>

                        <td class="p-4">
                            <a href="{{ route('admin.complaints.show', $complaint->id) }}"
                               class="inline-block rounded-lg bg-green-700 px-4 py-2 text-xs font-semibold text-white">
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7"
                            class="p-8 text-center text-gray-500">
                            Belum ada pengaduan pelanggan.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <div class="mt-6">
        {{ $complaints->links() }}
    </div>

</div>
@endsection
