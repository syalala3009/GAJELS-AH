<div>
    <x-admin-layout>
        <div class="p-6">
            <div class="space-y-6">
                <div>
                    <h1 class="text-2xl font-bold">Siswa Terbaik</h1>
                    <p class="text-gray-600">Kelola data siswa terbaik</p>
                </div>

                @if(session('message'))
                    <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-bold mb-4">Tambah Siswa Terbaik</h2>
                    <form wire:submit="save" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Pilih Peserta</label>
                                <select wire:model="peserta_id" class="w-full px-4 py-2 border rounded-lg" required>
                                    <option value="">-- Pilih Peserta --</option>
                                    @foreach($pesertaList as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama }} - {{ $p->jurusan }}</option>
                                    @endforeach
                                </select>
                                @error('peserta_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Foto Siswa</label>
                                <input type="file" wire:model="foto" accept="image/*" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('foto') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Tahun</label>
                                <input type="number" wire:model="tahun" class="w-full px-4 py-2 border rounded-lg" required />
                                @error('tahun') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Gelombang</label>
                                <select wire:model="gelombang" class="w-full px-4 py-2 border rounded-lg" required>
                                    <option value="1">Gelombang 1</option>
                                    <option value="2">Gelombang 2</option>
                                    <option value="3">Gelombang 3</option>
                                    <option value="4">Gelombang 4</option>
                                </select>
                                @error('gelombang') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Keterangan (Opsional)</label>
                            <textarea wire:model="keterangan" rows="3" class="w-full px-4 py-2 border rounded-lg"></textarea>
                        </div>

                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Tambah Siswa Terbaik
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-bold mb-4">Daftar Siswa Terbaik</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                                <button wire:click="delete({{ $siswa->id }})" wire:confirm="Yakin hapus data ini?" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                    Hapus
                                </button>
                            </div>
                        @empty
                            <p class="text-gray-500 col-span-3 text-center py-8">Belum ada data siswa terbaik.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </x-admin-layout>
</div>
