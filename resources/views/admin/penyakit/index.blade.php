@extends('layouts.admin')
@section('title', 'Hama & Penyakit')
@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">Data Hama & Penyakit</h2>
            <p class="text-sm text-base-content/60">Kesimpulan (goal) yang dapat dibuktikan oleh
                sistem pakar.</p>
        </div>
        <a href="{{ route('admin.penyakit.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="size-5" /> Tambah Data
        </a>
    </div>
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama & Penyebab</th>
                        <th>Jenis</th>
                        <th>Aturan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penyakit as $item)
                                <tr class="row-hover">
                                    <td><span class="badge badge-soft badge-primary">{{ $item->kode
                                        }}</span></td>
                                    <td>
                                        <p class="font-semibold">{{ $item->nama }}</p>
                                        <p class="text-xs text-base-content/60 italic">{{ $item->penyebab
                                        }}</p>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft {{ $item->jenis === 'hama' ?
                        'badge-warning' : 'badge-secondary' }}">
                                            {{ ucfirst($item->jenis) }}
                                        </span>
                                    </td>
                                    <td>{{ $item->aturan_count }} aturan</td>
                                    <td class="text-right whitespace-nowrap">
                                        <a href="{{ route('admin.penyakit.edit', $item) }}" title="Edit"
                                            class="btn btn-circle btn-text btn-sm text-warning">
                                            <x-icon name="pencil" class="size-5" />
                                        </a>
                                        <x-confirm-delete :action="route(
                            'admin.penyakit.destroy',
                            $item
                        )" :name="$item->nama" />
                                    </td>
                                </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-base-content/60">Belum
                                ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection