
@extends('public.layouts.app')

@section('title', 'Poin Loyalitas')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Poin Loyalitas
        </h1>

        <p class="text-gray-500 mt-2">
            Pantau saldo dan riwayat poin loyalitas kamu.
        </p>
    </div>

    {{-- Saldo Poin --}}
    <div class="bg-green-700 rounded-2xl p-8 text-white mb-8">
        <p class="text-green-100 text-sm">
            Total Poin Kamu
        </p>

        <div class="text-4xl font-bold mt-2">
            {{ number_format($totalPoints, 0, ',', '.') }}
            <span class="text-xl">Poin</span>
        </div>

        <p class="text-green-100 text-sm mt-4">
            Kumpulkan poin dari transaksi pesanan yang telah selesai.
        </p>
    </div>

    {{-- Riwayat Poin --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-800">
                Riwayat Poin
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar seluruh transaksi poin kamu.
            </p>
        </div>

        @if($history->count() > 0)

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4">Nomor Pesanan</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4 text-right">Jumlah Poin</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($history as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $item->description ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $item->order?->order_number ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if(in_array($item->type, ['masuk', 'registrasi']))
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700">
                                            Poin Masuk
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700">
                                            Poin Keluar
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right font-semibold
                                   {{ in_array($item->type, ['masuk', 'registrasi']) ? 'text-green-600' : 'text-red-600' }} ">

                                    {{ in_array($item->type, ['masuk', 'registrasi']) ? '+' : '-' }}
                                    {{ number_format($item->points, 0, ',', '.') }}

                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="p-6">
                {{ $history->links() }}
            </div>

        @else

            <div class="text-center py-12 px-6">
                <p class="text-gray-500">
                    Belum ada riwayat poin loyalitas.
                </p>

                <p class="text-sm text-gray-400 mt-2">
                    Poin akan tercatat setelah pesanan kamu selesai.
                </p>
            </div>

        @endif

    </div>

</div>
@endsection
