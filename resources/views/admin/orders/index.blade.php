@extends('admin.layouts.app')

@section('title', 'Pengelolaan Pesanan - Kedai Jan Elon')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Pengelolaan Pesanan
        </h1>
        <p class="mt-2 text-gray-500">
            Kelola pesanan, pembayaran, voucher, dan status pesanan pelanggan.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            <p class="font-semibold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PENCARIAN DAN FILTER --}}
    <form method="GET"
          action="{{ route('admin.orders.index') }}"
          class="mb-6 grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-4">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nomor pesanan atau nama pelanggan..."
            class="rounded-lg border-gray-300"
        >

        {{-- FILTER STATUS PESANAN --}}
        <select name="status" class="rounded-lg border-gray-300">
            <option value="">Semua Status Pesanan</option>

            @foreach(['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        {{-- FILTER STATUS PEMBAYARAN --}}
        <select name="payment_status" class="rounded-lg border-gray-300">
            <option value="">Semua Status Pembayaran</option>

            <option value="menunggu_pembayaran"
                @selected(request('payment_status') === 'menunggu_pembayaran')>
                Menunggu Pembayaran
            </option>

            <option value="menunggu_verifikasi"
                @selected(request('payment_status') === 'menunggu_verifikasi')>
                Menunggu Verifikasi
            </option>

            <option value="berhasil"
                @selected(request('payment_status') === 'berhasil')>
                Berhasil
            </option>

            <option value="ditolak"
                @selected(request('payment_status') === 'ditolak')>
                Ditolak
            </option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="flex-1 rounded-lg bg-green-700 px-5 py-2 text-white hover:bg-green-800">
                Cari
            </button>

            <a href="{{ route('admin.orders.index') }}"
               class="flex-1 rounded-lg bg-gray-200 px-5 py-2 text-center text-gray-700 hover:bg-gray-300">
                Reset
            </a>
        </div>
    </form>

    {{-- TABEL PESANAN --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow">
        <table class="w-full text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Nomor Pesanan</th>
                    <th class="p-4">Pelanggan</th>
                    <th class="p-4">Rincian Pembayaran</th>
                    <th class="p-4">Metode & Status Bayar</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status Pesanan</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)

                    @php
                        $paymentMethodLabels = [
                            'qris' => 'QRIS',
                            'transfer' => 'Transfer Bank',
                            'cash' => 'Tunai / Cash',
                        ];

                        $paymentStatusLabels = [
                            'menunggu_pembayaran' => 'Menunggu Pembayaran',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'berhasil' => 'Berhasil',
                            'ditolak' => 'Ditolak',
                        ];

                        $paymentStatusClasses = [
                            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                            'menunggu_verifikasi' => 'bg-blue-100 text-blue-700',
                            'berhasil' => 'bg-green-100 text-green-700',
                            'ditolak' => 'bg-red-100 text-red-700',
                        ];

                        $statusClass = match($order->status) {
                            'menunggu' => 'bg-yellow-100 text-yellow-700',
                            'diproses' => 'bg-blue-100 text-blue-700',
                            'dikirim' => 'bg-purple-100 text-purple-700',
                            'selesai' => 'bg-green-100 text-green-700',
                            'dibatalkan' => 'bg-red-100 text-red-700',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp

                    <tr class="border-t align-top hover:bg-gray-50">

                        {{-- NOMOR URUT --}}
                        <td class="p-4">
                            {{ $orders->firstItem() + $loop->index }}
                        </td>

                        {{-- NOMOR PESANAN --}}
                        <td class="p-4 font-semibold text-gray-800">
                            {{ $order->order_number }}
                        </td>

                        {{-- PELANGGAN --}}
                        <td class="p-4">
                            {{ $order->user->name ?? 'Pelanggan' }}
                        </td>

                        {{-- RINCIAN PEMBAYARAN --}}
                        <td class="p-4">
                            <div class="min-w-44 space-y-1">

                                <div class="text-gray-600">
                                    Subtotal:
                                    Rp{{ number_format($order->subtotal_amount ?? $order->total_amount, 0, ',', '.') }}
                                </div>

                                @if($order->loyaltyVoucher)
                                    <div class="text-green-700">
                                        Voucher:
                                        {{ $order->loyaltyVoucher->title }}
                                    </div>
                                @endif

                                @if(($order->discount_amount ?? 0) > 0)
                                    <div class="text-red-600">
                                        Diskon:
                                        -Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                                    </div>
                                @endif

                                <div class="font-bold text-gray-900">
                                    Total:
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>

                            </div>
                        </td>

                        {{-- METODE DAN STATUS PEMBAYARAN --}}
                        <td class="p-4">
                            <div class="min-w-40 space-y-2">

                                <div class="font-medium text-gray-700">
                                    {{ $paymentMethodLabels[$order->payment_method] ?? 'Belum dipilih' }}
                                </div>

                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $paymentStatusClasses[$order->payment_status] ?? 'bg-gray-100 text-gray-700' }}">

                                    {{ $paymentStatusLabels[$order->payment_status] ?? 'Belum diketahui' }}

                                </span>

                                @if($order->payment_status === 'menunggu_verifikasi')
                                    <p class="text-xs text-blue-600">
                                        Perlu verifikasi pembayaran
                                    </p>
                                @elseif($order->payment_status === 'ditolak')
                                    <p class="text-xs text-red-600">
                                        Bukti pembayaran ditolak
                                    </p>
                                @endif

                            </div>
                        </td>

                        {{-- TANGGAL --}}
                        <td class="p-4 whitespace-nowrap">
                            {{ $order->created_at->format('d-m-Y H:i') }}
                        </td>

                        {{-- STATUS PESANAN --}}
                        <td class="p-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="p-4">
                            <div class="flex min-w-40 flex-col gap-2">

                                {{-- DETAIL --}}
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="rounded-lg bg-blue-600 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-blue-700">
                                    Detail Pesanan
                                </a>

                                {{-- INVOICE --}}
                                <a href="{{ route('admin.orders.invoice', $order->id) }}"
                                   target="_blank"
                                   class="rounded-lg bg-green-700 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-green-800">
                                    Cetak Invoice
                                </a>

                                {{-- STATUS TERMINAL --}}
                                @if(in_array($order->status, ['selesai', 'dibatalkan']))

                                    <div class="rounded-lg bg-gray-100 px-3 py-2 text-center text-xs text-gray-500">
                                        Status sudah final
                                    </div>

                                @else

                                    {{-- UBAH STATUS PESANAN --}}
                                    <form
                                        action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                        method="POST"
                                        class="flex flex-col gap-2"
                                        onsubmit="return confirmStatusChange(this)"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                class="rounded-lg border-gray-300 text-xs">

                                            @foreach(['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $status)
                                                <option value="{{ $status }}"
                                                    @selected($order->status === $status)>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach

                                        </select>

                                        <button type="submit"
                                                class="rounded-lg bg-gray-700 px-3 py-2 text-xs font-semibold text-white hover:bg-gray-800">
                                            Simpan Status
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8"
                            class="p-8 text-center text-gray-500">
                            Belum ada pesanan yang ditemukan.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $orders->appends(request()->query())->links() }}
    </div>

</div>

<script>
    function confirmStatusChange(form) {
        const status = form.querySelector('[name="status"]').value;

        if (status === 'dibatalkan') {
            return confirm(
                'Apakah kamu yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan dan voucher akan diperiksa.'
            );
        }

        return confirm('Apakah kamu yakin ingin memperbarui status pesanan?');
    }
</script>
@endsection