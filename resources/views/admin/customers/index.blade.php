
@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Data Pelanggan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola dan lihat informasi pelanggan Kedai Jan Elon.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-lg bg-green-100 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pencarian --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

        <form action="{{ route('admin.customers.index') }}"
              method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau email pelanggan..."
                   class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-green-600 focus:outline-none focus:ring-1 focus:ring-green-600">

            <button type="submit"
                    class="rounded-lg bg-green-700 px-6 py-3 text-sm font-semibold text-white hover:bg-green-800">
                Cari
            </button>

            @if(request('search'))
                <a href="{{ route('admin.customers.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            @endif

        </form>

    </div>

    {{-- Tabel Pelanggan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Pelanggan</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Tanggal Bergabung</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($customers as $customer)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $customer->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->email }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.customers.show', $customer->id) }}"
                                   class="font-semibold text-blue-600 hover:text-blue-800">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="px-6 py-10 text-center text-gray-500">
                                Belum ada pelanggan yang terdaftar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="border-t border-gray-100 px-6 py-4">
            {{ $customers->links() }}
        </div>

    </div>

</div>

@endsection
