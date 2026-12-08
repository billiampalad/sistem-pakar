<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiJawaban extends Model
{
    protected $table = 'konsultasi_jawaban';
    // Tabel ini tidak memiliki kolom created_at & updated_at
    public $timestamps = false;
    protected $fillable = [
        'konsultasi_id',
        'gejala_id',
        'jawaban',
        'urutan',
    ];
    protected function casts(): array
    {
        return [
            'jawaban' => 'boolean',
        ];
    }
    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class);
    }
}
