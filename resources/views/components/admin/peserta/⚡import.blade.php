<x-admin-layout>
    <flux:main>
        <div class="max-w-4xl space-y-6">
        <div>
            <flux:heading size="xl">Import Data Peserta</flux:heading>
            <flux:subheading>Upload file Excel/CSV untuk import data peserta</flux:subheading>
        </div>

        @if(session('message'))
            <flux:banner variant="success">{{ session('message') }}</flux:banner>
        @endif

        @if(session('error'))
            <flux:banner variant="danger">{{ session('error') }}</flux:banner>
        @endif

        <flux:card>
            <form wire:submit="import" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <flux:select wire:model="gelombang" label="Gelombang" required>
                        <option value="1">Gelombang 1</option>
                        <option value="2">Gelombang 2</option>
                        <option value="3">Gelombang 3</option>
                        <option value="4">Gelombang 4</option>
                    </flux:select>

                    <flux:input wire:model="tahun" label="Tahun" type="number" required />
                    <flux:input wire:model="nomor_surat" label="Nomor Surat" required />
                    <flux:input wire:model="tanggal_surat" label="Tanggal Surat" type="date" required />
                    <flux:input wire:model="daerah" label="Daerah" required />
                </div>

                <flux:textarea wire:model="header_surat" label="Header Surat" rows="3" />
                <flux:textarea wire:model="footer_surat" label="Footer Surat" rows="3" />

                <flux:separator />

                <div>
                    <flux:field>
                        <flux:label>Upload File Excel/CSV</flux:label>
                        <flux:description>Format: .xlsx, .csv (Max 10MB)</flux:description>
                        <input type="file" wire:model="file" accept=".xlsx,.csv,.xls" class="mt-2" />
                        @error('file') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>

                    <div wire:loading wire:target="file" class="mt-2 text-sm text-blue-600">
                        Memproses file...
                    </div>
                </div>

                @if($showPreview && !empty($preview))
                    <flux:separator />
                    <div>
                        <flux:heading size="lg">Preview Data (10 baris pertama)</flux:heading>
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        @if(!empty($preview[0]))
                                            @foreach($preview[0] as $header)
                                                <th class="px-3 py-2 text-left">{{ $header }}</th>
                                            @endforeach
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($preview, 1) as $row)
                                        <tr class="border-t">
                                            @foreach($row as $cell)
                                                <td class="px-3 py-2">{{ $cell }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class="flex gap-2">
                    <flux:button type="submit" :disabled="!$showPreview">Import Data</flux:button>
                    <flux:button href="{{ route('admin.peserta.index') }}" variant="ghost">Batal</flux:button>
                </div>
            </form>
        </flux:card>

        <flux:card>
            <flux:heading size="lg">Format File Excel/CSV</flux:heading>
            <div class="mt-4 space-y-4">
                <flux:button href="{{ route('admin.peserta.template') }}" icon="arrow-down-tray" variant="outline">
                    Download Template Excel
                </flux:button>
                
                <div class="text-sm space-y-2">
                    <p>File harus memiliki kolom dengan header berikut (urutan bebas):</p>
                    <ul class="list-disc list-inside space-y-1 text-gray-600">
                        <li><strong>nama</strong> - Nama lengkap peserta</li>
                        <li><strong>no_peserta</strong> - Nomor peserta (unik)</li>
                        <li><strong>sekolah_asal</strong> - Nama sekolah asal</li>
                        <li><strong>jurusan</strong> - Jurusan peserta</li>
                        <li><strong>pengetahuan_umum</strong> - Nilai (0-100)</li>
                        <li><strong>pengetahuan_komputer</strong> - Nilai (0-100)</li>
                        <li><strong>tes_logika</strong> - Nilai (0-100)</li>
                        <li><strong>tes_gambar</strong> - Nilai (0-100)</li>
                        <li><strong>interview</strong> - Nilai (0-100)</li>
                        <li><strong>kelulusan</strong> - lulus / tidak_lulus</li>
                        <li><strong>nis</strong> - Nomor Induk Siswa (opsional)</li>
                        <li><strong>tempat_lahir</strong> - Kota/kabupaten (opsional)</li>
                        <li><strong>tanggal_lahir</strong> - Format: YYYY-MM-DD (opsional)</li>
                    </ul>
                </div>
            </div>
        </flux:card>
    </div>
</flux:main>
</x-admin-layout>
