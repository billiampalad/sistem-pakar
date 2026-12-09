<?php
namespace App\Console\Commands;
use App\Services\BackwardChaining;
use Illuminate\Console\Command;
class KonsultasiPakar extends Command
{
    protected $signature = 'pakar:konsultasi';
    protected $description = 'Konsultasi interaktif di terminal (jawab ya/tidak)';
    public function handle(BackwardChaining $mesin): int
    {
        $this->info('=== Konsultasi Sistem Pakar Cabai Rawit (Backward Chaining) ===');
        $fakta = [];
        $nomor = 1;
        while (true) {
            $hasil = $mesin->proses($fakta);
            if ($hasil['status'] !== 'tanya') {
                break;
            }
            // Tampilkan hipotesis yang sedang dibuktikan, lalu ajukan pertanyaan
            $this->line("<fg=gray>[Membuktikan {$hasil['aturan']->kode} → {$hasil['aturan']->penyakit->nama}]</>");
            $jawaban = $this->confirm("{$nomor}. {$hasil['gejala']->pertanyaan}", false);
            $fakta[$hasil['gejala']->id] = $jawaban;
            $nomor++;
        }
        $this->newLine();
        $this->line('<options=bold>Jejak penalaran:</>');
        foreach ($hasil['jejak'] as $langkah) {
            $tanda = $langkah['hasil'] === 'terbukti' ? '<fg=green>✔</>' : '<fg=red>✘</>';
            $this->line(" {$tanda} {$langkah['hipotesis']} — {$langkah['alasan']}");
        }
        $this->newLine();
        if ($hasil['status'] === 'terbukti') {
            $this->info("HASIL: {$hasil['penyakit']->nama} ({$hasil['penyakit']->kode})
berdasarkan aturan {$hasil['aturan']->kode}");
            $this->line("Pengendalian: {$hasil['penyakit']->pengendalian}");
        } else {
            $this->warn('HASIL: Hama/penyakit tidak ditemukan pada basis pengetahuan. Hubungi penyuluh pertanian.');
        }
        return self::SUCCESS;
    }
}