<div style="width: 100%;" class="">
{{-- resources/views/surat.blade.php --}}
<div class="py-4 md:py-10 bg-gray-200 min-h-screen w-full">
    @if(!$peserta)
        <div class="max-w-4xl mx-auto bg-white p-6 md:p-12 text-center rounded-lg shadow-lg mx-4">
            <flux:icon.exclamation-triangle class="w-16 h-16 mx-auto text-yellow-500 mb-4" />
            <h2 class="text-xl font-semibold text-gray-900 mb-2">Data Tidak Ditemukan</h2>
            <p class="text-gray-600">Data peserta Anda belum tersedia. Silakan hubungi admin.</p>
        </div>
    @else
  

    <!-- Print Button -->
   <div class="w-full mb-4 px-4 print:hidden">
       <button onclick="window.print()" 
class="w-auto px-3 py-2 text-sm md:w-auto md:px-6 md:py-3 md:text-base
bg-purple-600 hover:bg-purple-700 text-white font-medium 
rounded-md shadow-md inline-flex items-center justify-center gap-2">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak Pengumuman
        </button>
    </div>

    <!-- A4 Wrapper: selalu 794px lebar, di-scale agar muat di layar -->
    <div class="a4-scaler-wrapper print:px-0 w-screen">
        <div class="a4-scaler"  id="a4Scaler">
            <div class="a4-page bg-white text-gray-900 leading-relaxed shadow-2xl print:shadow-none rounded-lg print:rounded-none border border-gray-300 print:border-none">

            <!-- KOP SURAT -->
            <div class="mb-6">
                <div class="flex items-start gap-4 mb-4">
                    <img src="{{ asset('logo/logoTM.png') }}" class="w-20 h-20 object-contain flex-shrink-0">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-red-600 mb-1">SMK TUNAS MEDIA</h1>
                        <p class="text-sm text-red-600">School of Technology and Business</p>
                    </div>
                </div>

                <div class="text-center">
                    <h2 class="font-bold underline text-base mb-2">
                        PENGUMUMAN HASIL SELEKSI BAKAT DAN MINAT
                    </h2>
                    <p class="text-sm">
                        Nomor : {{ $peserta->nomor_surat ?? '048/SMK-TM/SBM-I/IV/2025' }}
                    </p>
                </div>
            </div>

            <!-- PEMBUKA -->
            <div class="mb-4 text-justify text-sm">
                <p>
                    @if($surat && $surat->header_surat)
                        {{ $surat->header_surat }}
                    @else
                        Dengan ini kami sampaikan Hasil Tes Seleksi Bakat dan Minat (SBM) SMK Tunas Media Tahun Pelajaran {{ $peserta->tahun }}/{{ $peserta->tahun + 1 }} Gelombang {{ $peserta->gelombang }} tanggal 12 April {{ $peserta->tahun }} : -
                    @endif
                </p>
            </div>

            <!-- DATA PESERTA -->
            <div class="mb-4">
                <table class="text-sm w-full">
                    <tr>
                        <td class="py-1 w-40">Nama Peserta</td>
                        <td class="py-1 w-4">:</td>
                        <td class="py-1 font-semibold uppercase">{{ $peserta->nama }}</td>
                    </tr>
                    <tr>
                        <td class="py-1">No. Peserta</td>
                        <td class="py-1">:</td>
                        <td class="py-1 font-semibold">{{ $peserta->no_peserta }}</td>
                    </tr>
                    <tr>
                        <td class="py-1">Sekolah Asal</td>
                        <td class="py-1">:</td>
                        <td class="py-1 font-semibold uppercase">{{ $peserta->sekolah_asal }}</td>
                    </tr>
                </table>
            </div>

            <!-- STATUS -->
            <div class="text-center my-6">
                <p class="text-sm mb-2">Dinyatakan :</p>
                <p class="text-2xl font-bold">
                    @if($peserta->kelulusan === 'lulus')
                        LULUS / <span class="line-through text-red-600">TIDAK LULUS</span>
                    @else
                        <span class="line-through text-red-600">LULUS</span> / TIDAK LULUS
                    @endif
                </p>
            </div>

            <!-- KOMPETENSI -->
            <div class="text-center mb-6 text-sm">
                <p>
                    Pada Program Keahlian <span class="font-bold">{{ $peserta->jurusan }}</span>
                    dengan predikat <span class="font-bold">Cukup Baik</span>
                </p>
            </div>

            <!-- TABEL NILAI -->
            <div class="mb-6">
                <table class="w-full border-collapse text-sm">
                    <thead>
                        <tr class="bg-yellow-100">
                            <th class="border border-gray-400 px-4 py-2 text-center w-16">NO</th>
                            <th class="border border-gray-400 px-4 py-2 text-center">MATERI UJI</th>
                            <th class="border border-gray-400 px-4 py-2 text-center w-24">NILAI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-gray-400 px-4 py-2 text-center">1.</td>
                            <td class="border border-gray-400 px-4 py-2">Pengetahuan Umum</td>
                            <td class="border border-gray-400 px-4 py-2 text-center">{{ (int) $peserta->pengetahuan_umum }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 px-4 py-2 text-center">2.</td>
                            <td class="border border-gray-400 px-4 py-2">Pengetahuan Komputer</td>
                            <td class="border border-gray-400 px-4 py-2 text-center">{{ (int) $peserta->pengetahuan_komputer }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 px-4 py-2 text-center">3.</td>
                            <td class="border border-gray-400 px-4 py-2">Tes Logika</td>
                            <td class="border border-gray-400 px-4 py-2 text-center">{{ (int) $peserta->tes_logika }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 px-4 py-2 text-center">4.</td>
                            <td class="border border-gray-400 px-4 py-2">Tes Menggambar</td>
                            <td class="border border-gray-400 px-4 py-2 text-center">{{ (int) $peserta->tes_gambar }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 px-4 py-2 text-center">5.</td>
                            <td class="border border-gray-400 px-4 py-2">Interview</td>
                            <td class="border border-gray-400 px-4 py-2 text-center">{{ $peserta->interview ?: 'Cukup Baik' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- PENUTUP -->
            <div class="mb-8 text-justify text-sm">
                <p>
                    @if($surat && $surat->footer_surat)
                        {{ $surat->footer_surat }}
                    @else
                        Bagi peserta yang dinyatakan lulus tes diwajibkan Registrasi Ulang pada tanggal 15-17 April {{ $peserta->tahun }}, dengan melengkapi Persyaratan Akademik dan membayar Dana Sumbangan Pendidikan (DSP).
                    @endif
                </p>
                <p class="mt-3">
                    Demikian yang dapat kami sampaikan. Atas perhatiannya kami mengucapkan terima kasih.
                </p>
            </div>

            <!-- TTD & QR CODE -->
            <div class="flex justify-between items-start mb-8">
                <!-- QR Code Section -->
                <div class="text-center text-sm" style="width: 140px;">
                    @if($peserta->verification_token)
                        @php
                            $qrUrl = \App\Services\QrCodeService::getVerificationUrl($peserta->verification_token);
                            $qrCode = \App\Services\QrCodeService::generateQrCode($qrUrl, 120);
                        @endphp
                        <div class="mb-1">
                            {!! $qrCode !!}
                        </div>
                        <p style="font-size: 9px; color: #6b7280; line-height: 1.2;">Scan untuk verifikasi</p>
                    @endif
                </div>

                <!-- Signature Section -->
                <div class="text-center text-sm" style="width: 200px;">
                    <p class="mb-1">Depok, 14 April {{ $peserta->tahun }}</p>
                    <p class="mb-16">Kepala SMK Tunas Media</p>
                    <p class="font-bold underline mb-0">RONI MADROPI, S.Pd, M.Si</p>
                    <p>NIK : 271401001</p>
                </div>
            </div>

            <!-- CATATAN -->
            <div class="border-t border-gray-400 pt-4">
                <p class="text-xs mb-2"><span class="font-bold italic">Catatan :</span></p>
                <p class="text-xs italic">• Pengumuman ini tidak memerlukan tanda tangan dan stempel, karena dicetak berdasarkan sistem.</p>
                <p class="text-xs italic">• Surat pengumuman ini wajib dibawa pada saat melakukan registrasi ulang.</p>
                <p class="text-xs italic">• QR Code dapat di-scan untuk memverifikasi keaslian surat ini secara online.</p>
            </div>

            <!-- FOOTER -->
            <div class="text-center mt-6 text-xs text-gray-600">
                <p>© 2014. SMK Tunas Media | School of Technology and Business</p>
            </div>

            </div>
        </div>
    </div>
    @endif
</div>
<style>
body {
    margin: 0;
    background: #e5e7eb ;
}

.a4-scaler {
    display: inline-block;
}

.a4-scaler::after {
    content: "";
    display: inline-block;
    width: 40px; /* ⬅️ ini jarak kanan */
}

.a4-scaler-wrapper {
    width: 100%;
    display: flex;
    justify-content: flex-start;
    overflow-x: visible !important;

    padding-left: 16px;
    padding-right: 16px; /* ⬅️ TAMBAH INI */
    box-sizing: border-box;
}

.a4-page {
    width: 794px;
    min-height: 1123px;
    padding: 48px;
    background: white;
}

@media (max-width: 768px) {
    .a4-scaler-wrapper {
        justify-content: flex-start;
         margin-right: 16px;
    }
}


    @media print {


    * {
        cursor: default !important;
    }

    /* HAPUS OVERLAY / EFFECT */
    .cursor,
    .custom-cursor,
    .pointer,
    [class*="cursor"],
    [id*="cursor"] {
        display: none !important;
    }

    html, body {
        width: 210mm;
        height: 297mm;
        margin: 0;
        padding: 0;
        overflow: hidden !important;
          background: white !important;
    }

    .a4-scaler-wrapper,
    .a4-scaler {
        display: block !important;
        transform: none !important;
        overflow: visible !important;
    }

    .a4-page {
        width: 210mm;
        height: 297mm;
        padding: 15mm;
        box-sizing: border-box;

        margin: 0;
        border: none;
        box-shadow: none;

        overflow: hidden; /* ⬅️ penting */
    }

     .a4-page {
        padding-top: 0mm !important;   /* ⬅️ kecilin atas */
        padding-bottom: 12mm !important;
        padding-left: 0mm;
        padding-right: 16mm;
    }

    .mb-6 {
        margin-bottom: 10px !important; /* sebelumnya kegedean */
    }

    .mb-4 {
        margin-bottom: 6px !important;
    }

    button {
        display: none !important;
    }

    @page {
    size: A4;
    margin: 0;
}
}
</style>

<script>
function scaleA4() {
    const page = document.querySelector('.a4-page');
    const wrapper = document.querySelector('.a4-scaler');

    if (!page || !wrapper) return;

    const screenWidth = window.innerWidth;
    const a4Width = 794;

    let scale = 1;

if (screenWidth < a4Width) {
    scale = (screenWidth / a4Width) * 0.86; // ⬅️ diperkecil 10%
}

    wrapper.style.transform = `scale(${scale})`;
    wrapper.style.transformOrigin = 'top left';

    wrapper.style.width = a4Width + 'px';
    wrapper.style.height = (1123) + 'px';
}
window.addEventListener('load', scaleA4);
window.addEventListener('resize', scaleA4);
</script>

</div>
