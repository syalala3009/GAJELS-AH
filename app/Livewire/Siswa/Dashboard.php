<?php

namespace App\Livewire\Siswa;

use App\Models\FlowKelulusanStep;
use App\Models\Peserta;
use Livewire\Component;

class Dashboard extends Component
{
    public $peserta;

    public function mount()
    {
        // Ambil data peserta berdasarkan user yang login
        $this->peserta = Peserta::where('user_id', auth()->id())->first();
    }

    public function render()
    {
        $flowSteps = collect();
        $announcements = collect();

        if ($this->peserta && $this->peserta->kelulusan === 'lulus') {
            try {
                $baseQuery = FlowKelulusanStep::where('is_active', true)
                    ->visible();

                $flowSteps = (clone $baseQuery)
                    ->where(function ($query) {
                        $query->whereNull('jenis')
                            ->orWhere('jenis', FlowKelulusanStep::JENIS_STEP);
                    })
                    ->orderBy('urutan')
                    ->orderBy('id')
                    ->get();

                $announcements = (clone $baseQuery)
                    ->whereIn('jenis', [
                        FlowKelulusanStep::JENIS_INFORMASI,
                        FlowKelulusanStep::JENIS_ALERT,
                        FlowKelulusanStep::JENIS_NOTIFIKASI,
                    ])
                    ->orderByRaw('CASE WHEN tanggal_kegiatan IS NULL THEN 1 ELSE 0 END')
                    ->orderBy('tanggal_kegiatan')
                    ->orderBy('urutan')
                    ->orderBy('id')
                    ->get();
            } catch (\Exception $e) {
                // If table doesn't exist or query fails, return empty collections
                \Log::warning('FlowKelulusanStep query failed: ' . $e->getMessage());
            }
        }

        return view('livewire.siswa.dashboard', [
            'flowSteps' => $flowSteps,
            'announcements' => $announcements,
        ])
            ->layout('layouts.siswa');
    }
}
