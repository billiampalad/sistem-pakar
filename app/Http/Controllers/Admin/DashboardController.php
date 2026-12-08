<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Penyakit;

class DashboardController extends Controller
{
    /**
     * Dashboard: ringkasan basis pengetahuan.
     */
    public function index()
    {
        $stats = [
            'penyakit' => Penyakit::count(),
            'gejala' => Gejala::count(),
            'aturan' => Aturan::count(),
        ];
        // Ambil semua aturan beserta penyakit & gejalanya (eager loading)
        $aturan = Aturan::with(['penyakit', 'gejala'])->orderBy('kode')->get();
        return view('admin.dashboard', compact('stats', 'aturan'));
    }
}
