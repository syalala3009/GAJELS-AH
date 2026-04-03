<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/app.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SBM') }} - Siswa</title>
    @include('partials.head')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-gray-50" x-data="{ sidebarOpen: false }">

    <!-- Sidebar Overlay -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/30 backdrop-blur-sm z-40 md:hidden"
         style="display: none;">
    </div>

    <!-- Sidebar Mobile -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-in-out duration-300 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="fixed left-0 top-0 h-full w-64 bg-purple-800 z-50 md:hidden shadow-xl"
         style="display: none;">

        <!-- Sidebar Header -->
        <div class="flex items-center justify-between p-4 border-b border-purple-700">
            <div class="flex items-center gap-2 text-white">
                <img src="{{ asset('logo/logoTM.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                <span class="font-semibold">Menu</span>
            </div>
            <button @click="sidebarOpen = false" class="text-white p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Menu -->
        <nav class="p-4 space-y-2">
            <a href="{{ route('siswa.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('siswa.dashboard') ? 'bg-purple-700' : 'hover:bg-purple-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('siswa.hasil-seleksi') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('siswa.hasil-seleksi') ? 'bg-purple-700' : 'hover:bg-purple-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Hasil Seleksi
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('profile.*') ? 'bg-purple-700' : 'hover:bg-purple-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profil
            </a>

            <div class="border-t border-purple-700 my-4"></div>

            <!-- ✅ Logout di sidebar - styling konsisten dengan menu lainnya -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-purple-700 w-full text-left">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </nav>
    </div>

    <flux:header class="border-b border-purple-900 bg-purple-800 print:hidden">
        <!-- Hamburger Button (Mobile Only) -->
        <button @click="sidebarOpen = true" class="md:hidden text-white p-2 mr-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <flux:brand
            logo="{{ asset('logo/logoTM.png') }}"
            name="SBM - Siswa"
            href="{{ route('siswa.dashboard') }}"
            class="text-white"
        />
        <flux:spacer />

        <!-- ✅ Navbar desktop -->
        <flux:navbar class="hidden md:flex text-white">
            <flux:navbar.item href="{{ route('siswa.dashboard') }}" :current="request()->routeIs('siswa.dashboard')">
                Dashboard
            </flux:navbar.item>
            <flux:navbar.item href="{{ route('siswa.hasil-seleksi') }}" :current="request()->routeIs('siswa.hasil-seleksi')">
                Hasil Seleksi
            </flux:navbar.item>
            <flux:navbar.item href="{{ route('profile.edit') }}" :current="request()->routeIs('profile.*')">
                Profil
            </flux:navbar.item>
        </flux:navbar>

        <flux:spacer />

        <!-- ✅ Logout button visible di desktop, sebelum avatar -->
        <form method="POST" action="{{ route('logout') }}" class="hidden md:flex items-center mr-3">
            @csrf
            <button type="submit"
                class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-white text-sm font-medium border border-white/30 bg-white/10 hover:bg-white/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </form>

        <flux:dropdown position="top" align="end">
            <flux:profile
                :initials="auth()->user()->initials()"
            />
            <flux:menu>
                <flux:menu.item icon="cog-6-tooth" href="{{ route('profile.edit') }}">
                    Pengaturan
                </flux:menu.item>
                <flux:menu.separator />
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item icon="arrow-right-start-on-rectangle" as="button" type="submit">
                        Logout
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    <flux:main class="max-w-7xl mx-auto p-4 md:p-6 lg:p-8">
        {{ $slot }}
    </flux:main>
</body>
</html>