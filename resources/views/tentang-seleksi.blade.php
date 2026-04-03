<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ mobileMenuOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Seleksi Bakat & Minat - SMK Tunas Media</title>
    <link rel="icon" href="{{ asset('logo/logoTM.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        h1, h2, h3, .font-display { font-family: inherit; }
        .hero-grid-bg {
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 63px, rgba(255,255,255,.04) 63px, rgba(255,255,255,.04) 64px),
                repeating-linear-gradient(90deg, transparent, transparent 63px, rgba(255,255,255,.04) 63px, rgba(255,255,255,.04) 64px);
        }
        .fade-up { animation: fadeUp .65s ease both; }
        .delay-100 { animation-delay: .1s; }
        .delay-200 { animation-delay: .2s; }
        .delay-300 { animation-delay: .3s; }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(24px); }
            to   { opacity:1; transform: none; }
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900">

    {{-- Navbar --}}
    <x-navbar-component />

    {{-- ══════════════════════════════════════
         HERO
    ══════════════════════════════════════ --}}
    <section class="relative bg-purple-900 overflow-hidden">
        <div class="absolute inset-0 hero-grid-bg pointer-events-none"></div>
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-purple-500 opacity-10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-violet-400 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-6xl mx-auto px-6 py-28 lg:py-36">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <div class="fade-up flex items-center gap-3 mb-6">
                        <span class="block w-8 h-px bg-purple-300"></span>
                        <span class="text-purple-300 text-xs font-semibold tracking-widest uppercase">Panduan Seleksi</span>
                    </div>

                    <h1 class="fade-up delay-100 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                        Seleksi Bakat &amp; <span class="italic text-purple-300">Minat</span><br>SMK Tunas Media
                    </h1>

                    <p class="fade-up delay-200 text-purple-200 text-base md:text-lg font-light leading-relaxed mb-14">
                        Proses penerimaan peserta didik yang dirancang untuk mengidentifikasi
                        potensi terbaik setiap calon siswa secara holistik dan terukur.
                    </p>

                    <div class="fade-up delay-300 grid grid-cols-3 divide-x divide-white/10 border border-white/10 rounded-xl overflow-hidden">
                        <div class="bg-white/5 px-6 py-5">
                            <div class="font-display text-3xl font-bold text-white leading-none mb-1">5<span class="text-purple-300">×</span></div>
                            <div class="text-purple-300 text-xs font-medium tracking-widest uppercase">Komponen</div>
                        </div>
                        <div class="bg-white/5 px-6 py-5">
                            <div class="font-display text-3xl font-bold text-white leading-none mb-1">100<span class="text-purple-300">%</span></div>
                            <div class="text-purple-300 text-xs font-medium tracking-widest uppercase">Bobot Merata</div>
                        </div>
                        <div class="bg-white/5 px-6 py-5">
                            <div class="font-display text-3xl font-bold text-white leading-none mb-1">1<span class="text-purple-300 text-xl">st</span></div>
                            <div class="text-purple-300 text-xs font-medium tracking-widest uppercase">Langkah Karir</div>
                        </div>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="fade-up delay-400 hidden lg:block relative">
                    <!-- Decorative Elements -->
                    <div class="absolute -top-8 -right-8 w-32 h-32 bg-purple-400/20 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-violet-400/20 rounded-full blur-2xl"></div>
                    
                    <!-- Floating Badge -->
                    <div class="absolute -top-6 -left-6 bg-white/95 backdrop-blur-sm rounded-xl px-4 py-3 shadow-lg z-10">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-xs font-semibold text-gray-900">Proses Aktif</span>
                        </div>
                    </div>

                    <!-- Stats Badge -->
                    <div class="absolute -bottom-6 -right-6 bg-purple-600 backdrop-blur-sm rounded-xl px-5 py-4 shadow-lg z-10">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">100+</div>
                            <div class="text-xs text-purple-200">Peserta</div>
                        </div>
                    </div>

                    <!-- Main Image Container -->
                    <div class="relative">
                        <div class="absolute -inset-6 bg-gradient-to-br from-purple-500/30 to-violet-500/30 rounded-3xl blur-3xl"></div>
                        <div class="relative bg-white/5 backdrop-blur-sm rounded-2xl p-2">
                            <img src="{{ asset('assets/ASSAH.png') }}" 
                                 alt="Seleksi Bakat & Minat" 
                                 class="relative rounded-xl w-full h-auto object-cover transform hover:scale-105 transition-transform duration-500">
                        </div>
                    </div>

                    <!-- Decorative Dots Pattern -->
                    <div class="absolute top-1/2 -right-12 transform -translate-y-1/2 opacity-30">
                        <div class="grid grid-cols-3 gap-2">
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════
         APA ITU SBM
    ══════════════════════════════════════ --}}
    <section class="bg-white py-24 px-6">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="block w-6 h-px bg-purple-500"></span>
                    <span class="text-purple-600 text-xs font-semibold tracking-widest uppercase">Tentang SBM</span>
                </div>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-5">
                    Apa itu Seleksi<br>Bakat &amp; Minat?
                </h2>
                <div class="w-10 h-0.5 bg-purple-500 mb-6"></div>
                <div class="space-y-4 text-gray-500 text-[0.95rem] leading-relaxed">
                    <p>Seleksi Bakat &amp; Minat (SBM) adalah proses penerimaan peserta didik baru yang dirancang khusus untuk mengidentifikasi potensi, bakat, dan minat setiap calon siswa.</p>
                    <p>Berbeda dengan seleksi konvensional yang hanya mengandalkan nilai akademik, SBM menggunakan pendekatan holistik yang mempertimbangkan berbagai aspek kemampuan.</p>
                    <p>Tujuannya adalah menempatkan siswa pada program keahlian yang paling sesuai agar mereka berkembang optimal dan siap menghadapi karir masa depan.</p>
                </div>
            </div>

            <div class="border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
                <div class="flex items-start gap-4 p-6 border-b border-gray-100 hover:bg-purple-50 transition-colors duration-200">
                    <div class="w-10 h-10 bg-purple-900 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-clipboard-check text-purple-300 text-sm"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900 mb-1">Objektif &amp; Terukur</div>
                        <div class="text-sm text-gray-500 leading-relaxed">Menggunakan instrumen tes yang telah tervalidasi dan reliabel untuk hasil penilaian yang akurat.</div>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-6 border-b border-gray-100 hover:bg-purple-50 transition-colors duration-200">
                    <div class="w-10 h-10 bg-purple-900 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-layer-group text-purple-300 text-sm"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900 mb-1">Pendekatan Holistik</div>
                        <div class="text-sm text-gray-500 leading-relaxed">Menilai berbagai aspek — dari logika, literasi digital, hingga kecerdasan visual dan komunikasi.</div>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-6 hover:bg-purple-50 transition-colors duration-200">
                    <div class="w-10 h-10 bg-purple-900 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bullseye text-purple-300 text-sm"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900 mb-1">Penempatan Tepat Sasaran</div>
                        <div class="text-sm text-gray-500 leading-relaxed">Menempatkan setiap siswa pada program keahlian yang paling sesuai dengan profil bakat dan minatnya.</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════
         MENGAPA SBM
    ══════════════════════════════════════ --}}
    <section class="bg-gray-50 border-y border-gray-100 py-24 px-6">
        <div class="max-w-6xl mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-end mb-16 pb-10 border-b border-gray-200">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="block w-6 h-px bg-purple-500"></span>
                        <span class="text-purple-600 text-xs font-semibold tracking-widest uppercase">Relevansi</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 leading-tight">
                        Mengapa SBM<br>Penting?
                    </h2>
                </div>
                <p class="text-gray-500 text-[0.975rem] leading-relaxed">
                    Seleksi yang tepat bukan sekadar prosedur administratif — ini adalah investasi pertama yang paling menentukan perjalanan akademik dan karir siswa.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-gray-200 rounded-xl overflow-hidden border border-gray-200">
                <div class="bg-white p-8 group hover:bg-purple-900 transition-colors duration-300 cursor-default">
                    <div class="w-8 h-0.5 bg-purple-100 group-hover:bg-purple-600 mb-5 transition-colors duration-300"></div>
                    <div class="font-display text-4xl font-bold text-purple-600 group-hover:text-white leading-none mb-4 transition-colors duration-300">01</div>
                    <div class="text-sm font-semibold text-gray-900 group-hover:text-white mb-2 transition-colors duration-300">Mengenali Potensi Diri</div>
                    <div class="text-sm text-gray-400 group-hover:text-purple-200 leading-relaxed transition-colors duration-300">
                        Membantu siswa memahami kekuatan dan potensi yang dimiliki untuk pengembangan diri yang optimal dan terarah.
                    </div>
                </div>
                <div class="bg-white p-8 group hover:bg-purple-900 transition-colors duration-300 cursor-default">
                    <div class="w-8 h-0.5 bg-purple-100 group-hover:bg-purple-600 mb-5 transition-colors duration-300"></div>
                    <div class="font-display text-4xl font-bold text-purple-600 group-hover:text-white leading-none mb-4 transition-colors duration-300">02</div>
                    <div class="text-sm font-semibold text-gray-900 group-hover:text-white mb-2 transition-colors duration-300">Meningkatkan Motivasi</div>
                    <div class="text-sm text-gray-400 group-hover:text-purple-200 leading-relaxed transition-colors duration-300">
                        Siswa yang belajar sesuai minat terbukti lebih termotivasi dan mencapai prestasi yang lebih tinggi secara konsisten.
                    </div>
                </div>
                <div class="bg-white p-8 group hover:bg-purple-900 transition-colors duration-300 cursor-default">
                    <div class="w-8 h-0.5 bg-purple-100 group-hover:bg-purple-600 mb-5 transition-colors duration-300"></div>
                    <div class="font-display text-4xl font-bold text-purple-600 group-hover:text-white leading-none mb-4 transition-colors duration-300">03</div>
                    <div class="text-sm font-semibold text-gray-900 group-hover:text-white mb-2 transition-colors duration-300">Persiapan Karir Matang</div>
                    <div class="text-sm text-gray-400 group-hover:text-purple-200 leading-relaxed transition-colors duration-300">
                        Mempersiapkan keterampilan yang relevan dan dibutuhkan industri untuk karir masa depan yang kompetitif.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════
         KOMPONEN PENILAIAN
    ══════════════════════════════════════ --}}
    <section class="bg-white py-24 px-6">
        <div class="max-w-6xl mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-end mb-16 pb-10 border-b border-gray-100">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="block w-6 h-px bg-purple-500"></span>
                        <span class="text-purple-600 text-xs font-semibold tracking-widest uppercase">Penilaian</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 leading-tight">
                        Komponen<br>Penilaian SBM
                    </h2>
                </div>
                <div>
                    <div class="font-display text-5xl font-bold text-gray-900 leading-none mb-1">
                        20<span class="text-purple-500 text-3xl">%</span>
                    </div>
                    <div class="text-xs text-gray-400 font-medium tracking-widest uppercase mb-3">Bobot per komponen</div>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Lima komponen dinilai dengan bobot seimbang untuk menghasilkan profil kemampuan yang komprehensif.
                    </p>
                </div>
            </div>

            <div class="space-y-3">

                <div class="flex items-stretch border border-gray-100 rounded-xl overflow-hidden hover:shadow-md hover:translate-x-1 transition-all duration-200">
                    <div class="w-14 flex items-center justify-center bg-purple-900 flex-shrink-0">
                        <span class="font-display text-xl font-bold text-white">1</span>
                    </div>
                    <div class="flex-1 p-5">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-gray-900">Pengetahuan Umum</span>
                            <span class="text-xs font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full">20%</span>
                        </div>
                        <p class="text-sm text-gray-500 leading-relaxed mb-3">Mengukur wawasan siswa tentang sejarah, geografi, budaya, dan isu-isu kontekstual terkini yang relevan.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Wawasan Luas</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Literasi</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Kontekstual</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-stretch border border-gray-100 rounded-xl overflow-hidden hover:shadow-md hover:translate-x-1 transition-all duration-200">
                    <div class="w-14 flex items-center justify-center bg-purple-800 flex-shrink-0">
                        <span class="font-display text-xl font-bold text-white">2</span>
                    </div>
                    <div class="flex-1 p-5">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-gray-900">Pengetahuan Komputer</span>
                            <span class="text-xs font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full">20%</span>
                        </div>
                        <p class="text-sm text-gray-500 leading-relaxed mb-3">Menilai pemahaman dasar teknologi komputer, perangkat lunak, hardware, dan literasi digital era modern.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Literasi Digital</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Teknologi</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Aplikasi</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-stretch border border-gray-100 rounded-xl overflow-hidden hover:shadow-md hover:translate-x-1 transition-all duration-200">
                    <div class="w-14 flex items-center justify-center bg-purple-700 flex-shrink-0">
                        <span class="font-display text-xl font-bold text-white">3</span>
                    </div>
                    <div class="flex-1 p-5">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-gray-900">Tes Logika</span>
                            <span class="text-xs font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full">20%</span>
                        </div>
                        <p class="text-sm text-gray-500 leading-relaxed mb-3">Mengukur kemampuan berpikir logis, analitis, dan pemecahan masalah melalui soal penalaran berpola.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Analitis</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Problem Solving</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Penalaran</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-stretch border border-gray-100 rounded-xl overflow-hidden hover:shadow-md hover:translate-x-1 transition-all duration-200">
                    <div class="w-14 flex items-center justify-center bg-purple-600 flex-shrink-0">
                        <span class="font-display text-xl font-bold text-white">4</span>
                    </div>
                    <div class="flex-1 p-5">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-gray-900">Tes Gambar</span>
                            <span class="text-xs font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full">20%</span>
                        </div>
                        <p class="text-sm text-gray-500 leading-relaxed mb-3">Menilai kemampuan visual-spasial, kreativitas, dan persepsi terhadap bentuk, pola, dan representasi visual.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Visual-Spasial</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Kreativitas</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Persepsi</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-stretch border border-gray-100 rounded-xl overflow-hidden hover:shadow-md hover:translate-x-1 transition-all duration-200">
                    <div class="w-14 flex items-center justify-center bg-violet-600 flex-shrink-0">
                        <span class="font-display text-xl font-bold text-white">5</span>
                    </div>
                    <div class="flex-1 p-5">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-gray-900">Interview</span>
                            <span class="text-xs font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full">20%</span>
                        </div>
                        <p class="text-sm text-gray-500 leading-relaxed mb-3">Wawancara langsung untuk menilai motivasi, kepribadian, komunikasi, dan kesesuaian visi siswa dengan program sekolah.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Komunikasi</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Motivasi</span>
                            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full">Kepribadian</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════
         MANFAAT
    ══════════════════════════════════════ --}}
    <section class="bg-purple-900 py-24 px-6">
        <div class="max-w-6xl mx-auto">

            <div class="mb-14">
                <div class="flex items-center gap-3 mb-4">
                    <span class="block w-6 h-px bg-purple-300"></span>
                    <span class="text-purple-300 text-xs font-semibold tracking-widest uppercase">Manfaat</span>
                </div>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-white leading-tight">
                    Apa yang Anda Dapatkan
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-px bg-white/10 border border-white/10 rounded-xl overflow-hidden">
                <div class="bg-purple-900 p-8 border-l-2 border-transparent hover:border-purple-300 hover:bg-white/5 transition-all duration-300">
                    <div class="text-purple-300 text-xs font-bold tracking-widest mb-3">01</div>
                    <div class="text-base font-semibold text-white mb-2">Penempatan yang Tepat</div>
                    <div class="text-sm text-purple-200 leading-relaxed">Ditempatkan di program keahlian yang benar-benar sesuai dengan bakat dan minat Anda, bukan sekadar kuota.</div>
                </div>
                <div class="bg-purple-900 p-8 border-l-2 border-transparent hover:border-purple-300 hover:bg-white/5 transition-all duration-300">
                    <div class="text-purple-300 text-xs font-bold tracking-widest mb-3">02</div>
                    <div class="text-base font-semibold text-white mb-2">Pengembangan Optimal</div>
                    <div class="text-sm text-purple-200 leading-relaxed">Berkembang secara maksimal karena belajar dalam lingkungan yang selaras dengan potensi alami Anda.</div>
                </div>
                <div class="bg-purple-900 p-8 border-l-2 border-transparent hover:border-purple-300 hover:bg-white/5 transition-all duration-300">
                    <div class="text-purple-300 text-xs font-bold tracking-widest mb-3">03</div>
                    <div class="text-base font-semibold text-white mb-2">Prestasi Lebih Tinggi</div>
                    <div class="text-sm text-purple-200 leading-relaxed">Motivasi intrinsik yang tumbuh ketika belajar sesuai passion mendorong pencapaian akademik lebih baik.</div>
                </div>
                <div class="bg-purple-900 p-8 border-l-2 border-transparent hover:border-purple-300 hover:bg-white/5 transition-all duration-300">
                    <div class="text-purple-300 text-xs font-bold tracking-widest mb-3">04</div>
                    <div class="text-base font-semibold text-white mb-2">Kesiapan Industri</div>
                    <div class="text-sm text-purple-200 leading-relaxed">Membangun keterampilan yang diakui dan dibutuhkan dunia kerja sejak dini untuk karir yang kompetitif.</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════
         CTA
    ══════════════════════════════════════ --}}
    <section class="bg-gray-50 border-t border-gray-100 py-24 px-6">
        <div class="max-w-2xl mx-auto text-center">

            <div class="flex items-center justify-center gap-3 mb-5">
                <span class="block w-6 h-px bg-purple-400"></span>
                <span class="text-purple-600 text-xs font-semibold tracking-widest uppercase">Cek Hasil</span>
                <span class="block w-6 h-px bg-purple-400"></span>
            </div>

            <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-5">
                Sudah Mengikuti<br>Seleksi?
            </h2>

            <p class="text-gray-500 text-[0.975rem] leading-relaxed mb-10 max-w-lg mx-auto">
                Login untuk melihat status kelulusan, nilai tes per komponen, dan
                informasi penempatan program keahlian yang telah ditentukan.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center mb-12">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold rounded-lg transition-colors duration-200">
                    Cek Hasil Seleksi
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center px-8 py-3.5 bg-white border border-gray-200 hover:border-purple-300 hover:text-purple-700 text-gray-700 text-sm font-semibold rounded-lg transition-colors duration-200">
                    Kembali ke Beranda
                </a>
            </div>

            

        </div>
    </section>

    {{-- Footer --}}
    <x-footer-component />

</body>
</html>
