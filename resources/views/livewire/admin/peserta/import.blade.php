<div>
    <x-admin-layout>
        <div class="p-6">
            <div class="space-y-6 max-w-4xl">
                <div>
                    <h1 class="text-2xl font-bold">Import Data Peserta</h1>
                    <p class="text-gray-600">Import data peserta dari file Excel/CSV</p>
                </div>

                @if(session('message'))
                    <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 bg-red-100 text-red-800 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('import_errors'))
                    <div class="p-4 bg-yellow-100 text-yellow-800 rounded-lg">
                        <p class="font-semibold mb-2">Beberapa data gagal diimport:</p>
                        <ul class="list-disc list-inside text-sm">
                            @foreach(session('import_errors') as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-lg shadow p-6">
                    <form wire:submit="import" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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

                            <div>
                                <label class="block text-sm font-medium mb-1">Nomor Surat <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="nomor_surat" placeholder="Contoh: 001/SBM/2025" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('nomor_surat') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Tanggal Surat <span class="text-red-600">*</span></label>
                                <input type="date" wire:model="tanggal_surat" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('tanggal_surat') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">Daerah <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="daerah" placeholder="Contoh: Kota Bandung" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('daerah') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">Header Surat (Pembuka)</label>
                                <textarea 
                                    wire:model="header_surat" 
                                    rows="3" 
                                    placeholder="Default: Dengan ini kami sampaikan Hasil Tes Seleksi Bakat dan Minat (SBM) SMK Tunas Media Tahun Pelajaran 2026/2027 Gelombang 1." 
                                    class="w-full px-4 py-2 border rounded-lg text-sm"
                                ></textarea>
                                <p class="text-xs text-gray-500 mt-1">Kosongkan untuk menggunakan teks default</p>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">Footer Surat (Penutup)</label>
                                <textarea 
                                    wire:model="footer_surat" 
                                    rows="3" 
                                    placeholder="Default: Bagi peserta yang dinyatakan lulus tes diwajibkan melakukan registrasi ulang dengan melengkapi persyaratan akademik dan membayar Dana Sumbangan Pendidikan (DSP)." 
                                    class="w-full px-4 py-2 border rounded-lg text-sm"
                                ></textarea>
                                <p class="text-xs text-gray-500 mt-1">Kosongkan untuk menggunakan teks default</p>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="text-lg font-semibold mb-4">Upload File Excel/CSV</h3>
                            
                            <div class="mb-4">
                                <a href="{{ route('admin.peserta.template') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                    📥 Download Template Excel
                                </a>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">File Excel/CSV <span class="text-red-600">*</span></label>
                                <input type="file" wire:model="file" accept=".xlsx,.xls,.csv" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('file') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                
                                <div wire:loading wire:target="file" class="text-sm text-blue-600 mt-2">
                                    Memproses file...
                                </div>
                            </div>

                            @if($showPreview && !empty($preview))
                                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                    <p class="font-semibold mb-2">Preview Data (10 baris pertama):</p>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full text-sm">
                                            <thead class="bg-gray-100">
                                                <tr>
                                                    <th class="px-2 py-1 text-left">Nama</th>
                                                    <th class="px-2 py-1 text-left">No Peserta</th>
                                                    <th class="px-2 py-1 text-left">Sekolah</th>
                                                    <th class="px-2 py-1 text-left">Jurusan</th>
                                                    <th class="px-2 py-1 text-left">Kelulusan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($preview as $row)
                                                    <tr class="border-t">
                                                        <td class="px-2 py-1">{{ $row[0] ?? '-' }}</td>
                                                        <td class="px-2 py-1">{{ $row[1] ?? '-' }}</td>
                                                        <td class="px-2 py-1">{{ $row[2] ?? '-' }}</td>
                                                        <td class="px-2 py-1">{{ $row[3] ?? '-' }}</td>
                                                        <td class="px-2 py-1">{{ $row[4] ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700" @if(!$file) disabled @endif>
                                Import Data
                            </button>
                            <a href="{{ route('admin.peserta.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-900 mb-2">Format File Excel/CSV:</h4>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Kolom wajib: nama, no_peserta, sekolah_asal, jurusan, kelulusan</li>
                        <li>• Kolom opsional: nis, tempat_lahir, tanggal_lahir, pengetahuan_umum, pengetahuan_komputer, tes_logika, tes_gambar, interview</li>
                        <li>• Baris pertama harus berisi nama kolom</li>
                        <li>• Nilai kelulusan: "lulus" atau "tidak_lulus"</li>
                        <li>• Format tanggal: YYYY-MM-DD (contoh: 2025-01-15)</li>
                    </ul>
                </div>
            </div>
        </div>
    </x-admin-layout>
</div>
