<x-admin-layout>
    <flux:main>
        <div class="space-y-6">
        <div>
            <flux:heading size="xl">Siswa Terbaik</flux:heading>
            <flux:subheading>Kelola data siswa terbaik</flux:subheading>
        </div>

        @if(session('message'))
            <flux:banner variant="success">{{ session('message') }}</flux:banner>
        @endif

        <flux:card>
            <flux:heading size="lg">Tambah Siswa Terbaik</flux:heading>
            <form wire:submit="save" class="mt-4 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <flux:select wire:model="peserta_id" label="Pilih Peserta" required>
                        <option value="">-- Pilih Peserta --</option>
                        @foreach($pesertaList as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} - {{ $p->jurusan }}</option>
                        @endforeach
                    </flux:select>

                    <flux:field>
                        <flux:label>Foto Siswa</flux:label>
                        <input type="file" wire:model="foto" accept="image/*" class="mt-1" required />
                        @error('foto') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>

                    <flux:input wire:model="tahun" label="Tahun" type="number" required />

                    <flux:select wire:model="gelombang" label="Gelombang" required>
                        <option value="1">Gelombang 1</option>
                        <option value="2">Gelombang 2</option>
                        <option value="3">Gelombang 3</option>
                        <option value="4">Gelombang 4</option>
                    </flux:select>
                </div>

                <flux:textarea wire:model="keterangan" label="Keterangan (Opsional)" rows="3" />

                <flux:button type="submit">Tambah Siswa Terbaik</flux:button>
            </form>
        </flux:card>

        <flux:card>
            <flux:heading size="lg">Daftar Siswa Terbaik</flux:heading>
            
            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($siswaTerbaik as $siswa)
                    <div class="border rounded-lg p-4 space-y-3">
                        <img src="{{ Storage::url($siswa->foto) }}" alt="{{ $siswa->peserta->nama }}" class="w-full h-48 object-cover rounded-lg">
                        <div>
                            <h3 class="font-bold text-lg">{{ $siswa->peserta->nama }}</h3>
                            <p class="text-sm text-gray-600">{{ $siswa->peserta->jurusan }}</p>
                            <p class="text-sm text-gray-500">Gelombang {{ $siswa->gelombang }} - {{ $siswa->tahun }}</p>
                            @if($siswa->keterangan)
                                <p class="text-sm mt-2">{{ $siswa->keterangan }}</p>
                            @endif
                        </div>
                        <flux:button wire:click="delete({{ $siswa->id }})" wire:confirm="Yakin hapus data ini?" variant="danger" size="sm" class="w-full">Hapus</flux:button>
                    </div>
                @empty
                    <p class="text-gray-500 col-span-3 text-center py-8">Belum ada data siswa terbaik.</p>
                @endforelse
            </div>
        </flux:card>
    </div>
</flux:main>
</x-admin-layout>
