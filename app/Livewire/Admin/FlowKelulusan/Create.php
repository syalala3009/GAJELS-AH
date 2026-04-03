<?php

namespace App\Livewire\Admin\FlowKelulusan;

use App\Models\FlowKelulusanStep;
use Livewire\Component;

class Create extends Component
{
    public $stepId = null;
    public $urutan = 1;
    public $jenis = FlowKelulusanStep::JENIS_STEP;
    public $judul = '';
    public $deskripsi = '';
    public $cta_label = '';
    public $cta_url = '';
    public $tanggal_mulai = '';
    public $tanggal_berakhir = '';
    public $tanggal_kegiatan = '';
    public $is_active = true;

    protected function rules(): array
    {
        return [
            'urutan' => ['required', 'integer', 'min:1'],
            'jenis' => ['required', 'in:' . implode(',', array_keys(FlowKelulusanStep::jenisOptions()))],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'cta_label' => ['nullable', 'string', 'max:255'],
            'cta_url' => ['nullable', 'url', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        // Convert empty strings to null for date fields
        foreach (['tanggal_mulai', 'tanggal_berakhir', 'tanggal_kegiatan'] as $field) {
            if (isset($validated[$field]) && $validated[$field] === '') {
                $validated[$field] = null;
            }
        }

        // Convert empty strings to null for optional text fields
        foreach (['cta_label', 'cta_url'] as $field) {
            if (isset($validated[$field]) && $validated[$field] === '') {
                $validated[$field] = null;
            }
        }

        FlowKelulusanStep::updateOrCreate(
            ['id' => $this->stepId],
            $validated
        );

        session()->flash('message', $this->stepId
            ? 'Flow lulus SBM berhasil diperbarui.'
            : 'Flow lulus SBM berhasil ditambahkan.');

        return $this->redirect(route('admin.flow-kelulusan.index'), navigate: true);
    }

    public function createFingerprintAlertExample()
    {
        $activityDate = now()->addDays(2)->startOfDay();

        FlowKelulusanStep::create([
            'urutan' => (FlowKelulusanStep::max('urutan') ?? 0) + 1,
            'jenis' => FlowKelulusanStep::JENIS_ALERT,
            'judul' => 'Cap 3 Jari',
            'deskripsi' => 'Cap 3 jari dijadwalkan 2 hari lagi. Pastikan datang tepat waktu dengan membawa surat pengumuman dan dokumen registrasi ulang.',
            'cta_label' => 'Lihat Hasil Seleksi',
            'cta_url' => route('siswa.hasil-seleksi'),
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_berakhir' => $activityDate->toDateString(),
            'tanggal_kegiatan' => $activityDate->toDateString(),
            'is_active' => true,
        ]);

        session()->flash('message', 'Contoh alert "Cap 3 Jari" berhasil dibuat.');
        return $this->redirect(route('admin.flow-kelulusan.index'), navigate: true);
    }

    public function mount($id = null): void
    {
        if ($id) {
            $step = FlowKelulusanStep::findOrFail($id);
            
            $this->stepId = $step->id;
            $this->urutan = $step->urutan;
            $this->jenis = $step->jenis ?: FlowKelulusanStep::JENIS_STEP;
            $this->judul = $step->judul;
            $this->deskripsi = $step->deskripsi;
            $this->cta_label = $step->cta_label ?? '';
            $this->cta_url = $step->cta_url ?? '';
            $this->tanggal_mulai = $step->tanggal_mulai?->format('Y-m-d') ?? '';
            $this->tanggal_berakhir = $step->tanggal_berakhir?->format('Y-m-d') ?? '';
            $this->tanggal_kegiatan = $step->tanggal_kegiatan?->format('Y-m-d') ?? '';
            $this->is_active = $step->is_active;
        } else {
            $this->urutan = (FlowKelulusanStep::max('urutan') ?? 0) + 1;
        }
    }

    public function render()
    {
        return view('livewire.admin.flow-kelulusan.create', [
            'jenisOptions' => FlowKelulusanStep::jenisOptions(),
        ])->layout('layouts.app');
    }
}
