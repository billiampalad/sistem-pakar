<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel gejala: FAKTA yang ditanyakan kepada petani.
     */
    public function up(): void
    {
        Schema::create('gejala', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique(); // contoh: G01
            $table->string('nama'); // pernyataan gejala
            $table->string('pertanyaan'); // kalimat tanya untuk petani
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('gejala');
    }
};
