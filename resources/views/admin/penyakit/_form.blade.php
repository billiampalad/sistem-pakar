<div class="grid gap-5 md:grid-cols-4">
    <div>
        <label for="kode" class="label-text font-semibold">Kode</label>
        <input id="kode" name="kode" value="{{ old('kode', $penyakit->kode ?? $kodeBaru ?? '')
}}" class="input @error('kode') is-invalid @enderror" placeholder="P01">
        @error('kode') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="nama" class="label-text font-semibold">Nama Hama / Penyakit</label>
        <input id="nama" name="nama" value="{{ old('nama', $penyakit->nama ?? '') }}"
            class="input @error('nama') is-invalid @enderror" placeholder="Contoh: Bercak Daun
Cercospora">
        @error('nama') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="jenis" class="label-text font-semibold">Jenis</label>
        <select id="jenis" name="jenis" class="select @error('jenis') is-invalid @enderror">
            @foreach (['penyakit' => 'Penyakit', 'hama' => 'Hama'] as $value => $label)
                <option value="{{ $value }}" @selected(
                    old('jenis', $penyakit->jenis ??
                        'penyakit') === $value
                )>{{ $label }}
                </option>
            @endforeach
        </select>
        @error('jenis') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>
    <div class="md:col-span-4">
        <label for="penyebab" class="label-text font-semibold">Penyebab</label>
        <input id="penyebab" name="penyebab" value="{{ old('penyebab', $penyakit->penyebab ?? '')
}}" class="input" placeholder="Contoh: Jamur Cercospora capsici">
    </div>
    <div class="md:col-span-2">
        <label for="deskripsi" class="label-text font-semibold">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="5" class="textarea">{{ old(
    'deskripsi',
    $penyakit->deskripsi ?? ''
) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label for="pengendalian" class="label-text font-semibold">Saran Pengendalian</label>
        <textarea id="pengendalian" name="pengendalian" rows="5" class="textarea">{{
    old('pengendalian', $penyakit->pengendalian ?? '') }}</textarea>
    </div>
</div>
<div class="card-actions mt-6 border-t border-base-content/10 pt-6">
    <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-5" />
        Simpan</button>
    <a href="{{ route('admin.penyakit.index') }}" class="btn btn-text">Batal</a>
</div>