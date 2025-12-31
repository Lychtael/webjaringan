<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-[#1a1a1a]">Bergabung ke Garden</h2>
        <p class="text-sm text-gray-500 mt-2">Buat akun untuk mulai berdiskusi dan menyimpan catatan favorit kamu.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-[11px] uppercase tracking-widest text-gray-400" />
            <x-text-input id="name" class="block mt-1 w-full bg-gray-50/50 border-gray-200 focus:border-green-600 focus:ring-green-600 rounded-xl" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-[11px] uppercase tracking-widest text-gray-400" />
            <x-text-input id="email" class="block mt-1 w-full bg-gray-50/50 border-gray-200 focus:border-green-600 focus:ring-green-600 rounded-xl" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-[11px] uppercase tracking-widest text-gray-400" />
            <x-text-input id="password" class="block mt-1 w-full bg-gray-50/50 border-gray-200 focus:border-green-600 focus:ring-green-600 rounded-xl"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-[11px] uppercase tracking-widest text-gray-400" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full bg-gray-50/50 border-gray-200 focus:border-green-600 focus:ring-green-600 rounded-xl"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-10 space-y-4">
            <x-primary-button class="w-full justify-center py-3 bg-[#1a1a1a] hover:bg-green-800 rounded-full transition-all">
                {{ __('Daftar Sekarang') }}
            </x-primary-button>

            <div class="text-center pt-4 border-t border-gray-100">
                <p class="text-sm text-gray-500">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-green-700 font-bold hover:underline decoration-2">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </form>
</x-guest-layout>