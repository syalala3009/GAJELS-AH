<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-sm flex-col gap-2">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 font-medium mb-2" wire:navigate>
                    <img src="{{ asset('logo/logoTM.png') }}" alt="Logo SMK Tunas Media" class="h-16 w-16 object-contain">
                    <div class="text-center">
                        <h2 class="text-xl font-bold text-gray-900">SMK Tunas Media</h2>
                        <p class="text-xs text-gray-600">Sistem Seleksi Bakat Minat</p>
                    </div>
                </a>
                <div class="flex flex-col gap-6 bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
