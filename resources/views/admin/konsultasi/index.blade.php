@extends('layouts.admin')
@section('title', 'Riwayat Konsultasi')
@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">Riwayat Konsultasi</h2>
            <p class="text-sm text-base-content/60">Data diagnosa dari kiosk petani.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-outline print:hidden">
            <x-icon name="printer" class="size-5" /> Cetak Laporan
        </button>
    </div>

    {{-- Filter (form GET agar nilai tersimpan di URL) --}}
    <form method="GET" class="card mb-6 print:hidden">
        <div class="card-body grid gap-4 md:grid-cols-5 md:items-end">
            <div>
                <label class="label-text font-semibold" for="penyakit_id">Hama/Penyakit</label>
                <select id="penyakit_id" name="penyakit_id" class="select">
                    <option value="">Semua</option>
                    @foreach ($penyakit as $p)
                        <option value="{{ $p->id }}" @selected(request('penyakit_id') == $p->id)>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label-text font-semibold" for="status">Status</label>
                <select id="status" name="status" class="select">
                    <option value="">Semua</option>
                    <option value="terdiagnosa" @selected(request('status') === 'terdiagnosa')>Terdiagnosa</option>
                    <option value="tidak_ditemukan" @selected(request('status') === 'tidak_ditemukan')>Tidak ditemukan</option>
                </select>
            </div>

            <div>
                <label class="label-text font-semibold" for="dari">Dari tanggal</label>
                <input type="date" id="dari" name="dari" value="{{ request('dari') }}" class="input">
            </div>

            <div>
                <label class="label-text font-semibold" for="sampai">Sampai tanggal</label>
                <input type="date" id="sampai" name="sampai" value="{{ request('sampai') }}" class="input">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="search" class="size-5" /> Filter
                </button>
                <a href="{{ route('admin.konsultasi.index') }}" class="btn btn-text">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Petani</th>
                        <th>Hasil</th>
                        <th>Aturan</th>
                        <th>Pertanyaan</th>
                        <th class="text-right print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($konsultasi as $item)
                        <tr class="row-hover">
                            <td class="whitespace-nowrap">{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                            <td>
                                <p class="font-semibold">{{ $item->nama_petani ?: 'Tanpa nama' }}</p>
                                <p class="text-xs text-base-content/60">{{ $item->lokasi ?: '-' }}</p>
                            </td>
                            <td>
                                @if ($item->status === 'terdiagnosa')
                                    <span class="badge badge-soft badge-success">
                                        {{ $item->penyakit->nama ?? '(data dihapus)' }}
                                    </span>
                                @else
                                    <span class="badge badge-soft badge-warning">Tidak ditemukan</span>
                                @endif
                            </td>
                            <td>{{ $item->aturan->kode ?? '-' }}</td>
                            <td>{{ $item->jumlah_pertanyaan }}</td>
                            <td class="text-right whitespace-nowrap print:hidden">
                                <a href="{{ route('admin.konsultasi.show', $item) }}" title="Detail"
                                    class="btn btn-circle btn-text btn-sm text-info">
                                    <x-icon name="eye" class="size-5" />
                                </a>
                                <x-confirm-delete :action="route('admin.konsultasi.destroy', $item)" :name="'Konsultasi #' . $item->id" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-base-content/60">
                                Belum ada data konsultasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 print:hidden">{{ $konsultasi->links() }}</div>
@endsection
