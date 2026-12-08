<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pivot aturan_gejala: bagian IF (premis) setiap aturan.
     * Satu aturan memiliki banyak gejala, satu gejala bisa dipakai banyak aturan.
     */
    public function up(): void
    {
        Schema::create('aturan_gejala', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aturan_id')->constrained('aturan')->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejala')->restrictOnDelete();
            $table->unique(['aturan_id', 'gejala_id']); // gejala tidak boleh dobel dalam satuaturan
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('aturan_gejala');
    }
};
