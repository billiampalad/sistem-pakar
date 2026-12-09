<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Penyakit;
use Illuminate\Http\Request;
class PenyakitController extends Controller
{
    public function index()
    {
        // withCount('aturan') -> kolom aturan_count (jumlah aturan untuk penyakit ini)
        $penyakit = Penyakit::withCount('aturan')->orderBy('kode')->get();
        return view('admin.penyakit.index', compact('penyakit'));
    }
    public function create()
    {
        // Saran kode berikutnya, contoh: P10 -> P11
        $kodeBaru = 'P' . str_pad(
            (int) substr(Penyakit::max('kode') ?? 'P00', 1) + 1,
            2,
            '0',
            STR_PAD_LEFT
        );
        return view('admin.penyakit.create', compact('kodeBaru'));
    }
    public function store(Request $request)
    {
        Penyakit::create($this->validasi($request));
        return redirect()->route('admin.penyakit.index')->with('success', 'Data hama/penyakit
berhasil ditambahkan.');
    }
    public function edit(Penyakit $penyakit)
    {
        return view('admin.penyakit.edit', compact('penyakit'));
    }
    public function update(Request $request, Penyakit $penyakit)
    {
        $penyakit->update($this->validasi($request, $penyakit->id));
        return redirect()->route('admin.penyakit.index')->with('success', 'Data hama/penyakit
berhasil diperbarui.');
    }
    public function destroy(Penyakit $penyakit)
    {
        // Tidak boleh dihapus jika masih menjadi kesimpulan suatu aturan
        if ($penyakit->aturan()->exists()) {
            return back()->with('error', "{$penyakit->nama} masih dipakai pada aturan. Hapus
aturannya terlebih dahulu.");
        }
        $penyakit->delete();
        return redirect()->route('admin.penyakit.index')->with('success', 'Data hama/penyakit
berhasil dihapus.');
    }
    /**
     * Aturan validasi yang sama untuk tambah & edit.
     */
    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'kode' => 'required|string|max:5|unique:penyakit,kode,' . $id,
            'nama' => 'required|string|max:255',
            'penyebab' => 'nullable|string|max:255',
            'jenis' => 'required|in:penyakit,hama',
            'deskripsi' => 'nullable|string',
            'pengendalian' => 'nullable|string',
        ]);
    }
}