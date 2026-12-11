
@extends('admin.layouts.app')

@section('title', 'Detail Poin Pelanggan')

@section('content')
<div class="max-w-5xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Poin Pelanggan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ $customer->name }} — {{ $customer->email }}
            </p>
        </div>

        <a href="{{ route('admin.loyalty-points.index') }}"
           class="rounded-lg bg-gray-100 px-4 py-2 text-center text-gray-700 hover:bg-gray-200">
            Kembali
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

    <div class="rounded-xl bg-green-700 p-6 text-white shadow-sm">
        <p class="text-sm text-green-100">Total Saldo Poin</p>
        <h2 class="mt-2 text-4xl font-bold">
            {{ number_format($totalPoints, 0, ',', '.') }}
        </h2>
        <p class="mt-2 text-sm text-green-100">
            Poin milik {{ $customer->name }}
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold text-gray-800">
            Tambah atau Kurangi Poin
        </h2>

        <form action="{{ route('admin.loyalty-points.store', $customer->id) }}"
              method="POST"
              class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Jenis Transaksi
                    </label>

                    <select name="type" required
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
                        <option value="masuk" {{ old('type') == 'masuk' ? 'selected' : '' }}>
                            Tambah Poin
                        </option>
                        <option value="keluar" {{ old('type') == 'keluar' ? 'selected' : '' }}>
                            Kurangi Poin
                        </option>
                    </select>

                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Jumlah Poin
                    </label>

                    <input type="number"
                           name="points"
                           value="{{ old('points') }}"
                           min="1"
                           max="1000000"
                           required
                           placeholder="Contoh: 50"
                           class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">

                    @error('points')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Keterangan
                </label>

                <textarea name="description"
                          rows="3"
                          placeholder="Contoh: Bonus poin pelanggan"
                          class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-lg bg-green-600 px-5 py-2.5 font-semibold text-white hover:bg-green-700">
                    Simpan Transaksi Poin
                </button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="font-bold text-gray-800">
                Riwayat Transaksi Poin
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Jumlah</th>
                        <th class="px-5 py-4">Pesanan</th>
                        <th class="px-5 py-4">Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($history as $item)
                        <tr>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($item->type === 'masuk')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Masuk
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Keluar
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                {{ $item->type === 'masuk' ? '+' : '-' }}{{ number_format($item->points, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->order?->order_number ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->description ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                Belum ada riwayat poin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $history->links() }}
        </div>
    </div>

</div>
@endsection
