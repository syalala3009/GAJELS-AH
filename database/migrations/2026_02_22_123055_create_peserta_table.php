<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nama', 100);
            $table->string('no_peserta', 30)->unique();
            $table->string('sekolah_asal', 100);
            $table->string('jurusan', 100);
            $table->decimal('pengetahuan_umum', 5, 2)->default(0);
            $table->decimal('pengetahuan_komputer', 5, 2)->default(0);
            $table->decimal('tes_logika', 5, 2)->default(0);
            $table->decimal('tes_gambar', 5, 2)->default(0);
            $table->string('interview', 20)->default('');
            $table->enum('kelulusan', ['lulus', 'tidak_lulus'])->default('tidak_lulus');
            $table->string('nis', 30)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nomor_surat', 60)->nullable();
            $table->tinyInteger('gelombang');
            $table->year('tahun');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
