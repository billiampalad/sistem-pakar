<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel konsultasi: riwayat diagnosa yang dilakukan petani di kiosk.
     */
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_petani')->nullable();
            $table->string('lokasi')->nullable();
            $table->foreignId('penyakit_id')->nullable()->constrained('penyakit')->nullOnDelete();
            $table->foreignId('aturan_id')->nullable()->constrained('aturan')->nullOnDelete();
            $table->enum('status', ['terdiagnosa', 'tidak_ditemukan']);
            $table->unsignedInteger('jumlah_pertanyaan')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
