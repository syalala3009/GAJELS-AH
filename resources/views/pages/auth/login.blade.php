<x-layouts::auth>
    <div class="flex flex-col gap-6">
        <!-- Header -->
        <div class="text-center mb-2">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Masuk</h1>
            <p class="text-sm text-gray-500">Silakan masuk ke akun Anda</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <!-- Info Box -->
        <div class="bg-orange-50 border border-orange-100 rounded-lg p-3">
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 text-orange-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <div class="flex-1">
                    <p class="text-xs text-orange-900 font-medium mb-1">Cara Login:</p>
                    <p class="text-xs text-orange-800">Gunakan <span class="font-semibold">No. Peserta</span> dan <span class="font-semibold">Tanggal Lahir</span> (DDMMYYYY)</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Email or No. Peserta -->
            <div>
                <flux:input
                    name="email"
                    :label="__('Email atau No. Peserta')"
                    :value="old('email')"
                    type="text"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="Masukkan email atau nomor peserta"
                />
            </div>

            <!-- Password -->
            <div>
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Masukkan password')"
                    viewable
                />
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Ingat saya')" :checked="old('remember')" />

            <div class="flex items-center justify-end pt-1">
                <flux:button variant="primary" type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-medium py-2.5 rounded-lg transition-colors" data-test="login-button">
                    {{ __('Masuk') }}
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="text-center pt-2">
                <span class="text-xs text-gray-500">{{ __('Belum punya akun?') }}</span>
                <flux:link :href="route('register')" wire:navigate class="text-xs text-orange-600 hover:text-orange-700 font-medium ml-1">{{ __('Daftar sekarang') }}</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
