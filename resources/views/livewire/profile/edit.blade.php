<div class="max-w-4xl mx-auto py-6">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ auth()->user()->role === 'siswa' ? 'Profil Saya' : 'Edit Profil' }}</h1>
            <p class="text-gray-600 mt-1">{{ auth()->user()->role === 'siswa' ? 'Informasi profil Anda' : 'Update informasi profil Anda' }}</p>
        </div>

        @if(session('message'))
            <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            @if(auth()->user()->role === 'siswa')
                <!-- Read-only view for siswa -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Nama</label>
                        <input type="text" value="{{ $name }}" class="w-full px-4 py-2 border rounded-lg bg-gray-100 text-gray-600" disabled readonly />
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Username</label>
                        <input type="text" value="{{ $email }}" class="w-full px-4 py-2 border rounded-lg bg-gray-100 text-gray-600" disabled readonly />
                    </div>
                    
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-blue-800">
                            <strong>Info:</strong> Profil siswa tidak dapat diubah. Jika ada kesalahan data, silakan hubungi admin.
                        </p>
                    </div>
                </div>
            @else
                <!-- Editable form for admin -->
                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text" wire:model="name" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2 border rounded-lg" required />
                        @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" wire:model="email" placeholder="email@example.com" class="w-full px-4 py-2 border rounded-lg" required />
                        @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </form>
            @endif
        </div>

        @if(auth()->user()->role !== 'siswa')
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold mb-4">Foto Profil</h2>
                <livewire:profile.update-profile-photo />
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold mb-4">Ganti Password</h2>
                <livewire:profile.update-password />
            </div>
        @endif
    </div>
</div>

