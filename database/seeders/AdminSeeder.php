<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sbm.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Sample siswa account
        $siswa = User::create([
            'name' => 'Siswa Demo',
            'email' => 'siswa@sbm.test',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'email_verified_at' => now(),
        ]);

        // Create peserta for siswa
        \App\Models\Peserta::create([
            'user_id' => $siswa->id,
            'nama' => 'Siswa Demo',
            'no_peserta' => 'SBM2025001',
            'sekolah_asal' => 'SMK Demo',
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
            'nomor_surat' => '001/SBM/2025',
            'gelombang' => 1,
            'tahun' => 2025,
        ]);
    }
}
