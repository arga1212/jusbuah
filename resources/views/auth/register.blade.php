<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-text-primary">Buat akun baru</h1>
        <p class="text-sm text-text-secondary mt-2">Bergabung dengan Monitoring Buah</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-sm font-medium text-text-primary" />
            <x-text-input id="name" class="block mt-1.5 w-full rounded-xl border-border shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm py-3 px-4" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-text-primary" />
            <x-text-input id="email" class="block mt-1.5 w-full rounded-xl border-border shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm py-3 px-4" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-text-primary" />
            <x-text-input id="password" class="block mt-1.5 w-full rounded-xl border-border shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm py-3 px-4"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-sm font-medium text-text-primary" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full rounded-xl border-border shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm py-3 px-4"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full flex justify-center items-center px-6 py-3 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            {{ __('Daftar') }}
        </button>

        <p class="text-center text-sm text-text-secondary mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-medium">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
