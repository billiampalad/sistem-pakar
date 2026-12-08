<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel konsultasi_jawaban: jawaban Ya/Tidak petani untuk setiap gejala yang ditanyakan.
     */
    public function up(): void
    {
        Schema::create('konsultasi_jawaban', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejala')->cascadeOnDelete();
            $table->boolean('jawaban'); // true = Ya, false = Tidak
            $table->unsignedSmallInteger('urutan'); // pertanyaan ke-berapa
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('konsultasi_jawaban');
    }
};
