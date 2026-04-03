<?php

namespace App\Livewire\Admin\SiswaTerbaik;

use App\Models\Peserta;
use App\Models\SiswaTerbaik;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    public $peserta_id;
    public $foto;
    public $tahun;
    public $gelombang = 1;
    public $keterangan;
    public $editingId = null;

    public function mount()
    {
        $this->tahun = date('Y');
    }

    public function save()
    {
        $this->validate([
            'peserta_id' => 'required|exists:peserta,id',
            'foto' => 'required|image|max:2048',
            'tahun' => 'required|integer',
            'gelombang' => 'required|integer|min:1|max:4',
        ]);

        $path = $this->foto->store('siswa-terbaik', 'public');

        SiswaTerbaik::create([
            'peserta_id' => $this->peserta_id,
            'foto' => $path,
            'tahun' => $this->tahun,
            'gelombang' => $this->gelombang,
            'keterangan' => $this->keterangan,
        ]);

        session()->flash('message', 'Siswa terbaik berhasil ditambahkan.');
        $this->reset(['peserta_id', 'foto', 'keterangan']);
    }

    public function delete($id)
    {
        $siswa = SiswaTerbaik::findOrFail($id);
        if ($siswa->foto && \Storage::disk('public')->exists($siswa->foto)) {
            \Storage::disk('public')->delete($siswa->foto);
        }
        $siswa->delete();
        session()->flash('message', 'Siswa terbaik berhasil dihapus.');
    }

    public function render()
    {
        $siswaTerbaik = SiswaTerbaik::with('peserta')
            ->when($this->tahun, fn($q) => $q->where('tahun', $this->tahun))
            ->when($this->gelombang, fn($q) => $q->where('gelombang', $this->gelombang))
            ->orderBy('created_at', 'desc')
            ->get();

        $pesertaList = Peserta::where('kelulusan', 'lulus')
            ->orderBy('nama')
            ->get();

        return view('livewire.admin.siswa-terbaik.index', [
            'siswaTerbaik' => $siswaTerbaik,
            'pesertaList' => $pesertaList,
        ]);
    }
}
