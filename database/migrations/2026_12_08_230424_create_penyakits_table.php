<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel penyakit: daftar hama & penyakit (KESIMPULAN / goal sistem pakar).
     */
    public function up(): void
    {
        Schema::create('penyakit', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique(); // contoh: P01
            $table->string('nama'); // contoh: Bercak Daun Cercospora
            $table->string('penyebab')->nullable(); // contoh: Jamur Cercospora capsici
            $table->enum('jenis', ['penyakit', 'hama']); // jenis gangguan
            $table->text('deskripsi')->nullable(); // penjelasan singkat
            $table->text('pengendalian')->nullable(); // saran untuk petani
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('penyakit');
    }
};
