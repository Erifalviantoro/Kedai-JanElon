
<x-guest-layout>

    <div class="mb-8 text-center">

            <div class="flex justify-center mb-4">
                <div class="bg-green-100 text-green-700 rounded-2xl p-4">
                    <span class="material-symbols-outlined text-4xl">
                        person_add
                    </span>
                </div>
            </div>
        </div>

        <h1 class="text-2xl font-extrabold text-gray-900">
            Buat Akun Pelanggan
        </h1>

        <p class="text-sm text-gray-500 mt-2">
            Daftar untuk mulai berbelanja di Kedai Jan Elon.
        </p>

    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- NAMA --}}
        <div>
            <x-input-label for="name" value="Nama Lengkap" />

            <x-text-input
                id="name"
                class="block mt-1 w-full"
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

        {{-- EMAIL --}}
        <div class="mt-4">
            <x-input-label for="email" value="Alamat Email" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="Masukkan alamat email"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- PASSWORD --}}
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Buat password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- TOMBOL --}}
        <div class="mt-6 space-y-4">

            <x-primary-button class="w-full justify-center bg-green-700 hover:bg-green-800">
                Daftar Sekarang
            </x-primary-button>

            <div class="text-center">
                <span class="text-sm text-gray-600">
                    Sudah memiliki akun?
                </span>

                <a href="{{ route('login') }}"
                   class="text-sm font-semibold text-green-700 hover:underline">
                    Masuk di sini
                </a>
            </div>

        </div>

    </form>

    <div class="mt-6 text-center">
        <p class="text-xs text-gray-500">
            © {{ date('Y') }} Kedai Jan Elon.
            Semua hak dilindungi.
        </p>
    </div>

</x-guest-layout>
