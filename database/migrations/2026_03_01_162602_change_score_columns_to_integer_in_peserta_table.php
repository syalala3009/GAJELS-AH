<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peserta', function (Blueprint $table) {
            // Change score columns from decimal to integer (except interview)
            $table->integer('pengetahuan_umum')->default(0)->change();
            $table->integer('pengetahuan_komputer')->default(0)->change();
            $table->integer('tes_logika')->default(0)->change();
            $table->integer('tes_gambar')->default(0)->change();
            // Change interview to string if it's not already
            $table->string('interview', 50)->default('')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peserta', function (Blueprint $table) {
            // Revert back to decimal (except interview)
            $table->decimal('pengetahuan_umum', 5, 2)->default(0)->change();
            $table->decimal('pengetahuan_komputer', 5, 2)->default(0)->change();
            $table->decimal('tes_logika', 5, 2)->default(0)->change();
            $table->decimal('tes_gambar', 5, 2)->default(0)->change();
            // interview stays as string
        });
    }
};
