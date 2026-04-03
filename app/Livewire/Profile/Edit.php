<?php

namespace App\Livewire\Profile;

use Livewire\Component;

class Edit extends Component
{
    public $name;
    public $email;

    public function mount()
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.auth()->id(),
        ]);

        auth()->user()->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        session()->flash('message', 'Profil berhasil diupdate.');
    }

    public function render()
    {
        $layout = auth()->user()->role === 'siswa' 
            ? 'layouts.siswa' 
            : 'components.admin-layout';
            
        return view('livewire.profile.edit')->layout($layout);
    }
}
