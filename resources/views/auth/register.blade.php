
<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-50 via-gray-50 to-emerald-100 px-4 py-10">

        <div class="w-full max-w-md">

            {{-- Kartu Register --}}
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

                {{-- Header --}}
                <div class="px-8 pt-8 pb-6 text-center">

                    {{-- Logo KJ --}}
                    <div class="mx-auto mb-5 w-16 h-16 rounded-2xl bg-green-700 flex items-center justify-center shadow-lg shadow-green-700/20">
                        <span class="text-2xl font-extrabold text-white tracking-wider">
                            KJ
                        </span>
                    </div>

                    <h1 class="text-2xl font-extrabold text-gray-800">
                        Buat Akun Pelanggan
                    </h1>

                    <p class="mt-2 text-sm text-gray-500">
                        Bergabung dan mulai berbelanja di Kedai Jan Elon.
                    </p>
                </div>

                {{-- Form --}}
                <div class="px-8 pb-8">

                    @if ($errors->any())
                        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4">
                            <div class="font-semibold text-red-700 mb-2">
                                Terjadi kesalahan:
                            </div>

                            <ul class="list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Nama --}}
                        <div class="mb-5">
                            <x-input-label for="name" value="Nama Lengkap" class="font-semibold text-gray-700" />

                            <x-text-input
                                id="name"
                                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600"
                                type="text"
                                name="name"
                                :value="old('name')"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap"
                            />

                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        {{-- Email --}}
                        <div class="mb-5">
                            <x-input-label for="email" value="Alamat Email" class="font-semibold text-gray-700" />

                            <x-text-input
                                id="email"
                                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                autocomplete="username"
                                placeholder="contoh@email.com"
                            />

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- Password --}}
                        <div class="mb-5">
                            <x-input-label for="password" value="Password" class="font-semibold text-gray-700" />

                            <x-text-input
                                id="password"
                                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                            />

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="mb-6">
                            <x-input-label for="password_confirmation" value="Konfirmasi Password" class="font-semibold text-gray-700" />

                            <x-text-input
                                id="password_confirmation"
                                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Masukkan ulang password"
                            />

                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        {{-- Tombol Daftar --}}
                        <button
                            type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-green-700 hover:bg-green-800 text-white font-bold text-sm tracking-wide shadow-md shadow-green-700/20 transition duration-200 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2"
                        >
                            DAFTAR SEKARANG
                        </button>
                    </form>

                    {{-- Login --}}
                    <div class="mt-7 text-center border-t border-gray-100 pt-5">
                        <p class="text-sm text-gray-500">
                            Sudah memiliki akun?
                            <a
                                href="{{ route('login') }}"
                                class="font-bold text-green-700 hover:text-green-800 hover:underline"
                            >
                                Masuk di sini
                            </a>
                        </p>
                    </div>

                </div>
            </div>

            {{-- Footer --}}
            <p class="text-center text-xs text-gray-400 mt-6">
                &copy; {{ date('Y') }} Kedai Jan Elon. All rights reserved.
            </p>

        </div>
    </div>
</x-guest-layout>
