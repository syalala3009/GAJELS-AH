<?php

namespace App\Livewire\Admin\Peserta;

use App\Models\Peserta;
use Livewire\Component;

class Edit extends Component
{
    public Peserta $peserta;
    public $nama, $no_peserta, $sekolah_asal, $jurusan;
    public $pengetahuan_umum, $pengetahuan_komputer;
    public $tes_logika, $tes_gambar, $interview;
    public $kelulusan;
    public $nis, $provinsi, $kota_kabupaten, $tempat_lahir, $tanggal_lahir, $nomor_surat;
    public $gelombang, $tahun;
    public $is_active = true;
    
    public $provinces = [];
    public $regencies = [];

    public function mount(Peserta $peserta)
    {
        $this->peserta = $peserta;
        $this->nama = $peserta->nama;
        $this->no_peserta = $peserta->no_peserta;
        $this->sekolah_asal = $peserta->sekolah_asal;
        $this->jurusan = $peserta->jurusan;
        $this->pengetahuan_umum = $peserta->pengetahuan_umum;
        $this->pengetahuan_komputer = $peserta->pengetahuan_komputer;
        $this->tes_logika = $peserta->tes_logika;
        $this->tes_gambar = $peserta->tes_gambar;
        $this->interview = $peserta->interview;
        $this->kelulusan = $peserta->kelulusan;
        $this->nis = $peserta->nis;
        $this->provinsi = $peserta->provinsi;
        $this->kota_kabupaten = $peserta->kota_kabupaten;
        $this->tempat_lahir = $peserta->tempat_lahir;
        $this->tanggal_lahir = $peserta->tanggal_lahir?->format('Y-m-d');
        $this->nomor_surat = $peserta->nomor_surat;
        $this->gelombang = $peserta->gelombang;
        $this->tahun = $peserta->tahun;
        
        // Load user active status if user exists
        if ($peserta->user) {
            $this->is_active = $peserta->user->is_active;
        }
        
        $this->loadProvinces();
        
        if ($this->provinsi) {
            $this->loadRegencies($this->provinsi);
        }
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

    public function loadRegencies($provinceCode)
    {
        try {
            $response = file_get_contents("https://wilayah.id/api/regencies/{$provinceCode}.json");
            $data = json_decode($response, true);
            $this->regencies = $data['data'] ?? [];
        } catch (\Exception $e) {
            $this->regencies = [];
        }
    }

    public function updatedProvinsi($value)
    {
        $this->regencies = [];
        $this->kota_kabupaten = '';
        
        if ($value) {
            $this->loadRegencies($value);
        }
    }

    public function save()
    {
        $this->validate([
            'nama' => 'required|max:100',
            'no_peserta' => 'required|max:30|unique:peserta,no_peserta,'.$this->peserta->id,
            'sekolah_asal' => 'required|max:100',
            'jurusan' => 'required|max:100',
            'gelombang' => 'required|integer|min:1|max:4',
            'tahun' => 'required|integer',
        ]);

        $this->peserta->update([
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

        // Update user active status if user exists
        if ($this->peserta->user) {
            $this->peserta->user->update([
                'is_active' => $this->is_active,
            ]);
        }

        session()->flash('message', 'Data peserta berhasil diupdate.');
        return redirect()->route('admin.peserta.index');
    }

    public function render()
    {
        return view('livewire.admin.peserta.edit');
    }
}
