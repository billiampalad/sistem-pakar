<div class="grid gap-5 md:grid-cols-4">
    <div>
        <label for="kode" class="label-text font-semibold">Kode</label>
        <input id="kode" name="kode" value="{{ old('kode', $gejala->kode ?? $kodeBaru ?? '') }}"
            class="input @error('kode') is-invalid @enderror" placeholder="G01">
        @error('kode') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>
    <div class="md:col-span-3">
        <label for="nama" class="label-text font-semibold">Nama Gejala</label>
        <input id="nama" name="nama" value="{{ old('nama', $gejala->nama ?? '') }}"
            class="input @error('nama') is-invalid @enderror" placeholder="Contoh: Daun
menguning lalu rontok">
        @error('nama') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>
    <div class="md:col-span-4">
        <label for="pertanyaan" class="label-text font-semibold">Pertanyaan untuk Petani</label>
        <input id="pertanyaan" name="pertanyaan" value="{{ old('pertanyaan', $gejala->pertanyaan
    ?? '') }}" class="input @error('pertanyaan') is-invalid @enderror" placeholder="Contoh:
Apakah daun yang sakit menguning lalu rontok?">
        <span class="helper-text">Gunakan bahasa sederhana yang mudah dipahami petani, diawali
            "Apakah ...".</span>
        @error('pertanyaan') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>
</div>
<div class="card-actions mt-6 border-t border-base-content/10 pt-6">
    <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-5" />
        Simpan</button>
    <a href="{{ route('admin.gejala.index') }}" class="btn btn-text">Batal</a>
</div>