<?php

namespace App\Livewire\Admin\Peserta;

use App\Models\Peserta;
use App\Models\Surat;
use App\Services\UserGenerationService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class Import extends Component
{
    use WithFileUploads;

    public $gelombang = 1;
    public $tahun;
    public $nomor_surat;
    public $tanggal_surat;
    public $daerah;
    public $header_surat;
    public $footer_surat;
    public $file;
    public $preview = [];
    public $showPreview = false;

    public function mount()
    {
        $this->tahun = date('Y');
        $this->tanggal_surat = date('Y-m-d');
    }

    public function updatedFile()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,csv,xls|max:10240',
        ]);

        try {
            $data = Excel::toArray([], $this->file)[0];
            
            if (empty($data)) {
                session()->flash('error', 'File kosong atau tidak valid.');
                return;
            }

            $headers = array_map('strtolower', array_map('trim', $data[0]));
            $requiredHeaders = ['nama', 'no_peserta', 'sekolah_asal', 'jurusan', 'kelulusan'];
            
            foreach ($requiredHeaders as $required) {
                if (!in_array($required, $headers)) {
                    session()->flash('error', "Kolom '$required' tidak ditemukan di file.");
                    return;
                }
            }

            $this->preview = array_slice($data, 1, 10);
            $this->showPreview = true;
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error membaca file: ' . $e->getMessage());
        }
    }

    public function import()
    {
        $this->validate([
            'gelombang' => 'required|integer|min:1|max:4',
            'tahun' => 'required|integer',
            'nomor_surat' => 'required|max:60',
            'tanggal_surat' => 'required|date',
            'daerah' => 'required|max:100',
            'file' => 'required',
        ]);

        try {
            $surat = Surat::create([
                'gelombang' => $this->gelombang,
                'tahun' => $this->tahun,
                'nomor_surat' => $this->nomor_surat,
                'tanggal_surat' => $this->tanggal_surat,
                'daerah' => $this->daerah,
                'header_surat' => $this->header_surat,
                'footer_surat' => $this->footer_surat,
            ]);

            $data = Excel::toArray([], $this->file)[0];
            $headers = array_map('strtolower', array_map('trim', $data[0]));
            $imported = 0;
            $errors = [];
            $importedPesertas = collect();

            foreach (array_slice($data, 1) as $index => $row) {
                $rowData = array_combine($headers, $row);
                
                try {
                    // Convert interview from number to text if needed
                    $interview = $rowData['interview'] ?? '';
                    if (is_numeric($interview)) {
                        $nilai = (int) $interview;
                        if ($nilai >= 85) {
                            $interview = 'Sangat Baik';
                        } elseif ($nilai >= 75) {
                            $interview = 'Baik';
                        } elseif ($nilai >= 65) {
                            $interview = 'Cukup Baik';
                        } elseif ($nilai >= 55) {
                            $interview = 'Kurang Baik';
                        } else {
                            $interview = 'Perlu Perbaikan';
                        }
                    }
                    
                    $peserta = Peserta::create([
                        'nama' => $rowData['nama'] ?? '',
                        'no_peserta' => $rowData['no_peserta'] ?? '',
                        'sekolah_asal' => $rowData['sekolah_asal'] ?? '',
                        'jurusan' => $rowData['jurusan'] ?? '',
                        'pengetahuan_umum' => $rowData['pengetahuan_umum'] ?? 0,
                        'pengetahuan_komputer' => $rowData['pengetahuan_komputer'] ?? 0,
                        'tes_logika' => $rowData['tes_logika'] ?? 0,
                        'tes_gambar' => $rowData['tes_gambar'] ?? 0,
                        'interview' => $interview,
                        'kelulusan' => $rowData['kelulusan'] ?? 'tidak_lulus',
                        'nis' => $rowData['nis'] ?? null,
                        'tempat_lahir' => $rowData['tempat_lahir'] ?? null,
                        'provinsi' => $rowData['provinsi'] ?? null,
                        'kota_kabupaten' => $rowData['kota_kabupaten'] ?? null,
                        'tanggal_lahir' => $rowData['tanggal_lahir'] ?? null,
                        'nomor_surat' => $this->nomor_surat,
                        'gelombang' => $this->gelombang,
                        'tahun' => $this->tahun,
                    ]);
                    $imported++;
                    $importedPesertas->push($peserta);
                } catch (\Exception $e) {
                    $errors[] = "Baris " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            // Auto-generate user accounts for imported peserta
            $userService = new UserGenerationService();
            $userResults = $userService->bulkGenerate($importedPesertas);

            $message = sprintf(
                "Berhasil import %d peserta. Akun dibuat: %d berhasil, %d gagal (tanpa tanggal lahir), %d dilewati.",
                $imported,
                $userResults['success'],
                $userResults['failed'],
                $userResults['skipped']
            );

            session()->flash('message', $message);
            if (!empty($errors)) {
                session()->flash('import_errors', $errors);
            }
            
            return redirect()->route('admin.peserta.index');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error saat import: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.peserta.import');
    }
}
