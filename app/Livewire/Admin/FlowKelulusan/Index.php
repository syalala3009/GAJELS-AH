<?php

namespace App\Livewire\Admin\FlowKelulusan;

use App\Models\FlowKelulusanStep;
use Livewire\Component;

class Index extends Component
{
    public function delete(int $id): void
    {
        FlowKelulusanStep::findOrFail($id)->delete();
        session()->flash('message', 'Flow lulus SBM berhasil dihapus.');
    }

    public function toggleActive(int $id): void
    {
        $step = FlowKelulusanStep::findOrFail($id);
        $step->update(['is_active' => ! $step->is_active]);
        session()->flash('message', 'Status flow lulus SBM berhasil diperbarui.');
    }

    public function render()
    {
        $steps = FlowKelulusanStep::orderBy('urutan')->orderBy('id')->get();
        
        $aktifCount = $steps->where('is_active', true)->count();
        $stepCount = $steps->filter(fn ($item) => ($item->jenis ?? 'step') === 'step')->count();
        $announcementCount = $steps->filter(fn ($item) => in_array(($item->jenis ?? 'step'), ['informasi', 'alert', 'notifikasi']))->count();
        $scheduledCount = $steps->filter(fn ($item) => $item->tanggal_mulai || $item->tanggal_berakhir || $item->tanggal_kegiatan)->count();

        return view('livewire.admin.flow-kelulusan.index', [
            'steps' => $steps,
            'aktifCount' => $aktifCount,
            'stepCount' => $stepCount,
            'announcementCount' => $announcementCount,
            'scheduledCount' => $scheduledCount,
        ])->layout('layouts.app');
    }
}
