<div>
    <x-admin-layout>
        <div class="p-6">
            <div class="space-y-6 max-w-4xl">
                <div>
                    <h1 class="text-2xl font-bold">Edit Peserta</h1>
                    <p class="text-gray-600">Edit data peserta {{ $peserta->nama }}</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <form wire:submit="save" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Nama Lengkap <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="nama" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('nama') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">No Peserta <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="no_peserta" placeholder="Contoh: PST-2025-001" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('no_peserta') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">NIS</label>
                                <input type="text" wire:model="nis" placeholder="Nomor Induk Siswa" class="w-full px-4 py-2 border rounded-lg" />
                                @error('nis') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Sekolah Asal <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="sekolah_asal" placeholder="Nama sekolah asal" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('sekolah_asal') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Jurusan <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="jurusan" placeholder="Contoh: Teknik Komputer dan Jaringan" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('jurusan') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Provinsi</label>
                                <select wire:model.live="provinsi" class="w-full px-4 py-2 border rounded-lg">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province['code'] }}">{{ $province['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('provinsi') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Kota/Kabupaten</label>
                                @if(empty($provinsi))
                                    <input type="text" wire:model="kota_kabupaten" placeholder="Pilih provinsi terlebih dahulu atau ketik manual" class="w-full px-4 py-2 border rounded-lg" />
                                @else
                                    <select wire:model="kota_kabupaten" class="w-full px-4 py-2 border rounded-lg">
                                        <option value="">Pilih Kota/Kabupaten</option>
                                        @foreach($regencies as $regency)
                                            <option value="{{ $regency['name'] }}">{{ $regency['name'] }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                @error('kota_kabupaten') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                                <input type="date" wire:model="tanggal_lahir" placeholder="dd/mm/yyyy" class="w-full px-4 py-2 border rounded-lg" />
                                @error('tanggal_lahir') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Nomor Surat</label>
                                <input type="text" wire:model="nomor_surat" placeholder="Nomor surat kelulusan" class="w-full px-4 py-2 border rounded-lg" />
                                @error('nomor_surat') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Gelombang <span class="text-red-600">*</span></label>
                                <select wire:model="gelombang" class="w-full px-4 py-2 border rounded-lg" required>
                                    <option value="1">Gelombang 1</option>
                                    <option value="2">Gelombang 2</option>
                                    <option value="3">Gelombang 3</option>
                                    <option value="4">Gelombang 4</option>
                                </select>
                                @error('gelombang') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Tahun <span class="text-red-600">*</span></label>
                                <input type="number" wire:model="tahun" placeholder="2025" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('tahun') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="text-lg font-semibold mb-4">Nilai Tes</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Pengetahuan Umum</label>
                                    <input type="number" wire:model="pengetahuan_umum" min="0" max="100" step="1" placeholder="0-100" class="w-full px-4 py-2 border rounded-lg" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Pengetahuan Komputer</label>
                                    <input type="number" wire:model="pengetahuan_komputer" min="0" max="100" step="1" placeholder="0-100" class="w-full px-4 py-2 border rounded-lg" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Tes Logika</label>
                                    <input type="number" wire:model="tes_logika" min="0" max="100" step="1" placeholder="0-100" class="w-full px-4 py-2 border rounded-lg" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Tes Gambar</label>
                                    <input type="number" wire:model="tes_gambar" min="0" max="100" step="1" placeholder="0-100" class="w-full px-4 py-2 border rounded-lg" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Interview</label>
                                    <select wire:model="interview" class="w-full px-4 py-2 border rounded-lg">
                                        <option value="">Pilih Nilai</option>
                                        <option value="Sangat Baik">Sangat Baik</option>
                                        <option value="Baik">Baik</option>
                                        <option value="Cukup Baik">Cukup Baik</option>
                                        <option value="Kurang Baik">Kurang Baik</option>
                                        <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Kelulusan</label>
                                    <select wire:model="kelulusan" class="w-full px-4 py-2 border rounded-lg">
                                        <option value="tidak_lulus">Tidak Lulus</option>
                                        <option value="lulus">Lulus</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        @if($peserta->user)
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-semibold mb-4">Kontrol Akun Siswa</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Status Akun</label>
                                        <p class="text-sm text-gray-600">
                                            @if($is_active)
                                                Akun siswa saat ini <span class="text-green-600 font-semibold">AKTIF</span> dan dapat login ke sistem.
                                            @else
                                                Akun siswa saat ini <span class="text-red-600 font-semibold">NON-AKTIF</span> dan tidak dapat login.
                                            @endif
                                        </p>
                                    </div>
                                    <div>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" wire:model="is_active" class="sr-only peer">
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-500"></div>
                                            <span class="ms-3 text-sm font-medium text-gray-900">
                                                {{ $is_active ? 'Aktif' : 'Non-Aktif' }}
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mt-3 text-xs text-gray-500">
                                    <p>💡 Tip: Nonaktifkan akun jika siswa tidak lagi diizinkan untuk login tanpa menghapus data peserta.</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Update
                            </button>
                            <a href="{{ route('admin.peserta.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-admin-layout>
</div>
