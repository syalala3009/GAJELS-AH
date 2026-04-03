<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flow_kelulusan_steps', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('urutan')->default(1);
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('cta_label')->nullable();
            $table->string('cta_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flow_kelulusan_steps');
    }
};
