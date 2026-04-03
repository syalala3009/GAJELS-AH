<?php

namespace App\Livewire\Admin\Peserta;

use App\Models\Peserta;
use App\Services\UserGenerationService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $tahun = '';
    public $gelombang = '';
    public $jurusan = '';
    public $selected = [];
    public $selectAll = false;
    public $perPage = 10;
    
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTahun()
    {
        $this->resetPage();
    }

    public function updatingGelombang()
    {
        $this->resetPage();
    }

    public function updatingJurusan()
    {
        $this->resetPage();
    }

    public function clearSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
        $this->reset(['selected', 'selectAll']);
    }

    public function toggleSelectAll()
    {
        $currentPageIds = $this->getPesertaQuery()->paginate($this->perPage)->pluck('id')->toArray();
        
        if ($this->selectAll) {
            // Deselect all on current page
            $this->selected = array_diff($this->selected, $currentPageIds);
            $this->selectAll = false;
        } else {
            // Select all on current page
            $this->selected = array_unique(array_merge($this->selected, $currentPageIds));
            $this->selectAll = true;
        }
    }

    public function selectAllData()
    {
        // Select ALL data from database (not just current page)
        $allIds = $this->getPesertaQuery()->pluck('id')->toArray();
        $this->selected = $allIds;
        $this->selectAll = true;
        
        session()->flash('message', 'Berhasil memilih semua ' . count($allIds) . ' data.');
    }

    public function delete($id)
    {
        Peserta::findOrFail($id)->delete();
        session()->flash('message', 'Data peserta berhasil dihapus.');
        $this->selected = array_diff($this->selected, [$id]);
    }

    public function bulkDelete()
    {
        if (empty($this->selected)) {
            session()->flash('error', 'Tidak ada data yang dipilih.');
            return;
        }

        $count = count($this->selected);
        Peserta::whereIn('id', $this->selected)->delete();
        
        $this->selected = [];
        $this->selectAll = false;
        
        session()->flash('message', "{$count} data peserta berhasil dihapus.");
    }

    public function createUserAccount($pesertaId)
    {
        $peserta = Peserta::findOrFail($pesertaId);
        
        if ($peserta->user_id) {
            session()->flash('error', 'Akun sudah dibuat sebelumnya.');
            return;
        }

        if (!$peserta->tanggal_lahir) {
            session()->flash('error', 'Tidak dapat membuat akun: tanggal lahir belum diisi.');
            return;
        }

        $service = new UserGenerationService();
        $user = $service->generateForPeserta($peserta);

        if ($user) {
            $peserta->update(['user_id' => $user->id]);
            session()->flash('message', 'Akun berhasil dibuat untuk ' . $peserta->nama);
        } else {
            session()->flash('error', 'Gagal membuat akun. Silakan coba lagi.');
        }
    }

    public function bulkCreateUserAccounts()
    {
        try {
            \Log::info('bulkCreateUserAccounts method called');
            
            $pesertas = Peserta::whereNull('user_id')
                              ->whereNotNull('tanggal_lahir')
                              ->get();

            \Log::info('Found pesertas: ' . $pesertas->count());

            if ($pesertas->isEmpty()) {
                $this->dispatch('notify', ['message' => 'Tidak ada peserta yang perlu dibuatkan akun.', 'type' => 'error']);
                return;
            }

            $service = new UserGenerationService();
            $results = $service->bulkGenerate($pesertas);

            \Log::info('Bulk generate results: ', $results);

            $message = sprintf(
                'Proses selesai: %d akun berhasil dibuat, %d gagal, %d dilewati',
                $results['success'],
                $results['failed'],
                $results['skipped']
            );

            if ($results['success'] > 0) {
                $this->dispatch('notify', ['message' => $message, 'type' => 'success']);
            } else {
                $this->dispatch('notify', ['message' => $message, 'type' => 'error']);
            }
        } catch (\Exception $e) {
            \Log::error('Error in bulkCreateUserAccounts: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            $this->dispatch('notify', ['message' => 'Terjadi kesalahan: ' . $e->getMessage(), 'type' => 'error']);
        }
    }

    public function exportAkunSiswa()
    {
        $pesertas = Peserta::with('user')
                          ->whereNotNull('user_id')
                          ->whereNotNull('tanggal_lahir')
                          ->get();

        if ($pesertas->isEmpty()) {
            session()->flash('error', 'Tidak ada data akun siswa untuk di-export.');
            return;
        }

        $filename = 'akun_siswa_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pesertas) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8 support
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, ['No', 'Nama Lengkap', 'No Peserta', 'Username (Login)', 'Password', 'Tanggal Lahir', 'Sekolah Asal', 'Jurusan']);
            
            // Data
            $no = 1;
            foreach ($pesertas as $peserta) {
                fputcsv($file, [
                    $no++,
                    $peserta->nama,
                    $peserta->no_peserta,
                    $peserta->no_peserta, // Username = no_peserta
                    date('dmY', strtotime($peserta->tanggal_lahir)), // Password = DDMMYYYY
                    date('d/m/Y', strtotime($peserta->tanggal_lahir)),
                    $peserta->sekolah_asal,
                    $peserta->jurusan,
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportAkunSiswaPDF()
    {
        $pesertas = Peserta::with('user')
                          ->whereNotNull('user_id')
                          ->whereNotNull('tanggal_lahir')
                          ->orderBy('gelombang')
                          ->orderBy('no_peserta')
                          ->get();

        if ($pesertas->isEmpty()) {
            session()->flash('error', 'Tidak ada data akun siswa untuk di-export.');
            return;
        }

        $pdf = \PDF::loadView('exports.akun-siswa-pdf', [
            'pesertas' => $pesertas,
            'tanggal_export' => now()->format('d F Y'),
        ]);

        $filename = 'akun_siswa_' . date('Y-m-d_His') . '.pdf';
        
        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }

    public function toggleAccountStatus($pesertaId)
    {
        $peserta = Peserta::findOrFail($pesertaId);
        
        if (!$peserta->user) {
            session()->flash('error', 'Peserta ini belum memiliki akun.');
            return;
        }

        $user = $peserta->user;
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        session()->flash('message', "Akun {$peserta->nama} berhasil {$status}.");
    }

    public function bulkActivateAccounts()
    {
        if (empty($this->selected)) {
            session()->flash('error', 'Tidak ada data yang dipilih.');
            return;
        }

        $pesertas = Peserta::whereIn('id', $this->selected)
                          ->whereNotNull('user_id')
                          ->with('user')
                          ->get();

        if ($pesertas->isEmpty()) {
            session()->flash('error', 'Tidak ada peserta dengan akun yang dipilih.');
            return;
        }

        $count = 0;
        foreach ($pesertas as $peserta) {
            if ($peserta->user && !$peserta->user->is_active) {
                $peserta->user->update(['is_active' => true]);
                $count++;
            }
        }

        $this->clearSelection();
        
        if ($count > 0) {
            session()->flash('message', "{$count} akun berhasil diaktifkan.");
        } else {
            session()->flash('error', 'Semua akun yang dipilih sudah aktif.');
        }
    }

    public function bulkDeactivateAccounts()
    {
        if (empty($this->selected)) {
            session()->flash('error', 'Tidak ada data yang dipilih.');
            return;
        }

        $pesertas = Peserta::whereIn('id', $this->selected)
                          ->whereNotNull('user_id')
                          ->with('user')
                          ->get();

        if ($pesertas->isEmpty()) {
            session()->flash('error', 'Tidak ada peserta dengan akun yang dipilih.');
            return;
        }

        $count = 0;
        foreach ($pesertas as $peserta) {
            if ($peserta->user && $peserta->user->is_active) {
                $peserta->user->update(['is_active' => false]);
                $count++;
            }
        }

        $this->clearSelection();
        
        if ($count > 0) {
            session()->flash('message', "{$count} akun berhasil dinonaktifkan.");
        } else {
            session()->flash('error', 'Semua akun yang dipilih sudah non-aktif.');
        }
    }

    private function getPesertaQuery()
    {
        $query = Peserta::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('nama', 'like', '%'.$this->search.'%')
                  ->orWhere('no_peserta', 'like', '%'.$this->search.'%')
                  ->orWhere('sekolah_asal', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->tahun) {
            $query->where('tahun', $this->tahun);
        }

        if ($this->gelombang) {
            $query->where('gelombang', $this->gelombang);
        }

        if ($this->jurusan) {
            $query->where('jurusan', 'like', '%'.$this->jurusan.'%');
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function mount()
    {
        // Clear any validation errors from session
        session()->forget('errors');
    }

    public function render()
    {
        $peserta = $this->getPesertaQuery()->with('user')->paginate($this->perPage);
        $years = Peserta::selectRaw('DISTINCT tahun')->orderBy('tahun', 'desc')->pluck('tahun');
        $totalFiltered = $this->getPesertaQuery()->count();

        return view('livewire.admin.peserta.index', [
            'peserta' => $peserta,
            'years' => $years,
            'totalFiltered' => $totalFiltered,
        ]);
    }
}
