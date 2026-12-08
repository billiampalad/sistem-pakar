<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aturan extends Model
{
    protected $table = 'aturan';
    protected $fillable = [
        'kode',
        'penyakit_id',
        'keterangan',
    ];
    /**
     * Bagian THEN: aturan ini menyimpulkan SATU penyakit.
     */
    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class);
    }
    /**
     * Bagian IF: gejala-gejala (premis) yang harus terpenuhi.
     * Diurutkan berdasarkan kode agar urutan pertanyaan konsisten.
     */
    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'aturan_gejala')->orderBy('gejala.kode');
    }
    /**
     * Menampilkan aturan dalam bentuk teks: IF G01 AND G02 THEN P01
     */
    public function getTeksAttribute(): string
    {
        $premis = $this->gejala->pluck('kode')->implode(' AND ');
        return "IF {$premis} THEN {$this->penyakit?->kode}";
    }
}
