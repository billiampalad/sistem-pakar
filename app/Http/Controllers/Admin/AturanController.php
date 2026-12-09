<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class AturanController extends Controller
{
    public function index()
    {
        $aturan = Aturan::with(['penyakit', 'gejala'])->orderBy('kode')->get();
        return view('admin.aturan.index', compact('aturan'));
    }
    public function create()
    {
        $kodeBaru = 'R' . str_pad(
            (int) substr(Aturan::max('kode') ?? 'R00', 1) + 1,
            2,
            '0',
            STR_PAD_LEFT
        );
        return view('admin.aturan.create', [
            'kodeBaru' => $kodeBaru,
            'penyakit' => Penyakit::orderBy('kode')->get(),
            'gejala' => Gejala::orderBy('kode')->get(),
        ]);
    }
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $aturan = Aturan::create($data);
        $aturan->gejala()->sync($data['gejala']); // simpan premis ke tabel pivot
        return redirect()->route('admin.aturan.index')->with('success', "Aturan {$aturan->kode}
berhasil ditambahkan.");
    }
    public function edit(Aturan $aturan)
    {
        return view('admin.aturan.edit', [
            'aturan' => $aturan->load('gejala'),
            'penyakit' => Penyakit::orderBy('kode')->get(),
            'gejala' => Gejala::orderBy('kode')->get(),
        ]);
    }
    public function update(Request $request, Aturan $aturan)
    {
        $data = $this->validasi($request, $aturan);
        $aturan->update($data);
        $aturan->gejala()->sync($data['gejala']);
        return redirect()->route('admin.aturan.index')->with('success', "Aturan {$aturan->kode}
berhasil diperbarui.");
    }
    public function destroy(Aturan $aturan)
    {
        $aturan->delete(); // isi tabel pivot ikut terhapus (cascadeOnDelete)
        return redirect()->route('admin.aturan.index')->with('success', 'Aturan berhasil
dihapus.');
    }
    /**
     * Validasi + cek aturan ganda (premis sama persis dengan aturan lain).
     */
    private function validasi(Request $request, ?Aturan $aturan = null): array
    {
        $data = $request->validate([
            'kode' => 'required|string|max:5|unique:aturan,kode,' . $aturan?->id,
            'penyakit_id' => 'required|exists:penyakit,id',
            'gejala' => 'required|array|min:2',
            'gejala.*' => 'exists:gejala,id',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'gejala.min' => 'Pilih minimal 2 gejala agar aturan cukup spesifik.',
        ]);
        // Urutkan id gejala yang dipilih, lalu bandingkan dengan aturan lain
        $pilihan = collect($data['gejala'])->map(fn($id) => (int) $id)->sort()->values();
        $ganda = Aturan::with('gejala')
            ->when($aturan, fn($q) => $q->where('id', '!=', $aturan->id))
            ->get()
            ->first(fn($lain) => $lain->gejala->pluck('id')->sort()->values()->all() ===
                $pilihan->all());
        if ($ganda) {
            throw ValidationException::withMessages([
                'gejala' => "Kombinasi gejala ini sudah dipakai oleh aturan {$ganda->kode}.",
            ]);
        }
        return $data;
    }
}