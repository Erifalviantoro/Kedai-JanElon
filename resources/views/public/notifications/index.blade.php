@extends('public.layouts.app')

@section('title', 'Notifikasi - Kedai Jan Elon')

@section('content')

<div class="max-w-5xl mx-auto px-4 py-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Notifikasi
            </h1>

            <p class="text-gray-500 mt-2">
                Informasi terbaru mengenai pesanan dan pembayaran Anda.
            </p>
        </div>

        @if($unreadCount > 0)
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf

                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-green-700 text-white font-semibold hover:bg-green-800 transition">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif

    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

        @forelse($notifications as $notification)

            @php
                $data = $notification->data;
                $isUnread = is_null($notification->read_at);
            @endphp

            <div class="p-5 border-b last:border-b-0
                {{ $isUnread ? 'bg-green-50' : 'bg-white' }}">

                <div class="flex items-start gap-4">

                    <div class="w-12 h-12 shrink-0 rounded-full flex items-center justify-center
                        {{ $isUnread ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">

                        <span class="material-symbols-outlined text-2xl">
                            notifications
                        </span>

                    </div>

                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h3 class="font-bold text-gray-800">
                                {{ $data['title'] ?? 'Notifikasi Kedai Jan Elon' }}
                            </h3>

                            @if($isUnread)
                                <span class="text-xs px-2 py-1 rounded-full bg-green-700 text-white">
                                    Baru
                                </span>
                            @endif

                        </div>

                        <p class="text-gray-600 mt-2">
                            {{ $data['message'] ?? 'Anda memiliki notifikasi baru.' }}
                        </p>

                        <p class="text-xs text-gray-400 mt-3">
                            {{ $notification->created_at->format('d M Y, H:i') }}
                        </p>

                        <form
                            action="{{ route('notifications.read', $notification->id) }}"
                            method="POST"
                            class="mt-3">

                            @csrf

                            <button type="submit"
                                class="text-sm font-semibold text-green-700 hover:text-green-900">

                                {{ $isUnread ? 'Lihat Notifikasi' : 'Lihat Kembali' }}

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-16 px-5">

                <span class="material-symbols-outlined text-6xl text-gray-300">
                    notifications_off
                </span>

                <h3 class="text-xl font-bold text-gray-700 mt-4">
                    Belum Ada Notifikasi
                </h3>

                <p class="text-gray-500 mt-2">
                    Notifikasi pesanan dan pembayaran Anda akan muncul di sini.
                </p>

            </div>

        @endforelse

    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>

</div>

@endsection