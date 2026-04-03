<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-800 rounded-lg shadow-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p class="text-purple-100">Portal Siswa - Sistem Seleksi Bakat & Minat SMK Tunas Media</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Status Peserta -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="text-lg font-semibold text-gray-900">
                        @if($peserta)
                            Terdaftar
                        @else
                            Belum Terdaftar
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- No Peserta -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">No. Peserta</p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $peserta->no_peserta ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Status Kelulusan -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 {{ $peserta && $peserta->kelulusan === 'lulus' ? 'bg-green-100' : 'bg-red-100' }} rounded-lg p-3">
                    <svg class="w-6 h-6 {{ $peserta && $peserta->kelulusan === 'lulus' ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($peserta && $peserta->kelulusan === 'lulus')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        @endif
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Kelulusan</p>
                    <p class="text-lg font-semibold {{ $peserta && $peserta->kelulusan === 'lulus' ? 'text-green-600' : 'text-red-600' }}">
                        @if($peserta)
                            {{ $peserta->kelulusan === 'lulus' ? 'LULUS' : 'TIDAK LULUS' }}
                        @else
                            -
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if($peserta)
        <!-- Hasil Seleksi Card -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900">Hasil Seleksi Bakat & Minat</h3>
                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $peserta->kelulusan === 'lulus' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $peserta->kelulusan === 'lulus' ? 'LULUS' : 'TIDAK LULUS' }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Nama Lengkap</p>
                    <p class="font-semibold text-gray-900">{{ $peserta->nama }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Sekolah Asal</p>
                    <p class="font-semibold text-gray-900">{{ $peserta->sekolah_asal }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jurusan Pilihan</p>
                    <p class="font-semibold text-gray-900">{{ $peserta->jurusan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Gelombang</p>
                    <p class="font-semibold text-gray-900">Gelombang {{ $peserta->gelombang }}</p>
                </div>
            </div>

            <!-- Nilai Tes -->
            <div class="mb-6">
                <h4 class="font-semibold text-gray-900 mb-3">Nilai Tes</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Pengetahuan Umum</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $peserta->pengetahuan_umum }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Pengetahuan Komputer</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $peserta->pengetahuan_komputer }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Tes Logika</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $peserta->tes_logika }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Tes Gambar</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $peserta->tes_gambar }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Interview</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $peserta->interview }}</p>
                    </div>
                </div>
            </div>

            <!-- Tombol Lihat Surat -->
            <div class="flex gap-4">
                <a href="{{ route('siswa.hasil-seleksi') }}" class="inline-flex items-center px-6 py-3 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Lihat Surat Pengumuman
                </a>
            </div>
        </div>
    @else
        <!-- Belum Terdaftar -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-yellow-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2">Anda Belum Terdaftar</h3>
                    <p class="text-yellow-700">Silakan hubungi admin untuk mendaftarkan diri Anda sebagai peserta seleksi.</p>
                </div>
            </div>
        </div>
    @endif
</div>
