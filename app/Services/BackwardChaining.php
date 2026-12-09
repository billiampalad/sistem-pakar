<?php
namespace App\Services;
use App\Models\Aturan;
use Illuminate\Support\Collection;
/**
 * Mesin inferensi BACKWARD CHAINING (penalaran mundur / goal-driven).
 *
 * Cara kerja:
 * 1. Ambil aturan satu per satu sebagai HIPOTESIS (dugaan penyakit).
 * 2. Untuk membuktikan hipotesis, periksa setiap gejala (premis) pada bagian IF.
 * - Jika ada gejala yang sudah dijawab TIDAK -> hipotesis GAGAL, lanjut ke aturan berikutnya.
 * - Jika ada gejala yang BELUM ditanyakan -> TANYAKAN gejala tersebut kepada petani.
 * - Jika semua gejala sudah dijawab YA -> hipotesis TERBUKTI, penyakit ditemukan.
 * 3. Jika semua aturan gagal -> penyakit tidak ditemukan.
 */
class BackwardChaining
{
    private ?Collection $aturan = null;
    /**
     * @param array<int, bool> $fakta Jawaban petani: [gejala_id => true (Ya) / false (Tidak)]
     */
    public function proses(array $fakta): array
    {
        $jejak = []; // catatan penelusuran untuk fasilitas penjelasan
        foreach ($this->semuaAturan() as $aturan) {
            $hipotesis = "{$aturan->kode}: {$aturan->penyakit->nama}";
            // Langkah A: adakah premis yang sudah dijawab TIDAK?
            $ditolak = $aturan->gejala->first(fn($g) => ($fakta[$g->id] ?? null) === false);
            if ($ditolak) {
                $jejak[] = [
                    'aturan' => $aturan->kode,
                    'hipotesis' => $hipotesis,
                    'hasil' =>
                        'gagal',
                    'alasan' => "{$ditolak->kode} dijawab TIDAK"
                ];
                continue; // hipotesis gagal -> coba aturan berikutnya
            }
            // Langkah B: adakah premis yang belum diketahui? -> tanyakan
            $belumDitanya = $aturan->gejala->first(fn($g) => !array_key_exists(
                $g->id,
                $fakta
            ));
            if ($belumDitanya) {
                return [
                    'status' => 'tanya',
                    'gejala' => $belumDitanya,
                    'aturan' => $aturan,
                    'jejak' => $jejak,
                ];
            }
            // Langkah C: semua premis bernilai YA -> hipotesis terbukti
            $jejak[] = [
                'aturan' => $aturan->kode,
                'hipotesis' => $hipotesis,
                'hasil' =>
                    'terbukti',
                'alasan' => $aturan->gejala->pluck('kode')->implode(', ') . ' dijawab YA'
            ];
            return [
                'status' => 'terbukti',
                'aturan' => $aturan,
                'penyakit' => $aturan->penyakit,
                'jejak' => $jejak,
            ];
        }
        return ['status' => 'tidak_ditemukan', 'jejak' => $jejak];
    }
    /**
     * Ambil semua aturan (urut kode) beserta penyakit & gejalanya. Disimpan agar query hanya sekali.
     */
    private function semuaAturan(): Collection
    {
        return $this->aturan ??= Aturan::with(['penyakit', 'gejala'])->orderBy('kode')->get();
    }
}