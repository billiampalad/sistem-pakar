<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Penyakit;
use App\Services\BackwardChaining;
use Illuminate\Http\Request;
class KonsultasiController extends Controller
{
    /**
     * Riwayat konsultasi dengan filter penyakit, status, dan tanggal.
     */
    public function index(Request $request)
    {
        $konsultasi = Konsultasi::with('penyakit')
            ->when($request->penyakit_id, fn($q, $id) => $q->where('penyakit_id', $id))
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->when($request->dari, fn($q, $tgl) => $q->whereDate('created_at', '>=', $tgl))
            ->when($request->sampai, fn($q, $tgl) => $q->whereDate('created_at', '<=', $tgl))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $penyakit = Penyakit::orderBy('kode')->get();
        return view('admin.konsultasi.index', compact('konsultasi', 'penyakit'));
    }
    /**
     * * Detail satu konsultasi: jawaban petani + jejak penalaran.
     */
    public function show(Konsultasi $konsultasi, BackwardChaining $mesin)
    {
        $konsultasi->load(['penyakit', 'aturan.gejala', 'jawaban.gejala']);
        $fakta = $konsultasi->jawaban->pluck('jawaban', 'gejala_id')->all();
        $jejak = $mesin->proses($fakta)['jejak'];
        return view('admin.konsultasi.show', compact('konsultasi', 'jejak'));
    }
    public function destroy(Konsultasi $konsultasi)
    {
        $konsultasi->delete(); // jawaban ikut terhapus (cascadeOnDelete)
        return redirect()->route('admin.konsultasi.index')->with('success', 'Riwayat konsultasi
berhasil dihapus.');
    }
}