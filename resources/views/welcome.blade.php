<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ mobileMenuOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SBM - Seleksi Bakat & Minat SMK Tunas Media</title>
    <link rel="icon" href="{{ asset('logo/logoTM.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        /* Grid Background */
        .hero-grid-bg {
            background-image: 
                linear-gradient(to right, rgba(147, 51, 234, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(147, 51, 234, 0.08) 1px, transparent 1px);
            background-size: 50px 50px;
        }
    </style>
</head>
<body class="antialiased bg-white">
    <!-- Navbar -->
    <x-navbar-component />

    <!-- Hero Section -->
  <section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-300 rounded-3xl px-6 overflow-hidden">
    <!-- Grid Background -->
    <div class="absolute inset-0 hero-grid-bg"></div>
    
    <!-- Content -->
    <div class="relative max-w-3xl text-center z-10">
        
        <h1 class="text-5xl md:text-6xl font-bold text-gray-800 mb-4">
            Selamat Datang
        </h1>

        <p class="text-lg md:text-xl text-gray-600 mb-6">
            di Halaman Informasi Seleksi Bakat Minat
        </p>

        <h2 class="text-2xl md:text-3xl font-bold text-purple-600 mb-6">
            SMK TUNAS MEDIA
        </h2>

        <p class="text-gray-500 leading-relaxed mb-8">
            Portal informasi lengkap untuk calon siswa baru. Akses informasi ujian,
            jadwal seleksi, pengumuman, dan berbagai informasi penting lainnya untuk
            persiapan penerimaan peserta didik baru tahun ajaran {{ $tahunAjaran }}.
        </p>

        <a href="{{ route('tentang-seleksi') }}"
           class="inline-block px-8 py-3 bg-gradient-to-r from-purple-600 to-purple-800 text-white font-semibold rounded-full shadow-lg hover:scale-105 transition duration-300">
            PELAJARI LEBIH LANJUT
        </a>

    </div>

</section>

    <!-- Tahapan Seleksi -->
    <section id="tahapan" class="py-20 px-4 md:px-8 bg-gray-50">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Tahapan Seleksi Bakat & Minat
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Proses seleksi yang komprehensif untuk mengidentifikasi potensi terbaik
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Tahap 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-2xl font-bold text-purple-600">1</span>
                        </div>
                        <div class="text-sm font-medium text-purple-600 bg-purple-50 px-3 py-1 rounded-full">
                            Tahap Awal
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Pendaftaran & Administrasi</h3>
                    <p class="text-gray-600 mb-6">
                        Calon peserta mengisi formulir pendaftaran online dan mengupload 
                        dokumen persyaratan. Sistem akan memverifikasi kelengkapan dokumen.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Pengisian formulir online
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Upload dokumen persyaratan
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Verifikasi administrasi
                        </li>
                    </ul>
                </div>

                <!-- Tahap 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-2xl font-bold text-purple-600">2</span>
                        </div>
                        <div class="text-sm font-medium text-purple-600 bg-purple-50 px-3 py-1 rounded-full">
                            Tahap Inti
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Tes Bakat & Minat</h3>
                    <p class="text-gray-600 mb-6">
                        Peserta mengikuti serangkaian tes untuk mengukur potensi kognitif, 
                        minat karir, dan kecenderungan bakat dalam bidang tertentu.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                          Nilai Pengetahuan Umum
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                           Tes Logika, Informatika, Tes Gambar, Interview
                        </li>
                    </ul>
                </div>

                <!-- Tahap 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-2xl font-bold text-purple-600">3</span>
                        </div>
                        <div class="text-sm font-medium text-purple-600 bg-purple-50 px-3 py-1 rounded-full">
                            Tahap Akhir
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Pengumuman & Penempatan</h3>
                    <p class="text-gray-600 mb-6">
                        Hasil seleksi diumumkan melalui sistem online. Peserta yang lolos 
                        akan ditempatkan di program keahlian sesuai dengan hasil tes.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Pengumuman hasil seleksi
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                             Konsentrasi Keahlian
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Registrasi ulang peserta
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Jenis Tes -->
    <section class="py-20 px-4 md:px-8 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Jenis Tes dalam Seleksi Bakat & Minat
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Serangkaian tes yang dirancang untuk mengukur berbagai aspek potensi peserta
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Tes 1: Pengetahuan Umum -->
                <div class="group bg-gradient-to-br from-purple-50 to-white p-6 rounded-xl border border-purple-100 hover:border-purple-200 transition-all duration-300">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Pengetahuan Umum</h3>
                    <p class="text-sm text-gray-600">
                        Mengukur wawasan dan pengetahuan umum peserta tentang berbagai topik 
                        seperti sejarah, geografi, budaya, dan isu terkini.
                    </p>
                </div>

                <!-- Tes 2: Pengetahuan Komputer -->
                <div class="group bg-gradient-to-br from-purple-50 to-white p-6 rounded-xl border border-purple-100 hover:border-purple-200 transition-all duration-300">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Pengetahuan Komputer</h3>
                    <p class="text-sm text-gray-600">
                        Menilai pemahaman dasar tentang teknologi komputer, perangkat lunak, 
                        hardware, dan literasi digital yang diperlukan di era modern.
                    </p>
                </div>

                <!-- Tes 3: Tes Logika -->
                <div class="group bg-gradient-to-br from-purple-50 to-white p-6 rounded-xl border border-purple-100 hover:border-purple-200 transition-all duration-300">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tes Logika</h3>
                    <p class="text-sm text-gray-600">
                        Mengukur kemampuan berpikir logis, analitis, dan pemecahan masalah 
                        melalui soal-soal yang menguji penalaran dan pola pikir.
                    </p>
                </div>

                <!-- Tes 4: Tes Gambar -->
                <div class="group bg-gradient-to-br from-purple-50 to-white p-6 rounded-xl border border-purple-100 hover:border-purple-200 transition-all duration-300">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tes Gambar</h3>
                    <p class="text-sm text-gray-600">
                        Menilai kemampuan visual-spasial, kreativitas, dan persepsi peserta 
                        terhadap bentuk, pola, dan representasi visual.
                    </p>
                </div>

                <!-- Tes 5: Interview -->
                <div class="group bg-gradient-to-br from-purple-50 to-white p-6 rounded-xl border border-purple-100 hover:border-purple-200 transition-all duration-300">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Interview</h3>
                    <p class="text-sm text-gray-600">
                        Wawancara langsung untuk menilai motivasi, kepribadian, komunikasi, 
                        dan kesesuaian visi peserta dengan program pendidikan sekolah.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <x-footer-component />
</body>
</html>