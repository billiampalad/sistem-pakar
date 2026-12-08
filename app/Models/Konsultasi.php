<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';
    protected $fillable = [
        'nama_petani',
        'lokasi',
        'penyakit_id',
        'aturan_id',
        'status',
        'jumlah_pertanyaan',
    ];
    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class);
    }
    public function aturan(): BelongsTo
    {
        return $this->belongsTo(Aturan::class);
    }
    /**
     * Jawaban-jawaban petani, diurutkan sesuai urutan pertanyaan.
     */
    public function jawaban(): HasMany
    {
        return $this->hasMany(KonsultasiJawaban::class)->orderBy('urutan');
    }
}
