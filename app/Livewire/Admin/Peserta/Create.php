<?php

namespace App\Livewire\Admin\Peserta;

use App\Helpers\PesertaHelper;
use App\Models\Peserta;
use App\Models\User;
use App\Services\UserGenerationService;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    public $nama, $no_peserta, $sekolah_asal, $jurusan;
    public $pengetahuan_umum = 0, $pengetahuan_komputer = 0;
    public $tes_logika = 0, $tes_gambar = 0, $interview = 0;
    public $kelulusan = 'tidak_lulus';
    public $nis, $provinsi, $kota_kabupaten, $tempat_lahir, $tanggal_lahir, $nomor_surat;
    public $gelombang = 1, $tahun;
    public $is_active = true;
    
    // For manual input of 3-digit number
    public $three_digit_number = '';
    
    public $provinces = [];
    public $regencies = [];

    protected UserGenerationService $userGenerationService;

    public function boot(UserGenerationService $userGenerationService)
    {
        $this->userGenerationService = $userGenerationService;
    }

    public function mount()
    {
        $this->tahun = date('Y');
        $this->loadProvinces();
        // Don't auto-generate, wait for user input
    }

    public function loadProvinces()
    {
        try {
            $response = file_get_contents('https://wilayah.id/api/provinces.json');
            $data = json_decode($response, true);
            $this->provinces = $data['data'] ?? [];
        } catch (\Exception $e) {
            $this->provinces = [];
        }
    }

    public function updatedProvinsi($value)
    {
        $this->regencies = [];
        $this->kota_kabupaten = '';
        
        if ($value) {
            try {
                $response = file_get_contents("https://wilayah.id/api/regencies/{$value}.json");
                $data = json_decode($response, true);
                $this->regencies = $data['data'] ?? [];
            } catch (\Exception $e) {
                $this->regencies = [];
            }
        }
    }

    public function updatedThreeDigitNumber($value)
    {
        $this->generateNomorPeserta();
    }

    public function updatedGelombang()
    {
        $this->generateNomorPeserta();
    }

    public function updatedTahun()
    {
        $this->generateNomorPeserta();
    }

    public function generateNomorPeserta()
    {
        // Only generate if 3-digit number is provided
        if (!empty($this->three_digit_number) && strlen($this->three_digit_number) === 3) {
            // Format: 031/SPMB/2/2026
            $this->no_peserta = sprintf('%s/SPMB/%d/%d', $this->three_digit_number, $this->gelombang, $this->tahun);
        } else {
            $this->no_peserta = '';
        }
    }

    public function save()
    {
        $this->validate([
            'three_digit_number' => 'required|digits:3',
            'nama' => 'required|max:100',
            'no_peserta' => 'required|max:30|unique:peserta,no_peserta',
            'sekolah_asal' => 'required|max:100',
            'jurusan' => 'required|max:100',
            'tempat_lahir' => 'nullable|max:100',
            'tanggal_lahir' => 'required|date',
            'gelombang' => 'required|integer|min:1|max:4',
            'tahun' => 'required|integer',
        ]);

        // Validate email uniqueness
        $email = PesertaHelper::generateEmail($this->no_peserta);
        if (User::where('email', $email)->exists()) {
            $this->addError('three_digit_number', 'Kombinasi 3 digit, gelombang, dan tahun ini sudah digunakan. Silakan gunakan 3 digit lain.');
            return;
        }

        // Create Peserta first (without user_id)
        $peserta = Peserta::create([
            'nama' => $this->nama,
            'no_peserta' => $this->no_peserta,
            'sekolah_asal' => $this->sekolah_asal,
            'jurusan' => $this->jurusan,
            'pengetahuan_umum' => $this->pengetahuan_umum,
            'pengetahuan_komputer' => $this->pengetahuan_komputer,
            'tes_logika' => $this->tes_logika,
            'tes_gambar' => $this->tes_gambar,
            'interview' => $this->interview,
            'kelulusan' => $this->kelulusan,
            'nis' => $this->nis,
            'provinsi' => $this->provinsi,
            'kota_kabupaten' => $this->kota_kabupaten,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir,
            'nomor_surat' => $this->nomor_surat,
            'gelombang' => $this->gelombang,
            'tahun' => $this->tahun,
        ]);

        // Generate user account using service
        $user = $this->userGenerationService->generateForPeserta($peserta, $this->is_active);

        if ($user) {
            // Link user to peserta
            $peserta->update(['user_id' => $user->id]);
            
            $password = PesertaHelper::generatePassword(\Carbon\Carbon::parse($this->tanggal_lahir));
            
            session()->flash('message', "Data peserta dan akun siswa berhasil ditambahkan. Email: {$email}, Password: {$password}");
        } else {
            session()->flash('message', 'Data peserta berhasil ditambahkan, tetapi gagal membuat akun siswa.');
        }

        return redirect()->route('admin.peserta.index');
    }

    public function render()
    {
        return view('livewire.admin.peserta.create');
    }
}
