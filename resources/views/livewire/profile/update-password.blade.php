<div>
    @if(session('message'))
        <div class="p-4 bg-green-100 text-green-800 rounded-lg mb-4">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit="updatePassword" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Password Lama</label>
            <input type="password" wire:model="current_password" placeholder="Masukkan password lama" class="w-full px-4 py-2 border rounded-lg" required />
            @error('current_password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-1">Password Baru</label>
            <input type="password" wire:model="password" placeholder="Masukkan password baru" class="w-full px-4 py-2 border rounded-lg" required />
            @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password Baru</label>
            <input type="password" wire:model="password_confirmation" placeholder="Ulangi password baru" class="w-full px-4 py-2 border rounded-lg" required />
        </div>
        
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Update Password
        </button>
    </form>
</div>
