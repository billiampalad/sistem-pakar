<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;
class GejalaController extends Controller
{
    public function index()
    {
        $gejala = Gejala::withCount('aturan')->orderBy('kode')->get();
        return view('admin.gejala.index', compact('gejala'));
    }
    public function create()
    {
        $kodeBaru = 'G' . str_pad(
            (int) substr(Gejala::max('kode') ?? 'G00', 1) + 1,
            2,
            '0',
            STR_PAD_LEFT
        );
        return view('admin.gejala.create', compact('kodeBaru'));
    }
    public function store(Request $request)
    {
        Gejala::create($this->validasi($request));
        return redirect()->route('admin.gejala.index')->with('success', 'Gejala berhasil
ditambahkan.');
    }
    public function edit(Gejala $gejala)
    {
        return view('admin.gejala.edit', compact('gejala'));
    }
    public function update(Request $request, Gejala $gejala)
    {
        $gejala->update($this->validasi($request, $gejala->id));
        return redirect()->route('admin.gejala.index')->with('success', 'Gejala berhasil
diperbarui.');
    }
    public function destroy(Gejala $gejala)
    {
        if ($gejala->aturan()->exists()) {
            return back()->with('error', "Gejala {$gejala->kode} masih dipakai pada aturan. Hapus
dari aturan terlebih dahulu.");
        }
        $gejala->delete();
        return redirect()->route('admin.gejala.index')->with('success', 'Gejala berhasil
dihapus.');
    }
    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'kode' => 'required|string|max:5|unique:gejala,kode,' . $id,
            'nama' => 'required|string|max:255',
            'pertanyaan' => 'required|string|max:255',
        ]);
    }
}