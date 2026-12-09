<?php
namespace App\Console\Commands;
use App\Models\Gejala;
use App\Services\BackwardChaining;
use Illuminate\Console\Command;
class UjiPakar extends Command
{
    protected $signature = 'pakar:uji {--jejak : Tampilkan urutan pertanyaan setiap skenario}';
    protected $description = 'Menguji mesin inferensi backward chaining dengan skenario (test
case)';
    /**
     * Skenario uji: [nama, kode penyakit yang diharapkan (null = tidak ditemukan), gejala yang dijawab YA].
     * Gejala yang tidak tercantum dianggap dijawab TIDAK.
     */
    private array $skenario = [
        ['Bercak mata kodok', 'P01', ['G01', 'G02', 'G04']],
        ['Bercak berlubang', 'P01', ['G01', 'G03', 'G04']],
        ['Pucuk kuning menggulung', 'P02', ['G05', 'G06', 'G07']],
        ['Kuning, kerdil, ada kutu kebul', 'P02', ['G07', 'G08', 'G24']],
        ['Daun belang & melepuh', 'P03', ['G09', 'G10']],
        ['Tepung putih bawah daun', 'P04', ['G11', 'G12']],
        ['Layu dari bawah, pembuluh coklat', 'P05', ['G13', 'G14', 'G15']],
        ['Layu hijau, lendir keruh', 'P06', ['G16', 'G17']],
        ['Bercak perak & tembaga', 'P07', ['G18', 'G19']],
        ['Daun tembaga, kaku ke bawah', 'P08', ['G19', 'G20']],
        ['Pucuk keriting ada kutu', 'P09', ['G21', 'G22']],
        ['Jelaga & serangga putih', 'P10', ['G23', 'G24']],
        ['Semua gejala dijawab TIDAK', null, []],
        ['Gejala tidak lengkap (hanya G01)', null, ['G01']],
    ];
    public function handle(BackwardChaining $mesin): int
    {
        $kodeGejala = Gejala::pluck('kode', 'id'); // [id => kode]
        $baris = [];
        $lulus = 0;
        foreach ($this->skenario as [$nama, $harapan, $ya]) {
            $fakta = [];
            $urutan = [];
            // Simulasi tanya-jawab sampai mesin berhenti bertanya
            do {
                $hasil = $mesin->proses($fakta);
                if ($hasil['status'] === 'tanya') {
                    $kode = $hasil['gejala']->kode;
                    $jawaban = in_array($kode, $ya); // YA jika ada di daftar
                    $fakta[$hasil['gejala']->id] = $jawaban;
                    $urutan[] = $kode . ($jawaban ? '(Y)' : '(T)');
                }
            } while ($hasil['status'] === 'tanya');
            $didapat = $hasil['status'] === 'terbukti' ? $hasil['penyakit']->kode : null;
            $ok = $didapat === $harapan;
            $lulus += $ok ? 1 : 0;
            $baris[] = [
                $nama,
                $harapan ?? '-',
                $didapat ? "{$didapat} ({$hasil['aturan']->kode})" : 'Tidak ditemukan',
                count($urutan),
                $ok ? 'LULUS' : 'GAGAL',
            ];
            if ($this->option('jejak')) {
                $this->line("<comment>{$nama}</comment>: " . implode(' → ', $urutan));
            }
        }
        $this->table(['Skenario', 'Harapan', 'Hasil (Aturan)', 'Jml Tanya', 'Status'], $baris);
        $this->info("Hasil: {$lulus} dari " . count($this->skenario) . ' skenario LULUS.');
        return $lulus === count($this->skenario) ? self::SUCCESS : self::FAILURE;
    }
}