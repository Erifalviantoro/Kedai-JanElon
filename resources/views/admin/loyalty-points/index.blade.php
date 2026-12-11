
@extends('admin.layouts.app')

@section('title', 'Program Poin Loyalitas')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Program Poin Loyalitas
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Lihat saldo dan riwayat poin seluruh pelanggan.
        </p>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <form method="GET"
              action="{{ route('admin.loyalty-points.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau email pelanggan..."
                   class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">

            <button type="submit"
                    class="rounded-lg bg-green-600 px-5 py-2.5 font-semibold text-white hover:bg-green-700">
                Cari
            </button>

            <a href="{{ route('admin.loyalty-points.index') }}"
               class="rounded-lg bg-gray-100 px-5 py-2.5 text-center text-gray-700 hover:bg-gray-200">
                Reset
            </a>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama Pelanggan</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Total Poin</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $customer->name }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $customer->email }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 font-semibold text-green-700">
                                    {{ number_format($customer->total_points ?? 0, 0, ',', '.') }} poin
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.loyalty-points.show', $customer->id) }}"
                                   class="inline-block rounded-lg bg-blue-100 px-4 py-2 font-medium text-blue-700 hover:bg-blue-200">
                                    Detail Poin
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="px-5 py-10 text-center text-gray-500">
                                Belum ada pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $customers->links() }}
        </div>
    </div>

</div>
@endsection
