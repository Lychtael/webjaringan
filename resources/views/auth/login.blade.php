<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-[#1a1a1a]">Selamat Datang Kembali</h2>
        <p class="text-sm text-gray-500 mt-2">Silahkan masuk untuk membaca catatan lengkap dan berdiskusi.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[11px] uppercase tracking-widest text-gray-400" />
            <x-text-input id="email" class="block mt-1 w-full bg-gray-50/50 border-gray-200 focus:border-green-600 focus:ring-green-600 rounded-xl" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-[11px] uppercase tracking-widest text-gray-400" />
            <x-text-input id="password" class="block mt-1 w-full bg-gray-50/50 border-gray-200 focus:border-green-600 focus:ring-green-600 rounded-xl"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500" name="remember">
                <span class="ms-2 text-xs text-gray-600">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs text-gray-400 hover:text-green-700 underline underline-offset-4" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <div class="mt-10 space-y-4">
            <x-primary-button class="w-full justify-center py-3 bg-[#1a1a1a] hover:bg-green-800 rounded-full transition-all">
                {{ __('Masuk ke Garden') }}
            </x-primary-button>

            <div class="text-center pt-4 border-t border-gray-100">
                <p class="text-sm text-gray-500">
                    Belum punya akses? 
                    <a href="{{ route('register') }}" class="text-green-700 font-bold hover:underline decoration-2">
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>
    </form>
</x-guest-layout>