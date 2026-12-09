<?php
namespace App\Http\Controllers;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\Penyakit;
use App\Services\BackwardChaining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class KioskController extends Controller
{
    /**
     * Layar awal kiosk.
     */
    public function home()
    {
        return view('kiosk.home');
    }
    /**
     * Informasi hama & penyakit untuk petani.
     */
    public function info()
    {
        $penyakit = Penyakit::orderBy('kode')->get();
        return view('kiosk.info', compact('penyakit'));
    }
    /**
     * Memulai konsultasi baru: kosongkan jawaban di session.
     */
    public function mulai(Request $request)
    {
        $data = $request->validate([
            'nama_petani' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:100',
        ]);
        session(['kiosk.fakta' => [], 'kiosk.petani' => $data]);
        return redirect()->route('kiosk.pertanyaan');
    }
    /**
     * Menampilkan pertanyaan berikutnya, atau menyimpan hasil jika penalaran selesai.
     */
    public function pertanyaan(BackwardChaining $mesin)
    {
        if (!session()->has('kiosk.fakta')) {
            return redirect()->route('kiosk.home');
        }
        $fakta = session('kiosk.fakta');
        $hasil = $mesin->proses($fakta);
        // Masih ada gejala yang perlu ditanyakan
        if ($hasil['status'] === 'tanya') {
            return view('kiosk.pertanyaan', [
                'gejala' => $hasil['gejala'],
                'aturan' => $hasil['aturan'],
                'nomor' => count($fakta) + 1,
            ]);
        }
        // Penalaran selesai -> simpan riwayat konsultasi
        $konsultasi = DB::transaction(function () use ($hasil, $fakta) {
            $konsultasi = Konsultasi::create([
                ...session('kiosk.petani', []),
                'penyakit_id' => $hasil['penyakit']->id ?? null,
                'aturan_id' => $hasil['aturan']->id ?? null,
                'status' => $hasil['status'] === 'terbukti' ? 'terdiagnosa' : 'tidak_ditemukan',
                'jumlah_pertanyaan' => count($fakta),
            ]);
            $urutan = 1;
            foreach ($fakta as $gejalaId => $jawaban) {
                $konsultasi->jawaban()->create([
                    'gejala_id' => $gejalaId,
                    'jawaban' => $jawaban,
                    'urutan' => $urutan++,
                ]);
            }
            return $konsultasi;
        });
        session()->forget(['kiosk.fakta', 'kiosk.petani']);
        return redirect()->route('kiosk.hasil', $konsultasi);
    }
    /**
     * Menyimpan jawaban Ya/Tidak dari petani.
     */
    public function jawab(Request $request)
    {
        $data = $request->validate([
            'gejala_id' => 'required|exists:gejala,id',
            'jawaban' => 'required|in:ya,tidak',
        ]);
        $fakta = session('kiosk.fakta', []);
        $fakta[$data['gejala_id']] = $data['jawaban'] === 'ya';
        session(['kiosk.fakta' => $fakta]);
        return redirect()->route('kiosk.pertanyaan');
    }
    /**
     * Membatalkan jawaban terakhir (kembali ke pertanyaan sebelumnya).
     */
    public function kembali()
    {
        $fakta = session('kiosk.fakta', []);
        array_pop($fakta);
        session(['kiosk.fakta' => $fakta]);
        return redirect()->route('kiosk.pertanyaan');
    }
    /**
     * Menampilkan hasil diagnosa beserta penjelasan (jejak penalaran).
     */
    public function hasil(Konsultasi $konsultasi, BackwardChaining $mesin)
    {
        $konsultasi->load(['penyakit', 'aturan.gejala', 'jawaban.gejala']);
        // Bangun ulang jejak penalaran dari jawaban yang tersimpan
        $fakta = $konsultasi->jawaban->pluck('jawaban', 'gejala_id')->all();
        $jejak = $mesin->proses($fakta)['jejak'];
        return view('kiosk.hasil', compact('konsultasi', 'jejak'));
    }
    /**
     * Mengakhiri sesi dan kembali ke layar awal (dipakai juga oleh timer otomatis).
     */
    public function ulang()
    {
        session()->forget(['kiosk.fakta', 'kiosk.petani']);
        return redirect()->route('kiosk.home');
    }
}