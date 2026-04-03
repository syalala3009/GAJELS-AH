<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between pb-4">
        <div>
            <flux:heading size="lg">Pengumuman Kelulusan</flux:heading>
            <flux:subheading>Hasil seleksi peserta SPMB 2026</flux:subheading>
        </div>

        <flux:button variant="primary" icon="megaphone">
            Publikasikan
        </flux:button>
    </div>


    {{-- Search --}}
    <flux:card class="border border-zinc-400">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-3 ">
            <flux:input placeholder="Cari nama / no peserta... " icon="magnifying-glass" class="border rounded border-zinc-400" />

            <flux:select placeholder="Gelombang" class="border rounded border-zinc-400">
                <flux:select.option value="1">Gelombang 1</flux:select.option>
                <flux:select.option value="2">Gelombang 2</flux:select.option>
            </flux:select>

            <flux:select placeholder="Status">
                <flux:select.option value="lulus">Lulus</flux:select.option>
                <flux:select.option value="tidak_lulus">Tidak Lulus</flux:select.option>
            </flux:select>
        </div>
    </flux:card>


    {{-- Table --}}
    <flux:card class="p-0 border border-zinc-400">
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-zinc-50 border-b border-zinc-400">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600">No Peserta</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600">Sekolah</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600">Jurusan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600">Nilai</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-300">

                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-3 font-mono border-r border-zinc-300">001/SPMB/2026</td>
                        <td class="px-4 py-3 font-medium border-r border-zinc-300">Ahmad Fauzi</td>
                        <td class="px-4 py-3 text-zinc-700 border-r border-zinc-300">SMPN 1 Jakarta</td>
                        <td class="px-4 py-3 text-zinc-700 border-r border-zinc-300">TKJ</td>
                        <td class="px-4 py-3 font-semibold text-green-600 border-r border-zinc-300">85</td>
                        <td class="px-4 py-3 border-r border-zinc-300">
                            <flux:badge color="green" size="sm">Lulus</flux:badge>
                        </td>
                        <td class="px-4 py-3">
                            <flux:button size="sm" icon="eye" variant="ghost"></flux:button>
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-3 font-mono border-r border-zinc-300">002/SPMB/2026</td>
                        <td class="px-4 py-3 font-medium border-r border-zinc-300">Siti Nurhaliza</td>
                        <td class="px-4 py-3 text-zinc-700 border-r border-zinc-300">SMPN 2 Bandung</td>
                        <td class="px-4 py-3 text-zinc-700 border-r border-zinc-300">Multimedia</td>
                        <td class="px-4 py-3 font-semibold text-green-600 border-r border-zinc-300">88</td>
                        <td class="px-4 py-3 border-r border-zinc-300">
                            <flux:badge color="green" size="sm">Lulus</flux:badge>
                        </td>
                        <td class="px-4 py-3">
                            <flux:button size="sm" icon="eye" variant="ghost"></flux:button>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>
    </flux:card>

</div>