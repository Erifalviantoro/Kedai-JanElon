
<x-guest-layout>

    <div class="mb-8 text-center">

        <div class="flex justify-center mb-4">
            <div class="w-20 h-20 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center">
                <span class="text-3xl font-extrabold tracking-wide">
                    KJ
                </span>
            </div>
        </div>

        <h1 class="text-2xl font-extrabold text-gray-900">
            Kedai Jan Elon
        </h1>

        <p class="text-sm text-gray-500 mt-2">
            Silakan masuk ke akun Anda
        </p>

    </div>

    {{-- STATUS LOGIN --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- FORM LOGIN --}}
    <form method="POST" action="{{ route('login') }}">

        @csrf

        {{-- EMAIL --}}
        <div>
            <x-input-label for="email" value="Alamat Email" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email Anda"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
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
                autocomplete="current-password"
                placeholder="Masukkan password Anda"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        {{-- INGAT SAYA --}}
        <div class="block mt-4">

            <label for="remember_me" class="inline-flex items-center">

                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 text-green-700 shadow-sm focus:ring-green-600"
                    name="remember"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Ingat saya
                </span>

            </label>

        </div>

        {{-- TOMBOL LOGIN --}}
        <div class="mt-6">

            <x-primary-button class="w-full justify-center bg-green-700 hover:bg-green-800">
                Masuk
            </x-primary-button>

        </div>

        {{-- LINK REGISTRASI --}}
        @if (Route::has('register'))
            <div class="mt-5 text-center">

                <p class="text-sm text-gray-600">
                    Belum punya akun?

                    <a href="{{ route('register') }}"
                    class="font-bold text-green-700 hover:text-green-800 hover:underline">
                        Daftar sekarang
                    </a>
                </p>

            </div>
        @endif

    </form>

    <div class="mt-6 text-center">

        <p class="text-xs text-gray-500">
            © {{ date('Y') }} Kedai Jan Elon. Semua hak dilindungi.
        </p>

    </div>

</x-guest-layout>
