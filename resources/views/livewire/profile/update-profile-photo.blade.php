<div>
    @if(session('message'))
        <div class="p-4 bg-green-100 text-green-800 rounded-lg mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="space-y-4">
        @if(auth()->user()->profile_photo)
            <div class="flex items-center gap-4">
                <img src="{{ Storage::url(auth()->user()->profile_photo) }}" alt="Profile" class="w-24 h-24 rounded-full object-cover">
                <button wire:click="deletePhoto" wire:confirm="Yakin hapus foto profil?" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Hapus Foto
                </button>
            </div>
        @else
            <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center">
                <span class="text-gray-400 text-2xl">{{ auth()->user()->initials() }}</span>
            </div>
        @endif

        <form wire:submit="updatePhoto">
            <div>
                <label class="block text-sm font-medium mb-1">Upload Foto Baru</label>
                <input type="file" wire:model="photo" accept="image/*" class="w-full px-4 py-2 border rounded-lg" />
                @error('photo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div wire:loading wire:target="photo" class="text-sm text-blue-600 mt-2">
                Mengupload...
            </div>

            @if($photo)
                <div class="mt-4">
                    <p class="text-sm text-gray-600 mb-2">Preview:</p>
                    <img src="{{ $photo->temporaryUrl() }}" class="w-24 h-24 rounded-full object-cover">
                </div>
            @endif

            <button type="submit" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Update Foto
            </button>
        </form>
    </div>
</div>
