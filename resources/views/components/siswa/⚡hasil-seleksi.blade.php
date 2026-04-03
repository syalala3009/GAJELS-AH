    @props(['peserta'])

    <div class="py-10 bg-gray-100">
        <div class="max-w-4xl mx-auto bg-white p-12 text-gray-900 text-sm leading-relaxed">

            <!-- KOP SURAT -->
            <div class="text-center">
                <div class="flex items-center justify-center gap-4">
                    <img src="{{ asset('logo/logoTM.png') }}" class="w-16 h-16 object-contain">
                    <div>
                        <h1 class="text-2xl font-bold tracking-wide text-gray-900">
                            SMK TUNAS MEDIA
                        </h1>
                        <p class="text-sm text-gray-900">
                            School of Technology and Business
                        </p>
                    </div>
                </div>

                <hr class="border-t-2 border-gray-900 my-4">

                <h2 class="font-bold underline text-gray-900">
                    PENGUMUMAN HASIL SELEKSI BAKAT DAN MINAT
                </h2>

                <p class="mt-1 text-gray-900">
                    Nomor: {{ $peserta->nomor_surat ?? '069/SMK-TM/SBM/IV/2024' }}
                </p>
            </div>

            <!-- PEMBUKA -->
            <div class="mt-6 text-justify text-gray-900">
                <p>
                    Dengan ini kami sampaikan Hasil Tes Seleksi Bakat dan Minat (SBM)
                    SMK Tunas Media Tahun Pelajaran
                    {{ $peserta->tahun }}/{{ $peserta->tahun + 1 }}
                    Gelombang {{ $peserta->gelombang }}.
                </p>
            </div>

            <!-- DATA PESERTA -->
            <div class="mt-5">
                <table class="text-gray-900">
                    <tr>
                        <td class="w-40 py-1">Nama</td>
                        <td class="w-5">:</td>
                        <td class="font-semibold">{{ $peserta->nama }}</td>
                    </tr>
                    <tr>
                        <td class="py-1">No. Peserta</td>
                        <td>:</td>
                        <td class="font-semibold">{{ $peserta->no_peserta }}</td>
                    </tr>
                    <tr>
                        <td class="py-1">Sekolah Asal</td>
                        <td>:</td>
                        <td class="font-semibold">{{ $peserta->sekolah_asal }}</td>
                    </tr>
                </table>
            </div>

            <!-- STATUS -->
            <div class="text-center mt-8">
                <p class="text-gray-900">Dinyatakan :</p>

                <p class="text-xl font-bold mt-2 text-gray-900">
                    @if($peserta->kelulusan === 'lulus')
                        LULUS /
                        <span class="line-through">TIDAK LULUS</span>
                    @else
                        <span class="line-through">LULUS</span>
                        / TIDAK LULUS
                    @endif
                </p>
            </div>

            <!-- KOMPETENSI -->
            <div class="mt-5 text-center text-gray-900">
                <p>
                    Pada Kompetensi Keahlian
                    <span class="font-semibold">{{ $peserta->jurusan }}</span>
                    dengan predikat <span class="font-semibold">Cukup Baik</span>
                </p>
            </div>

            <!-- TABEL NILAI -->
            <div class="mt-8">
                <table class="w-full border border-gray-900 border-collapse text-gray-900">
                    <thead>
                        <tr>
                            <th class="border border-gray-900 px-3 py-2 w-12">NO</th>
                            <th class="border border-gray-900 px-3 py-2 text-left">MATERI UJI</th>
                            <th class="border border-gray-900 px-3 py-2 w-24">NILAI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-gray-900 px-3 py-2 text-center">1</td>
                            <td class="border border-gray-900 px-3 py-2">Pengetahuan Umum</td>
                            <td class="border border-gray-900 px-3 py-2 text-center">{{ $peserta->pengetahuan_umum }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-900 px-3 py-2 text-center">2</td>
                            <td class="border border-gray-900 px-3 py-2">Pengetahuan Komputer</td>
                            <td class="border border-gray-900 px-3 py-2 text-center">{{ $peserta->pengetahuan_komputer }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-900 px-3 py-2 text-center">3</td>
                            <td class="border border-gray-900 px-3 py-2">Tes Logika</td>
                            <td class="border border-gray-900 px-3 py-2 text-center">{{ $peserta->tes_logika }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-900 px-3 py-2 text-center">4</td>
                            <td class="border border-gray-900 px-3 py-2">Tes Menggambar</td>
                            <td class="border border-gray-900 px-3 py-2 text-center">{{ $peserta->tes_gambar }}</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-900 px-3 py-2 text-center">5</td>
                            <td class="border border-gray-900 px-3 py-2">Interview</td>
                            <td class="border border-gray-900 px-3 py-2 text-center">
                                @php
                                    $nilaiInterview = (float) ($peserta->interview ?? 0);
                                    if ($nilaiInterview >= 85) echo 'Sangat Baik';
                                    elseif ($nilaiInterview >= 75) echo 'Baik';
                                    elseif ($nilaiInterview >= 65) echo 'Cukup Baik';
                                    elseif ($nilaiInterview >= 55) echo 'Kurang Baik';
                                    else echo 'Perlu Perbaikan';
                                @endphp
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- PENUTUP -->
            <div class="mt-8 text-justify text-gray-900">
                <p>
                    Bagi peserta yang dinyatakan lulus tes diwajibkan melakukan
                    registrasi ulang dengan melengkapi persyaratan akademik
                    dan membayar Dana Sumbangan Pendidikan (DSP).
                </p>

                <p class="mt-3">
                    Demikian yang dapat kami sampaikan.
                    Atas perhatiannya kami mengucapkan terima kasih.
                </p>
            </div>

            <!-- TTD -->
            <div class="flex justify-end mt-12">
                <div class="text-center text-gray-900">
                    <p>Depok, 21 Mei {{ $peserta->tahun }}</p>
                    <p class="mt-1">Kepala SMK Tunas Media</p>

                    <div class="h-20"></div>

                    <p class="font-bold underline">RONI MADROP, S.Pd., M.Si</p>
                    <p>NIK: 271401001</p>
                </div>
            </div>

            <!-- CATATAN -->
            <div class="mt-10 border-t border-gray-900 pt-4 text-xs text-gray-900">
                <p class="font-semibold mb-2">Catatan:</p>
                <p>- Pengumuman ini tidak memerlukan tanda tangan dan stempel karena dicetak berdasarkan sistem.</p>
                <p>- Surat pengumuman ini wajib dibawa saat registrasi ulang.</p>
            </div>

        </div>
    </div>