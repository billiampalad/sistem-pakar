@php
    // Data untuk Alpine.js
    $dipilih = collect(old('gejala', isset($aturan) ? $aturan->gejala->pluck('id')->all() : []))
        ->map(fn ($id) => (string) $id)
        ->values();
    $kodeGejala = $gejala->pluck('kode', 'id');
    $kodePenyakit = $penyakit->pluck('kode', 'id');
@endphp

<div x-data="{
    cari: '',
    dipilih: @js($dipilih),
    penyakit: @js((string) old('penyakit_id', $aturan->penyakit_id ?? '')),
    kodeGejala: @js($kodeGejala),
    kodePenyakit: @js($kodePenyakit),
    get teks() {
        const ifPart = this.dipilih.map(id => this.kodeGejala[id]).sort().join(' AND ') || '...';
        return 'IF ' + ifPart + ' THEN ' + (this.kodePenyakit[this.penyakit] ?? '...');
    },
}" class="space-y-6">
    <div class="grid gap-5 md:grid-cols-4">
        <div>
            <label for="kode" class="label-text font-semibold">Kode Aturan</label>
            <input id="kode" name="kode" value="{{ old('kode', $aturan->kode ?? $kodeBaru ?? '') }}"
                class="input @error('kode') is-invalid @enderror" placeholder="R01">
            @error('kode')
                <span class="helper-text text-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="md:col-span-3">
            <label for="penyakit_id" class="label-text font-semibold">THEN — Kesimpulan (Hama/Penyakit)</label>
            <select id="penyakit_id" name="penyakit_id" x-model="penyakit"
                class="select @error('penyakit_id') is-invalid @enderror">
                <option value="">-- Pilih hama / penyakit --</option>
                @foreach ($penyakit as $p)
                    <option value="{{ $p->id }}">{{ $p->kode }} — {{ $p->nama }}</option>
                @endforeach
            </select>
            @error('penyakit_id')
                <span class="helper-text text-error">{{ $message }}</span>
            @enderror
        </div>
    </div>

    {{-- Pratinjau aturan (berubah otomatis dengan Alpine) --}}
    <div class="alert alert-soft alert-info flex items-center gap-3 font-mono text-sm">
        <x-icon name="link" class="size-5 shrink-0" />
        <span x-text="teks"></span>
    </div>

    <div>
        <div class="mb-2 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <p class="label-text font-semibold">IF — Pilih Gejala (premis)</p>
                <p class="text-xs text-base-content/60">Terpilih: <strong x-text="dipilih.length"></strong> gejala</p>
            </div>
            <div class="input input-sm max-w-xs items-center gap-2">
                <x-icon name="search" class="size-4 text-base-content/50" />
                <input type="search" x-model="cari" placeholder="Cari gejala..." class="grow">
            </div>
        </div>

        @error('gejala')
            <div class="alert alert-soft alert-error mb-3 text-sm">{{ $message }}</div>
        @enderror

        <div class="grid gap-2 md:grid-cols-2">
            @foreach ($gejala as $g)
                <label x-show="@js(strtolower($g->kode . ' ' . $g->nama)).includes(cari.toLowerCase())"
                    :class="dipilih.includes(@js((string) $g->id)) ? 'border-primary bg-primary/5' : 'border-base-content/10'"
                    class="flex cursor-pointer items-start gap-3 rounded-box border p-3 transition hover:border-primary">
                    <input type="checkbox" name="gejala[]" value="{{ $g->id }}" x-model="dipilih"
                        class="checkbox checkbox-primary checkbox-sm mt-0.5">
                    <span class="text-sm"><strong>{{ $g->kode }}</strong> — {{ $g->nama }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label for="keterangan" class="label-text font-semibold">
            Keterangan <span class="font-normal text-base-content/50">(opsional)</span>
        </label>
        <input id="keterangan" name="keterangan" value="{{ old('keterangan', $aturan->keterangan ?? '') }}"
            class="input" placeholder="Contoh: sumber referensi atau hasil wawancara pakar">
    </div>
</div>

<div class="card-actions mt-6 border-t border-base-content/10 pt-6">
    <button type="submit" class="btn btn-primary">
        <x-icon name="check-circle" class="size-5" /> Simpan
    </button>
    <a href="{{ route('admin.aturan.index') }}" class="btn btn-text">Batal</a>
</div>
