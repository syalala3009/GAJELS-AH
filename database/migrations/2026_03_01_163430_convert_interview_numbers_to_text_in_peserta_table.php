<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convert existing numeric interview values to text
        DB::table('peserta')->get()->each(function ($peserta) {
            if (is_numeric($peserta->interview)) {
                $nilai = (int) $peserta->interview;
                $text = '';
                
                if ($nilai >= 85) {
                    $text = 'Sangat Baik';
                } elseif ($nilai >= 75) {
                    $text = 'Baik';
                } elseif ($nilai >= 65) {
                    $text = 'Cukup Baik';
                } elseif ($nilai >= 55) {
                    $text = 'Kurang Baik';
                } else {
                    $text = 'Perlu Perbaikan';
                }
                
                DB::table('peserta')
                    ->where('id', $peserta->id)
                    ->update(['interview' => $text]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse, data conversion is one-way
    }
};
