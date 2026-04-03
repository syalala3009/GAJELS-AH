<div>
    <flux:card>
        <flux:heading size="lg">Foto Profil</flux:heading>
        
        @if(session('message'))
            <flux:banner variant="success" class="mt-4">{{ session('message') }}</flux:banner>
        @endif

        <div class="mt-4 space-y-4">
            @if(auth()->user()->profile_photo)
                <div class="flex items-center gap-4">
                    <img src="{{ Storage::url(auth()->user()->profile_photo) }}" alt="Profile" class="w-24 h-24 rounded-full object-cover">
                    <flux:button wire:click="deletePhoto" wire:confirm="Yakin hapus foto profil?" variant="danger" size="sm">Hapus Foto</flux:button>
                </div>
            @else
                <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center">
                    <flux:icon.user class="size-12 text-gray-400" />
                </div>
            @endif

            <form wire:submit="updatePhoto">
                <flux:field>
                    <flux:label>Upload Foto Baru</flux:label>
                    <input type="file" wire:model="photo" accept="image/*" class="mt-1" />
                    @error('photo') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <div wire:loading wire:target="photo" class="text-sm text-blue-600 mt-2">
                    Mengupload...
                </div>

                @if($photo)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600 mb-2">Preview:</p>
                        <img src="{{ $photo->temporaryUrl() }}" class="w-24 h-24 rounded-full object-cover">
                    </div>
                @endif

                <flux:button type="submit" class="mt-4">Update Foto</flux:button>
            </form>
        </div>
    </flux:card>
</div>
