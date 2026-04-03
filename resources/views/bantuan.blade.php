<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan - SMK Tunas Media</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .faq-item { transition: all 0.3s ease; }
        .faq-content { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .faq-item.active .faq-content { max-height: 500px; }
        .faq-item.active .faq-icon { transform: rotate(180deg); }
        .faq-icon { transition: transform 0.3s ease; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <x-navbar-component />

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
        
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-3">Pusat Bantuan</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Temukan jawaban untuk pertanyaan Anda tentang sistem SBM (Seleksi Bakat Minat)</p>
        </div>

        <!-- FAQ Section -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Pertanyaan yang Sering Diajukan</h2>
            
            <div class="space-y-3">
                <!-- FAQ Item 1 -->
                <div class="faq-item bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100">
                    <button onclick="toggleFaq(this)" class="w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-semibold text-gray-900 pr-4">Bagaimana cara mendaftar sebagai peserta SBM?</span>
                        <svg class="faq-icon w-5 h-5 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <p class="px-6 pb-5 text-gray-600">
                            Pendaftaran dilakukan oleh admin sekolah. Setelah data Anda didaftarkan, Anda akan menerima informasi akun untuk login ke sistem.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100">
                    <button onclick="toggleFaq(this)" class="w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-semibold text-gray-900 pr-4">Bagaimana cara login ke sistem?</span>
                        <svg class="faq-icon w-5 h-5 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <p class="px-6 pb-5 text-gray-600">
                            Klik tombol "Login SBM" di halaman utama. Gunakan nomor peserta sebagai username dan password yang telah diberikan oleh admin.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100">
                    <button onclick="toggleFaq(this)" class="w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-semibold text-gray-900 pr-4">Dimana saya bisa melihat hasil seleksi?</span>
                        <svg class="faq-icon w-5 h-5 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <p class="px-6 pb-5 text-gray-600">
                            Setelah login, Anda dapat melihat hasil seleksi di menu "Hasil Seleksi" pada dashboard siswa. Hasil akan ditampilkan setelah proses seleksi selesai.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100">
                    <button onclick="toggleFaq(this)" class="w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-semibold text-gray-900 pr-4">Apa yang harus dilakukan jika lupa password?</span>
                        <svg class="faq-icon w-5 h-5 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <p class="px-6 pb-5 text-gray-600">
                            Silakan hubungi admin sekolah untuk mengetahui password anda.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="faq-item bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100 mb-24">
                    <button onclick="toggleFaq(this)" class="w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-semibold text-gray-900 pr-4">Apa saja komponen penilaian dalam seleksi?</span>
                        <svg class="faq-icon w-5 h-5 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <p class="px-6 pb-5 text-gray-600">
                            Penilaian terdiri dari beberapa komponen: Nilai Rapor, Nilai Ujian, Prestasi, dan Wawancara. Setiap komponen memiliki bobot yang berbeda dalam perhitungan nilai akhir.
                        </p>
                    </div>
                </div>

        <!-- Kontak Support -->
        <div class="bg-orange-500 rounded-2xl shadow-xl p-8 md:p-10 text-white">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold mb-3">Butuh Bantuan Lebih Lanjut?</h2>
                <p class="text-orange-50 text-lg">
                    Jika Anda tidak menemukan jawaban yang Anda cari, silakan hubungi tim support kami
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <div class="bg-white/20 rounded-xl p-6 text-center hover:bg-white/30 transition-all duration-300">
                    <div class="w-14 h-14 bg-white/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Email</h3>
                    <p class="text-orange-50">info@smktunasmedia.sch.id</p>
                </div>

                <div class="bg-white/20 rounded-xl p-6 text-center hover:bg-white/30 transition-all duration-300">
                    <div class="w-14 h-14 bg-white/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Telepon</h3>
                    <p class="text-orange-50">(021) 1234-5678</p>
                </div>

                <div class="bg-white/20 rounded-xl p-6 text-center hover:bg-white/30 transition-all duration-300">
                    <div class="w-14 h-14 bg-white/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Jam Operasional</h3>
                    <p class="text-orange-50">Senin - Jumat<br>08:00 - 16:00</p>
                </div>
            </div>
        </div>

    </main>

    <x-footer-component />

    <script>
        function toggleFaq(button) {
            const faqItem = button.closest('.faq-item');
            const allFaqItems = document.querySelectorAll('.faq-item');
            
            // Close all other FAQ items
            allFaqItems.forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle current FAQ item
            faqItem.classList.toggle('active');
        }
    </script>

</body>
</html>
