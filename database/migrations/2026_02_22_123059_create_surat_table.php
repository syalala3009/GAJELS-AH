<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('gelombang');
            $table->year('tahun');
            $table->string('nomor_surat', 60);
            $table->date('tanggal_surat');
            $table->string('daerah', 100);
            $table->text('header_surat')->nullable();
            $table->text('footer_surat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
