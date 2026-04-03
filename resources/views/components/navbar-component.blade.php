<nav class="w-full bg-gray-100 border-b border-gray-200" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="flex items-center justify-between h-16 md:h-20">

            <!-- Logo & Brand -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo/logoTM.png') }}" alt="Logo SMK Tunas Media" class="h-10 w-10 md:h-14 md:w-14 object-contain">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-orange-600 leading-tight">SMK Tunas Media</h1>
                    <p class="text-xs md:text-sm text-gray-600">School of Technology & Business</p>
                </div>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-10 font-medium text-gray-700">
                <a href="/" class="hover:text-orange-600 transition {{ request()->routeIs('home') ? 'text-orange-600 font-bold border-b-2 border-orange-600 pb-1' : '' }}">HOME</a>
                <a href="{{ route('tentang-seleksi') }}" class="hover:text-orange-600 transition {{ request()->routeIs('tentang-seleksi') ? 'text-orange-600 font-bold border-b-2 border-orange-600 pb-1' : '' }}">TENTANG SBM</a>
                <a href="/tim-pengembang" class="hover:text-orange-600 transition {{ request()->routeIs('tim-pengembang') ? 'text-orange-600 font-bold border-b-2 border-orange-600 pb-1' : '' }}">TIM PENGEMBANG</a>
                <a href="/bantuan" class="hover:text-orange-600 transition {{ request()->routeIs('bantuan') ? 'text-orange-600 font-bold border-b-2 border-orange-600 pb-1' : '' }}">BANTUAN</a>
            </div>

            <!-- Kanan: Login (desktop) + Hamburger (mobile) -->
            <div class="flex items-center gap-3">

                <!-- Login/Dashboard - desktop only -->
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="hidden md:inline-flex px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-full shadow-md transition">
                        Dashboard
                    </a>
                @else
                    <a href="/login"
                       class="hidden md:inline-flex px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-full shadow-md transition">
                        Login SBM
                    </a>
                @endauth

                <!-- Hamburger (Mobile Only) -->
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-200 transition">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden border-t border-gray-200 bg-gray-50"
         style="display:none;">
        <div class="px-4 py-3 flex flex-col gap-1">
            <a href="/"
               class="flex items-center px-4 py-3 rounded-lg font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition {{ request()->routeIs('home') ? 'bg-orange-50 text-orange-600 font-bold' : '' }}">
                HOME
            </a>
            <a href="{{ route('tentang-seleksi') }}"
               class="flex items-center px-4 py-3 rounded-lg font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition {{ request()->routeIs('tentang-seleksi') ? 'bg-orange-50 text-orange-600 font-bold' : '' }}">
                TENTANG SBM
            </a>
            <a href="/tim-pengembang"
               class="flex items-center px-4 py-3 rounded-lg font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition {{ request()->routeIs('tim-pengembang') ? 'bg-orange-50 text-orange-600 font-bold' : '' }}">
                TIM PENGEMBANG
            </a>
            <a href="/bantuan"
               class="flex items-center px-4 py-3 rounded-lg font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition {{ request()->routeIs('bantuan') ? 'bg-orange-50 text-orange-600 font-bold' : '' }}">
                BANTUAN
            </a>

            <!-- Login/Dashboard di dalam mobile menu -->
            <div class="pt-2 mt-1 border-t border-gray-200">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center justify-center w-full px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-xl shadow transition">
                        Dashboard
                    </a>
                @else
                    <a href="/login"
                       class="flex items-center justify-center w-full px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-xl shadow transition">
                        Login SBM
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>