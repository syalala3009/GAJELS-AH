<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateProfilePhoto extends Component
{
    use WithFileUploads;

    public $photo;

    public function updatePhoto()
    {
        $this->validate([
            'photo' => 'required|image|max:2048',
        ]);

        $user = auth()->user();
        
        if ($user->profile_photo && \Storage::disk('public')->exists($user->profile_photo)) {
            \Storage::disk('public')->delete($user->profile_photo);
        }

        $path = $this->photo->store('profile-photos', 'public');
        $user->update(['profile_photo' => $path]);

        session()->flash('message', 'Foto profil berhasil diupdate.');
        $this->reset('photo');
    }

    public function deletePhoto()
    {
        $user = auth()->user();
        
        if ($user->profile_photo && \Storage::disk('public')->exists($user->profile_photo)) {
            \Storage::disk('public')->delete($user->profile_photo);
        }

        $user->update(['profile_photo' => null]);
        session()->flash('message', 'Foto profil berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.profile.update-profile-photo');
    }
}
