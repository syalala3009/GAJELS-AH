<x-siswa-layout>
    <flux:main>
        <div class="space-y-6 py-8">
        <div class="text-center">
            <flux:heading size="xl">Dashboard Siswa</flux:heading>
            <flux:subheading>Selamat datang, {{ auth()->user()->name }}</flux:subheading>
        </div>

        @if($peserta)
            <div class="max-w-2xl mx-auto">
                <flux:card>
                    <div class="text-center space-y-6">
                        <div>
                            <flux:heading size="lg">Status Kelulusan</flux:heading>
                            <div class="mt-4">
                                @if($peserta->kelulusan === 'lulus')
                                    <div class="inline-flex items-center gap-2 px-6 py-3 bg-green-100 text-green-800 rounded-lg text-2xl font-bold">
                                        <flux:icon.check-circle class="size-8" />
                                        LULUS
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-2 px-6 py-3 bg-red-100 text-red-800 rounded-lg text-2xl font-bold">
                                        <flux:icon.x-circle class="size-8" />
                                        TIDAK LULUS
                                    </div>
                                @endif
                            </div>
                        </div>

                        <flux:separator />

                        <div class="text-left space-y-3">
                            <flux:heading size="lg">Data Diri</flux:heading>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-gray-500">No Peserta</p>
                                    <p class="font-semibold">{{ $peserta->no_peserta }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Nama</p>
                                    <p class="font-semibold">{{ $peserta->nama }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Sekolah Asal</p>
                                    <p class="font-semibold">{{ $peserta->sekolah_asal }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Jurusan</p>
                                    <p class="font-semibold">{{ $peserta->jurusan }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Gelombang</p>
                                    <p class="font-semibold">{{ $peserta->gelombang }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Tahun</p>
                                    <p class="font-semibold">{{ $peserta->tahun }}</p>
                                </div>
                            </div>
                        </div>

                        <flux:separator />

                        <div class="text-left space-y-3">
                            <flux:heading size="lg">Nilai Tes</flux:heading>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Pengetahuan Umum</span>
                                    <span class="font-semibold">{{ $peserta->pengetahuan_umum }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Pengetahuan Komputer</span>
                                    <span class="font-semibold">{{ $peserta->pengetahuan_komputer }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tes Logika</span>
                                    <span class="font-semibold">{{ $peserta->tes_logika }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tes Gambar</span>
                                    <span class="font-semibold">{{ $peserta->tes_gambar }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Interview</span>
                                    <span class="font-semibold">{{ $peserta->interview }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </flux:card>
            </div>
        @else
            <flux:card class="max-w-2xl mx-auto">
                <div class="text-center py-8">
                    <flux:icon.exclamation-triangle class="size-16 mx-auto text-yellow-500" />
                    <p class="mt-4 text-gray-600">Data peserta Anda belum tersedia. Silakan hubungi admin.</p>
                </div>
            </flux:card>
        @endif
    </div>
</flux:main>
</x-siswa-layout>
