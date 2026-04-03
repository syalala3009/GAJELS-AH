<?php

namespace App\Livewire\Admin\ManageAdmin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingDeletion = false;
    public $adminToDelete = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($adminId)
    {
        $this->adminToDelete = $adminId;
        $this->confirmingDeletion = true;
    }

    public function deleteAdmin()
    {
        $admin = User::findOrFail($this->adminToDelete);
        
        // Prevent deleting yourself
        if ($admin->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            $this->confirmingDeletion = false;
            return;
        }

        $admin->delete();
        
        session()->flash('success', 'Admin berhasil dihapus.');
        $this->confirmingDeletion = false;
        $this->adminToDelete = null;
    }

    public function render()
    {
        $admins = User::where('role', 'admin')
            ->where('name', '!=', 'SuperAdmin')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.manage-admin.index', [
            'admins' => $admins
        ]);
    }
}
