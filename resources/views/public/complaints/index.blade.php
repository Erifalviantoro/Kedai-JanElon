
@extends('public.layouts.app')

@section('title', 'Riwayat Pengaduan')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-12">

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Riwayat Pengaduan
            </h1>

            <p class="mt-2 text-gray-500">
                Pantau perkembangan pengaduan yang sudah kamu kirim.
            </p>
        </div>

        <a href="{{ route('complaints.create') }}"
           class="rounded-lg bg-green-700 px-5 py-3 text-center font-semibold text-white">
            + Buat Pengaduan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl bg-white shadow">
        <table class="w-full text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Subjek</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($complaints as $complaint)
                    <tr class="border-t">

                        <td class="p-4">
                            {{ $complaints->firstItem() + $loop->index }}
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
                            <a href="{{ route('complaints.show', $complaint->id) }}"
                               class="font-semibold text-green-700 hover:underline">
                                Detail
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500">
                            Kamu belum pernah mengirim pengaduan.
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
