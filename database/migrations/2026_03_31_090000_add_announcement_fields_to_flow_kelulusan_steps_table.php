<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('flow_kelulusan_steps', function (Blueprint $table) {
            $table->string('jenis', 30)->default('step')->after('urutan');
            $table->date('tanggal_mulai')->nullable()->after('cta_url');
            $table->date('tanggal_berakhir')->nullable()->after('tanggal_mulai');
            $table->date('tanggal_kegiatan')->nullable()->after('tanggal_berakhir');
        });
    }

    public function down(): void
    {
        Schema::table('flow_kelulusan_steps', function (Blueprint $table) {
            $table->dropColumn([
                'jenis',
                'tanggal_mulai',
                'tanggal_berakhir',
                'tanggal_kegiatan',
            ]);
        });
    }
};
