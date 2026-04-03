<?php

namespace Database\Factories;

use App\Models\Peserta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peserta>
 */
class PesertaFactory extends Factory
{
    protected $model = Peserta::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $interviewOptions = ['Sangat Baik', 'Baik', 'Cukup Baik', 'Kurang Baik', 'Perlu Perbaikan'];
        
        return [
            'user_id' => null,
            'nama' => fake()->name(),
            'no_peserta' => 'SBM' . fake()->unique()->numberBetween(2025001, 2025999),
            'sekolah_asal' => fake()->company(),
            'jurusan' => fake()->randomElement(['IPA', 'IPS', 'Bahasa']),
            'pengetahuan_umum' => fake()->numberBetween(0, 100),
            'pengetahuan_komputer' => fake()->numberBetween(0, 100),
            'tes_logika' => fake()->numberBetween(0, 100),
            'tes_gambar' => fake()->numberBetween(0, 100),
            'interview' => fake()->randomElement($interviewOptions),
            'kelulusan' => fake()->randomElement(['lulus', 'tidak_lulus']),
            'nis' => fake()->numerify('##########'),
            'provinsi' => fake()->state(),
            'kota_kabupaten' => fake()->city(),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date('Y-m-d', '2008-12-31'),
            'nomor_surat' => fake()->numerify('###/SBM/####'),
            'gelombang' => fake()->numberBetween(1, 3),
            'tahun' => fake()->year(),
        ];
    }

    /**
     * Indicate that the peserta has no tanggal_lahir.
     */
    public function withoutTanggalLahir(): static
    {
        return $this->state(fn (array $attributes) => [
            'tanggal_lahir' => null,
        ]);
    }

    /**
     * Indicate that the peserta already has a user account.
     */
    public function withUser(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => \App\Models\User::factory()->create(['role' => 'siswa'])->id,
        ]);
    }
}
