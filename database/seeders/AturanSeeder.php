<?php

namespace Database\Seeders;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Database\Seeder;

class AturanSeeder extends Seeder
{
    /**
     * Basis aturan: IF gejala-gejala THEN penyakit.
     * Satu penyakit boleh memiliki lebih dari satu aturan (hubungan OR).
     */
    public function run(): void
    {
        $aturan = [
            'R01' => ['P01', ['G01', 'G02', 'G04']],
            'R02' => ['P01', ['G01', 'G03', 'G04']],
            'R03' => ['P02', ['G05', 'G06', 'G07']],
            'R04' => ['P02', ['G07', 'G08', 'G24']],
            'R05' => ['P03', ['G09', 'G10']],
            'R06' => ['P03', ['G08', 'G09']],
            'R07' => ['P04', ['G11', 'G12']],
            'R08' => ['P05', ['G13', 'G14', 'G15']],
            'R09' => ['P06', ['G16', 'G17']],
            'R10' => ['P07', ['G18', 'G19']],
            'R11' => ['P08', ['G19', 'G20']],
            'R12' => ['P09', ['G21', 'G22']],
            'R13' => ['P10', ['G23', 'G24']],
        ];
        foreach ($aturan as $kode => [$kodePenyakit, $kodeGejala]) {
            $rule = Aturan::updateOrCreate(
                ['kode' => $kode],
                ['penyakit_id' => Penyakit::where('kode', $kodePenyakit)->value('id')]
            );
            // sync(): isi tabel pivot aturan_gejala dengan id gejala yang dipilih
            $rule->gejala()->sync(Gejala::whereIn('kode', $kodeGejala)->pluck('id'));
        }
    }
}
