<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel aturan (rule): IF gejala-gejala THEN penyakit.
     * Bagian THEN (kesimpulan) disimpan di kolom penyakit_id.
     */
    public function up(): void
    {
        Schema::create('aturan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique(); // contoh: R01
            $table->foreignId('penyakit_id')->constrained('penyakit')->restrictOnDelete();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('aturan');
    }
};
