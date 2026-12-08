<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    protected $table = 'gejala';
    protected $fillable = [
        'kode',
        'nama',
        'pertanyaan',
    ];
    /**
     * Satu gejala dapat menjadi premis di BANYAK aturan (many-to-many).
     */
    public function aturan(): BelongsToMany
    {
        return $this->belongsToMany(Aturan::class, 'aturan_gejala');
    }
}
