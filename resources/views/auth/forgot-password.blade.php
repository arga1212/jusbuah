<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-text-primary">Reset Password</h1>
        <p class="text-sm text-text-secondary mt-2">Masukkan email Anda dan kami akan mengirimkan link untuk reset password.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-text-primary" />
            <x-text-input id="email" class="block mt-1.5 w-full rounded-xl border-border shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm py-3 px-4" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="w-full flex justify-center items-center px-6 py-3 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            {{ __('Kirim Link Reset') }}
        </button>

        <p class="text-center text-sm text-text-secondary mt-6">
            <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-medium">Kembali ke login</a>
        </p>
    </form>
</x-guest-layout>
