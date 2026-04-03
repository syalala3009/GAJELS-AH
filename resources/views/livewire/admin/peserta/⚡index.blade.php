<x-admin-layout>
    <flux:main>
        <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl">Data Peserta</flux:heading>
                <flux:subheading>Kelola data peserta seleksi</flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:button href="{{ route('admin.peserta.import') }}" icon="arrow-up-tray">Import Excel</flux:button>
                <flux:button href="{{ route('admin.peserta.create') }}" icon="plus">Tambah Peserta</flux:button>
            </div>
        </div>

        @if(session('message'))
            <flux:banner variant="success">{{ session('message') }}</flux:banner>
        @endif

        <flux:card>
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama, no peserta..." icon="magnifying-glass" />
                    
                    <flux:select wire:model.live="tahun">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endforeach
                    </flux:select>

                    <flux:select wire:model.live="gelombang">
                        <option value="">Semua Gelombang</option>
                        <option value="1">Gelombang 1</option>
                        <option value="2">Gelombang 2</option>
                        <option value="3">Gelombang 3</option>
                        <option value="4">Gelombang 4</option>
                    </flux:select>

                    <flux:input wire:model.live.debounce.300ms="jurusan" placeholder="Filter jurusan..." />
                </div>

                <flux:table>
                    <flux:columns>
                        <flux:column>No Peserta</flux:column>
                        <flux:column>Nama</flux:column>
                        <flux:column>Sekolah</flux:column>
                        <flux:column>Jurusan</flux:column>
                        <flux:column>Gelombang</flux:column>
                        <flux:column>Tahun</flux:column>
                        <flux:column>Kelulusan</flux:column>
                        <flux:column>Aksi</flux:column>
                    </flux:columns>

                    <flux:rows>
                        @forelse($peserta as $p)
                            <flux:row>
                                <flux:cell>{{ $p->no_peserta }}</flux:cell>
                                <flux:cell>{{ $p->nama }}</flux:cell>
                                <flux:cell>{{ $p->sekolah_asal }}</flux:cell>
                                <flux:cell>{{ $p->jurusan }}</flux:cell>
                                <flux:cell>{{ $p->gelombang }}</flux:cell>
                                <flux:cell>{{ $p->tahun }}</flux:cell>
                                <flux:cell>
                                    <flux:badge :color="$p->kelulusan === 'lulus' ? 'green' : 'red'">
                                        {{ ucfirst($p->kelulusan) }}
                                    </flux:badge>
                                </flux:cell>
                                <flux:cell>
                                    <div class="flex gap-2">
                                        <flux:button size="sm" href="{{ route('admin.peserta.edit', $p) }}" icon="pencil" variant="ghost"></flux:button>
                                        <flux:button size="sm" wire:click="delete({{ $p->id }})" wire:confirm="Yakin hapus data ini?" icon="trash" variant="ghost" color="red"></flux:button>
                                    </div>
                                </flux:cell>
                            </flux:row>
                        @empty
                            <flux:row>
                                <flux:cell colspan="8" class="text-center text-gray-500">Tidak ada data peserta.</flux:cell>
                            </flux:row>
                        @endforelse
                    </flux:rows>
                </flux:table>

                <div class="mt-4">
                    {{ $peserta->links() }}
                </div>
            </div>
        </flux:card>
    </div>
</flux:main>
</x-admin-layout>
