<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Response;

class TemplateController extends Controller
{
    public function downloadImportTemplate()
    {
        $headers = [
            'nama',
            'no_peserta',
            'sekolah_asal',
            'jurusan',
            'pengetahuan_umum',
            'pengetahuan_komputer',
            'tes_logika',
            'tes_gambar',
            'interview',
            'kelulusan',
            'nis',
            'tempat_lahir',
            'tanggal_lahir',
            'provinsi',
            'kota_kabupaten',
        ];

        $sampleData = [
            [
                'nama' => 'Contoh Siswa 1',
                'no_peserta' => 'SBM2025001',
                'sekolah_asal' => 'SMK Contoh',
                'jurusan' => 'Teknik Komputer',
                'pengetahuan_umum' => 85.50,
                'pengetahuan_komputer' => 90.00,
                'tes_logika' => 88.00,
                'tes_gambar' => 87.50,
                'interview' => 92.00,
                'kelulusan' => 'lulus',
                'nis' => '12345678',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2007-05-15',
                'provinsi' => 'DKI Jakarta',
                'kota_kabupaten' => 'Jakarta Pusat',
            ],
            [
                'nama' => 'Contoh Siswa 2',
                'no_peserta' => 'SBM2025002',
                'sekolah_asal' => 'SMK Contoh',
                'jurusan' => 'Teknik Informatika',
                'pengetahuan_umum' => 75.00,
                'pengetahuan_komputer' => 80.00,
                'tes_logika' => 78.00,
                'tes_gambar' => 77.50,
                'interview' => 82.00,
                'kelulusan' => 'tidak_lulus',
                'nis' => '12345679',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2007-06-20',
                'provinsi' => 'Jawa Barat',
                'kota_kabupaten' => 'Bandung',
            ],
        ];

        $data = array_merge([$headers], $sampleData);

        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function array(): array
            {
                return $this->data;
            }
        }, 'template_import_peserta.xlsx');
    }
}
