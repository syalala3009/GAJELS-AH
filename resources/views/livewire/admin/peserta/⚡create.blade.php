<x-admin-layout>
    <flux:main>
        <div class="max-w-4xl space-y-6">
        <div>
            <flux:heading size="xl">Tambah Peserta Baru</flux:heading>
            <flux:subheading>Isi form untuk menambah data peserta</flux:subheading>
        </div>

        <flux:card>
            <form wire:submit="save" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <flux:input wire:model="nama" label="Nama Lengkap" required />
                    <flux:input wire:model="no_peserta" label="No Peserta" required />
                    <flux:input wire:model="sekolah_asal" label="Sekolah Asal" required />
                    <flux:input wire:model="jurusan" label="Jurusan" required />
                    <flux:input wire:model="nis" label="NIS" />
                    <flux:input wire:model="tempat_lahir" label="Tempat Lahir" />
                    <flux:input wire:model="tanggal_lahir" label="Tanggal Lahir" type="date" />
                    <flux:input wire:model="nomor_surat" label="Nomor Surat" />
                </div>

                <flux:separator />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:input wire:model="pengetahuan_umum" label="Pengetahuan Umum" type="number" step="1" min="0" max="100" />
                    <flux:input wire:model="pengetahuan_komputer" label="Pengetahuan Komputer" type="number" step="1" min="0" max="100" />
                    <flux:input wire:model="tes_logika" label="Tes Logika" type="number" step="1" min="0" max="100" />
                    <flux:input wire:model="tes_gambar" label="Tes Gambar" type="number" step="1" min="0" max="100" />
                    <flux:select wire:model="interview" label="Interview">
                        <option value="">Pilih Nilai</option>
                        <option value="Sangat Baik">Sangat Baik</option>
                        <option value="Baik">Baik</option>
                        <option value="Cukup Baik">Cukup Baik</option>
                        <option value="Kurang Baik">Kurang Baik</option>
                        <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                    </flux:select>
                </div>

                <flux:separator />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:select wire:model="gelombang" label="Gelombang" required>
                        <option value="1">Gelombang 1</option>
                        <option value="2">Gelombang 2</option>
                        <option value="3">Gelombang 3</option>
                        <option value="4">Gelombang 4</option>
                    </flux:select>

                    <flux:input wire:model="tahun" label="Tahun" type="number" required />

                    <flux:select wire:model="kelulusan" label="Status Kelulusan" required>
                        <option value="tidak_lulus">Tidak Lulus</option>
                        <option value="lulus">Lulus</option>
                    </flux:select>
                </div>

                <div class="flex gap-2">
                    <flux:button type="submit">Simpan</flux:button>
                    <flux:button href="{{ route('admin.peserta.index') }}" variant="ghost">Batal</flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</flux:main>
</x-admin-layout>
