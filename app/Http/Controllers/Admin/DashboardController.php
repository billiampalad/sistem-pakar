<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\Penyakit;
class DashboardController extends Controller
{
    /**
     * Dashboard: ringkasan basis pengetahuan + statistik konsultasi.
     */
    public function index()
    {
        $stats = [
            'penyakit' => Penyakit::count(),
            'gejala' => Gejala::count(),
            'aturan' => Aturan::count(),
            'konsultasi' => Konsultasi::count(),
            'terdiagnosa' => Konsultasi::where('status', 'terdiagnosa')->count(),
            'tidak_ditemukan' => Konsultasi::where('status', 'tidak_ditemukan')->count(),
        ];
        // 5 hama/penyakit yang paling sering terdiagnosa
        $teratas = Penyakit::withCount('konsultasi')
            ->whereHas('konsultasi') // hanya yang pernah terdiagnosa
            ->orderByDesc('konsultasi_count')
            ->take(5)
            ->get();
        // Jumlah konsultasi 7 hari terakhir
        $harian = collect(range(6, 0))->map(function ($mundur) {
            $tanggal = now()->subDays($mundur);
            return [
                'label' => $tanggal->translatedFormat('D d/m'),
                'jumlah' => Konsultasi::whereDate('created_at', $tanggal->toDateString())->count(),
            ];
        });
        $terbaru = Konsultasi::with('penyakit')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'teratas', 'harian', 'terbaru'));
    }
}