```blade
@extends('admin.layouts.app')

@section('title', 'Pengelolaan Pesanan - Kedai Jan Elon')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Pengelolaan Pesanan
        </h1>
        <p class="mt-2 text-gray-500">
            Kelola dan perbarui status pesanan pelanggan.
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

    {{-- PENCARIAN DAN FILTER --}}
    <form method="GET"
          action="{{ route('admin.orders.index') }}"
          class="mb-6 flex flex-col gap-3 md:flex-row">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nomor pesanan atau nama pelanggan..."
            class="flex-1 rounded-lg border-gray-300"
        >

        <select name="status" class="rounded-lg border-gray-300">
            <option value="">Semua Status</option>

            @foreach(['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit"
                class="rounded-lg bg-green-700 px-6 py-2 text-white hover:bg-green-800">
            Cari
        </button>

        <a href="{{ route('admin.orders.index') }}"
           class="rounded-lg bg-gray-200 px-6 py-2 text-center text-gray-700 hover:bg-gray-300">
            Reset
        </a>
    </form>

    {{-- TABEL PESANAN --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow">
        <table class="w-full text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Nomor Pesanan</th>
                    <th class="p-4">Pelanggan</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr class="border-t">

                        <td class="p-4">
                            {{ $orders->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4 font-semibold">
                            {{ $order->order_number }}
                        </td>

                        <td class="p-4">
                            {{ $order->user->name ?? 'Pelanggan' }}
                        </td>

                        <td class="p-4">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <td class="p-4">
                            {{ $order->created_at->format('d-m-Y H:i') }}
                        </td>

                        <td class="p-4">
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="p-4">
                            <div class="flex min-w-40 flex-col gap-2">

                                {{-- DETAIL --}}
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="rounded-lg bg-blue-600 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-blue-700">
                                    Detail Pesanan
                                </a>

                                {{-- CETAK INVOICE --}}
                                <a href="{{ route('admin.orders.invoice', $order->id) }}"
                                   target="_blank"
                                   class="rounded-lg bg-green-700 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-green-800">
                                    Cetak Invoice
                                </a>

                                {{-- UPDATE STATUS --}}
                                <form
                                    action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                    method="POST"
                                    class="flex flex-col gap-2"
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

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7"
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
        {{ $orders->links() }}
    </div>

</div>
@endsection