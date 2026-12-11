
@extends('admin.layouts.app')

@section('title', 'Detail Kasbon')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.kasbons.index') }}"
           class="text-sm text-green-700 hover:underline">
            ← Kembali ke Daftar Kasbon
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Detail Kasbon
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Informasi kasbon dan pembayaran pelanggan.
                </p>
            </div>

            @if($kasbon->status === 'lunas')
                <span class="inline-flex px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                    Lunas
                </span>
            @else
                <span class="inline-flex px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                    Belum Lunas
                </span>
            @endif
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg">
            <p class="font-semibold mb-1">Pembayaran belum berhasil:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Pelanggan --}}
    <div class="bg-white rounded-xl border shadow-sm p-6">

        <h2 class="font-bold text-gray-800 text-lg mb-4">
            Informasi Pelanggan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-gray-500">Nama Pelanggan</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $kasbon->user->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $kasbon->user->email }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">ID Kasbon</p>
                <p class="font-semibold text-gray-800 mt-1">
                    #{{ $kasbon->id }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nomor Pesanan</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $kasbon->order?->order_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Dicatat</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $kasbon->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jatuh Tempo</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $kasbon->due_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>

        </div>

        @if($kasbon->notes)
            <div class="mt-5 pt-5 border-t">
                <p class="text-sm text-gray-500">Catatan</p>
                <p class="text-gray-800 mt-1 whitespace-pre-line">
                    {{ $kasbon->notes }}
                </p>
            </div>
        @endif

    </div>

    {{-- Ringkasan Pembayaran --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl border shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Kasbon</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">
                Rp{{ number_format($kasbon->amount, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white rounded-xl border shadow-sm p-6">
            <p class="text-sm text-gray-500">Sudah Dibayar</p>
            <p class="text-2xl font-bold text-green-600 mt-2">
                Rp{{ number_format($kasbon->paid_amount, 0, ',', '.') }}
            </p>
        </div>
        <div>
            <label for="notes"
                class="block text-sm font-medium text-gray-700 mb-2">
                Catatan Pembayaran
            </label>

            <textarea
                name="notes"
                id="notes"
                rows="3"
                maxlength="1000"
                placeholder="Contoh: Pembayaran kasbon tahap pertama"
                class="w-full rounded-lg border-gray-300 focus:ring-green-600 focus:border-green-600">{{ old('notes') }}</textarea>

            @error('notes')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="bg-white rounded-xl border shadow-sm p-6">
            <p class="text-sm text-gray-500">Sisa Kasbon</p>
            <p class="text-2xl font-bold text-red-600 mt-2">
                Rp{{ number_format($kasbon->remaining_amount, 0, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- Riwayat Pembayaran --}}
    <div class="bg-white rounded-xl border shadow-sm overflow-hidden">

        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-800">
                Riwayat Pembayaran
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar pembayaran yang telah diterima.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Nominal</th>
                        <th class="px-5 py-4">Diterima Oleh</th>
                        <th class="px-5 py-4">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($kasbon->payments->sortByDesc('paid_at') as $payment)
                        <tr>
                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $payment->paid_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-green-600 whitespace-nowrap">
                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $payment->receiver?->name ?? 'Tidak tersedia' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $payment->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="px-5 py-8 text-center text-gray-500">
                                Belum ada pembayaran yang tercatat.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    {{-- Form Pembayaran --}}
    @if($kasbon->status !== 'lunas')

        <div class="bg-white rounded-xl border shadow-sm p-6">

            <h2 class="text-lg font-bold text-gray-800 mb-2">
                Catat Pembayaran
            </h2>

            <p class="text-sm text-gray-500 mb-5">
                Masukkan nominal pembayaran yang diterima dari pelanggan.
            </p>

            <form action="{{ route('admin.kasbons.pay', $kasbon->id) }}"
                  method="POST"
                  class="space-y-4">

                @csrf

                <div>
                    <label for="paid_amount"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Nominal Pembayaran (Rp)
                    </label>

                    <input
                        type="number"
                        name="paid_amount"
                        id="paid_amount"
                        min="0.01"
                        max="{{ $kasbon->remaining_amount }}"
                        step="0.01"
                        required
                        value="{{ old('paid_amount') }}"
                        placeholder="Contoh: 50000"
                        class="w-full rounded-lg border-gray-300 focus:ring-green-600 focus:border-green-600">

                    @error('paid_amount')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-2">
                        Maksimal pembayaran:
                        Rp{{ number_format($kasbon->remaining_amount, 0, ',', '.') }}
                    </p>
                </div>

                <button
                    type="submit"
                    onclick="return confirm('Apakah kamu yakin ingin mencatat pembayaran ini?')"
                    class="px-6 py-3 bg-green-700 text-white rounded-lg hover:bg-green-800">
                    Simpan Pembayaran
                </button>

            </form>

        </div>

    @else

        <div class="bg-green-50 border border-green-200 rounded-xl p-6">
            <h2 class="font-bold text-green-800">
                Kasbon Sudah Lunas
            </h2>

            <p class="text-sm text-green-700 mt-2">
                Seluruh nominal kasbon pelanggan telah dibayarkan.
            </p>
        </div>

    @endif

</div>
@endsection
