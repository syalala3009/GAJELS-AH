<div>
    <!-- Toast Notification -->
    <div x-data="{ 
            show: false, 
            message: '', 
            type: 'success',
            init() {
                Livewire.on('notify', (data) => {
                    this.message = data[0].message;
                    this.type = data[0].type || 'success';
                    this.show = true;
                    setTimeout(() => { this.show = false }, 5000);
                });
            }
        }" 
        x-show="show" 
        x-transition
        class="fixed top-4 right-4 z-50 max-w-md"
        style="display: none;">
        <div :class="{
            'bg-green-100 border-green-500 text-green-800': type === 'success',
            'bg-red-100 border-red-500 text-red-800': type === 'error',
            'bg-blue-100 border-blue-500 text-blue-800': type === 'info'
        }" class="border-l-4 p-4 rounded shadow-lg">
            <div class="flex items-center justify-between">
                <p x-text="message"></p>
                <button @click="show = false" class="ml-4 text-gray-500 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <x-admin-layout>
        <div class="p-6">
            <div class="space-y-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold">Data Peserta</h1>
                        <p class="text-gray-600">Kelola data peserta seleksi</p>
                    </div>
                    <div class="flex gap-2">
                        <button 
                            wire:click="exportAkunSiswa"
                            class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 inline-flex items-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Export CSV
                        </button>
                        <button 
                            wire:click="exportAkunSiswaPDF"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 inline-flex items-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            Export PDF
                        </button>
                        <a href="{{ route('admin.peserta.import') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Import Excel</a>
                        <a href="{{ route('admin.peserta.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Tambah Peserta</a>
                    </div>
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

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center gap-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 flex-1">
                                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama, no peserta..." class="px-4 py-2 border rounded-lg">
                                
                                <select wire:model.live="tahun" class="px-4 py-2 border rounded-lg">
                                    <option value="">Semua Tahun</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endforeach
                                </select>

                                <select wire:model.live="gelombang" class="px-4 py-2 border rounded-lg">
                                    <option value="">Semua Gelombang</option>
                                    <option value="1">Gelombang 1</option>
                                    <option value="2">Gelombang 2</option>
                                    <option value="3">Gelombang 3</option>
                                    <option value="4">Gelombang 4</option>
                                </select>

                                <input wire:model.live.debounce.300ms="jurusan" type="text" placeholder="Filter jurusan..." class="px-4 py-2 border rounded-lg">
                            </div>
                            <button 
                                wire:click="bulkCreateUserAccounts" 
                                wire:confirm="Generate akun untuk semua peserta yang belum memiliki akun?"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-50 cursor-not-allowed"
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 whitespace-nowrap inline-flex items-center gap-2"
                            >
                                <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <svg wire:loading class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span wire:loading.remove>Generate Akun untuk Semua</span>
                                <span wire:loading>Memproses...</span>
                            </button>
                        </div>

                        @if(count($selected) > 0)
                            <div class="flex items-center justify-between p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex items-center gap-4">
                                    <span class="text-blue-800 font-medium">{{ count($selected) }} data dipilih</span>
                                    
                                    @if($totalFiltered > count($selected))
                                        <button 
                                            wire:click="selectAllData"
                                            type="button"
                                            class="px-3 py-1.5 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 font-medium"
                                        >
                                            Pilih Semua {{ $totalFiltered }} Data
                                        </button>
                                    @endif
                                </div>
                                <div class="flex gap-2 flex-wrap">
                                    <button 
                                        wire:click="clearSelection"
                                        type="button"
                                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600"
                                    >
                                        Batalkan Pilihan
                                    </button>
                                    <button 
                                        wire:click="bulkActivateAccounts" 
                                        wire:confirm="Yakin ingin mengaktifkan akun untuk {{ count($selected) }} data yang dipilih?"
                                        type="button"
                                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
                                    >
                                        ✓ Aktifkan Akun
                                    </button>
                                    <button 
                                        wire:click="bulkDeactivateAccounts" 
                                        wire:confirm="Yakin ingin menonaktifkan akun untuk {{ count($selected) }} data yang dipilih?"
                                        type="button"
                                        class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700"
                                    >
                                        ✗ Nonaktifkan Akun
                                    </button>
                                    <button 
                                        wire:click="bulkDelete" 
                                        wire:confirm="Yakin ingin menghapus {{ count($selected) }} data yang dipilih?"
                                        type="button"
                                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                                    >
                                        Hapus Data Terpilih
                                    </button>
                                </div>
                            </div>
                        @endif

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left">
                                            <div class="flex items-center gap-2">
                                                <input 
                                                    type="checkbox" 
                                                    wire:click="toggleSelectAll"
                                                    @if($selectAll) checked @endif
                                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                                                    title="Pilih semua di halaman ini"
                                                >
                                                <span class="text-xs text-gray-500" title="Klik checkbox untuk memilih semua di halaman ini">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Peserta</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sekolah</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jurusan</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Akun</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gelombang</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tahun</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelulusan</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($peserta as $p)
                                        <tr class="{{ in_array($p->id, $selected) ? 'bg-blue-50' : '' }}" wire:key="peserta-{{ $p->id }}">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input 
                                                    type="checkbox" 
                                                    wire:model="selected" 
                                                    value="{{ $p->id }}"
                                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                                >
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $p->no_peserta }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $p->nama }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $p->sekolah_asal }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $p->jurusan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($p->user_id && $p->user)
                                                    @if($p->user->is_active)
                                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                                            ✓ Aktif
                                                        </span>
                                                    @else
                                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                                            ✗ Non-Aktif
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                                        - Belum Ada Akun
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $p->gelombang }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $p->tahun }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs rounded-full {{ $p->kelulusan === 'lulus' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ ucfirst($p->kelulusan) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex gap-2">
                                                    <a href="{{ route('admin.peserta.edit', $p) }}" 
                                                       class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded-lg transition duration-200 inline-flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        Edit
                                                    </a>
                                                    
                                                    @if($p->user_id && $p->user)
                                                        <button 
                                                            wire:click="toggleAccountStatus({{ $p->id }})" 
                                                            class="px-3 py-1.5 {{ $p->user->is_active ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' }} text-white text-sm rounded-lg transition duration-200 inline-flex items-center gap-1"
                                                            title="{{ $p->user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                            @if($p->user->is_active)
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                                </svg>
                                                                Nonaktifkan
                                                            @else
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                </svg>
                                                                Aktifkan
                                                            @endif
                                                        </button>
                                                    @elseif(!$p->user_id)
                                                        <button 
                                                            wire:click="createUserAccount({{ $p->id }})" 
                                                            class="px-3 py-1.5 bg-purple-500 hover:bg-purple-600 text-white text-sm rounded-lg transition duration-200 inline-flex items-center gap-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                                            </svg>
                                                            Buat Akun
                                                        </button>
                                                    @endif
                                                    
                                                    <button 
                                                        wire:click="delete({{ $p->id }})" 
                                                        wire:confirm="Yakin hapus data ini?" 
                                                        class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-sm rounded-lg transition duration-200 inline-flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="px-6 py-4 text-center text-gray-500">Tidak ada data peserta.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $peserta->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-layout>
</div>
