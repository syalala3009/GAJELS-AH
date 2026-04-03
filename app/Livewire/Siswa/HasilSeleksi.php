<?php

namespace App\Livewire\Siswa;

use Livewire\Component;
use App\Models\FlowKelulusanStep;
use App\Models\Peserta;
use App\Models\Surat;

class HasilSeleksi extends Component
{
    public $peserta;
    public $surat;
    public $showPrint = false;
    public $flowSteps = [];

    public function mount()
    {
        // Ambil data peserta berdasarkan user yang login
        $this->peserta = Peserta::where('user_id', auth()->id())->first();
        
        // Logging untuk debug
        logger()->info('HasilSeleksi - Peserta found:', ['peserta' => $this->peserta ? $this->peserta->toArray() : null]);
        
        // Ambil data surat berdasarkan nomor_surat peserta (lebih akurat)
        if ($this->peserta && $this->peserta->nomor_surat) {
            $this->surat = Surat::where('nomor_surat', $this->peserta->nomor_surat)->first();
            logger()->info('HasilSeleksi - Surat by nomor_surat:', ['nomor' => $this->peserta->nomor_surat, 'surat' => $this->surat ? $this->surat->toArray() : null]);
        }
        
        // Fallback: cari berdasarkan gelombang dan tahun jika tidak ada nomor_surat
        if ($this->peserta && !$this->surat) {
            $this->surat = Surat::where('gelombang', $this->peserta->gelombang)
                                ->where('tahun', $this->peserta->tahun)
                                ->first();
            logger()->info('HasilSeleksi - Surat fallback by gelombang/tahun:', ['surat' => $this->surat ? $this->surat->toArray() : null]);
        }

        if ($this->peserta && $this->peserta->kelulusan === 'lulus') {
            $this->flowSteps = FlowKelulusanStep::where('is_active', true)
                ->visible()
                ->where(function ($query) {
                    $query->whereNull('jenis')
                        ->orWhere('jenis', FlowKelulusanStep::JENIS_STEP);
                })
                ->orderBy('urutan')
                ->orderBy('id')
                ->get();
        }
    }

    public function print()
    {
        $this->showPrint = true;
    }

    public function render()
    {
        return view('livewire.siswa.hasil-seleksi')
            ->layout('layouts.siswa');
    }
}
