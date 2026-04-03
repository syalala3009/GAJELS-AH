<x-admin-layout>
    <flux:main>
        <div class="space-y-6">
            <div>
                <flux:heading size="xl">Dashboard Admin</flux:heading>
                <flux:subheading>Statistik Peserta Seleksi Bakat & Minat</flux:subheading>
            </div>

        <div class="flex gap-4">
            <flux:select wire:model.live="tahun" label="Tahun" class="w-40">
                @foreach($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="gelombang" label="Gelombang" class="w-40">
                <option value="">Semua</option>
                <option value="1">Gelombang 1</option>
                <option value="2">Gelombang 2</option>
                <option value="3">Gelombang 3</option>
                <option value="4">Gelombang 4</option>
            </flux:select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <flux:card>
                <div class="space-y-2">
                    <flux:subheading>Total Peserta</flux:subheading>
                    <div class="text-4xl font-bold text-blue-600">{{ $totalPeserta }}</div>
                </div>
            </flux:card>

            <flux:card>
                <div class="space-y-2">
                    <flux:subheading>Lulus</flux:subheading>
                    <div class="text-4xl font-bold text-green-600">{{ $totalLulus }}</div>
                </div>
            </flux:card>

            <flux:card>
                <div class="space-y-2">
                    <flux:subheading>Tidak Lulus</flux:subheading>
                    <div class="text-4xl font-bold text-red-600">{{ $totalTidakLulus }}</div>
                </div>
            </flux:card>
        </div>

        <flux:card>
            <flux:heading size="lg">Peserta Per Gelombang</flux:heading>
            <div class="mt-4 space-y-3">
                @forelse($pesertaPerGelombang as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="font-medium">Gelombang {{ $item->gelombang }}</span>
                        <span class="text-2xl font-bold text-blue-600">{{ $item->total }}</span>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada data peserta.</p>
                @endforelse
            </div>
        </flux:card>
    </div>
</flux:main>
</x-admin-layout>
