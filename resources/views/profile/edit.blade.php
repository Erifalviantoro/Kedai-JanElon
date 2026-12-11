
<x-app-layout>

    {{-- Header Halaman --}}
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800">
                Pengaturan Profil
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola informasi pribadi dan keamanan akun Kedai Jan Elon.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Informasi Halaman --}}
            <div class="mb-8">
                <div class="flex items-center gap-4 bg-green-50 border border-green-100 rounded-2xl p-5">
                    <div class="w-14 h-14 rounded-xl bg-green-700 flex items-center justify-center shadow-md">
                        <span class="text-xl font-extrabold text-white">
                            KJ
                        </span>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Profil Akun
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Pastikan informasi akun kamu selalu terbaru dan aman.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informasi Profil --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-7">

                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Informasi Pribadi
                            </h3>
                            <p class="text-xs text-gray-500">
                                Perbarui nama dan alamat email akun.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>

            </div>

            {{-- Keamanan Akun --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-7">

                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Keamanan Akun
                            </h3>
                            <p class="text-xs text-gray-500">
                                Ubah password untuk menjaga keamanan akun.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>

            </div>

            {{-- Hapus Akun --}}
            <div class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">

                <div class="px-6 py-5 border-b border-red-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Hapus Akun
                            </h3>
                            <p class="text-xs text-gray-500">
                                Penghapusan akun merupakan tindakan permanen.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>

            </div>

            {{-- Footer --}}
            <div class="text-center mt-8">
                <p class="text-xs text-gray-400">
                    &copy; {{ date('Y') }} Kedai Jan Elon. All rights reserved.
                </p>
            </div>

        </div>
    </div>

</x-app-layout>
