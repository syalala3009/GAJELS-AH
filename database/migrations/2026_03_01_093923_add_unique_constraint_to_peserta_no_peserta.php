<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Note: The unique constraint on no_peserta already exists in the original
     * create_peserta_table migration (2026_02_22_123055). This migration serves
     * as documentation for the auto-siswa-account feature requirement.
     * 
     * The constraint ensures that each peserta has a unique no_peserta value,
     * which is required for the login system where no_peserta is used as username.
     */
    public function up(): void
    {
        // The unique constraint already exists in the original migration
        // This migration is for documentation purposes only
        // No action needed
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No action needed - the constraint is part of the original table structure
    }
};
