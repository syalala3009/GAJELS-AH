<?php

namespace App\Livewire\Admin;

use App\Models\FlowKelulusanStep;
use App\Models\Peserta;
use App\Models\Setting;
use Livewire\Component;
use Livewire\Attributes\On;

class Dashboard extends Component
{
    public $tahun;
    public $gelombang;
    public $years = [];
    public $tahunAjaran;
    
    public function mount()
    {
        $this->years = Peserta::selectRaw('DISTINCT tahun')->orderBy('tahun', 'desc')->pluck('tahun')->toArray();
        $this->tahun = $this->years[0] ?? date('Y');
        $this->tahunAjaran = Setting::get('tahun_ajaran', '2025/2026');
    }

    public function updateTahunAjaran()
    {
        $this->validate([
            'tahunAjaran' => 'required|regex:/^\d{4}\/\d{4}$/',
        ], [
            'tahunAjaran.required' => 'Tahun ajaran harus diisi',
            'tahunAjaran.regex' => 'Format tahun ajaran harus YYYY/YYYY (contoh: 2025/2026)',
        ]);

        Setting::set('tahun_ajaran', $this->tahunAjaran);
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Tahun ajaran berhasil diubah!'
        ]);
    }

    public function updatedTahun()
    {
        $this->dispatch('chartUpdated');
    }

    public function updatedGelombang()
    {
        $this->dispatch('chartUpdated');
    }

    public function render()
    {
        $query = Peserta::query();
        
        if ($this->tahun) {
            $query->where('tahun', $this->tahun);
        }
        
        if ($this->gelombang) {
            $query->where('gelombang', $this->gelombang);
        }

        $totalPeserta = $query->count();
        $totalLulus = (clone $query)->where('kelulusan', 'lulus')->count();
        $totalTidakLulus = (clone $query)->where('kelulusan', 'tidak_lulus')->count();
        $persentaseLulus = $totalPeserta > 0 ? round(($totalLulus / $totalPeserta) * 100, 1) : 0;
        $totalFlowKelulusan = FlowKelulusanStep::count();
        $flowKelulusanAktif = FlowKelulusanStep::where('is_active', true)->count();
        
        // Data per gelombang
        $pesertaPerGelombang = Peserta::selectRaw('gelombang, COUNT(*) as total')
            ->when($this->tahun, fn($q) => $q->where('tahun', $this->tahun))
            ->groupBy('gelombang')
            ->orderBy('gelombang')
            ->get();

        // Data per jurusan (top 5)
        $pesertaPerJurusan = Peserta::selectRaw('jurusan, COUNT(*) as total')
            ->when($this->tahun, fn($q) => $q->where('tahun', $this->tahun))
            ->when($this->gelombang, fn($q) => $q->where('gelombang', $this->gelombang))
            ->groupBy('jurusan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Data kelulusan per gelombang untuk chart
        $kelulusanPerGelombang = Peserta::selectRaw('gelombang, kelulusan, COUNT(*) as total')
            ->when($this->tahun, fn($q) => $q->where('tahun', $this->tahun))
            ->groupBy('gelombang', 'kelulusan')
            ->orderBy('gelombang')
            ->get()
            ->groupBy('gelombang');

        // Tren pendaftaran per bulan
        $trenPerBulan = Peserta::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->when($this->tahun, fn($q) => $q->whereYear('created_at', $this->tahun))
            ->when($this->gelombang, fn($q) => $q->where('gelombang', $this->gelombang))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // Peserta terbaru
        $pesertaTerbaru = Peserta::query()
            ->when($this->tahun, fn($q) => $q->where('tahun', $this->tahun))
            ->when($this->gelombang, fn($q) => $q->where('gelombang', $this->gelombang))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('livewire.admin.dashboard', [
            'totalPeserta' => $totalPeserta,
            'totalLulus' => $totalLulus,
            'totalTidakLulus' => $totalTidakLulus,
            'persentaseLulus' => $persentaseLulus,
            'totalFlowKelulusan' => $totalFlowKelulusan,
            'flowKelulusanAktif' => $flowKelulusanAktif,
            'pesertaPerGelombang' => $pesertaPerGelombang,
            'pesertaPerJurusan' => $pesertaPerJurusan,
            'kelulusanPerGelombang' => $kelulusanPerGelombang,
            'trenPerBulan' => $trenPerBulan,
            'pesertaTerbaru' => $pesertaTerbaru,
        ]);
    }
}
