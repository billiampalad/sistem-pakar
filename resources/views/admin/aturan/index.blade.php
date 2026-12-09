@extends('layouts.admin')
@section('title', 'Aturan (Rule)')
@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">Basis Aturan</h2>
            <p class="text-sm text-base-content/60">Format: IF gejala AND gejala ... THEN
                hama/penyakit.</p>
        </div>
        <a href="{{ route('admin.aturan.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="size-5" /> Tambah Aturan
        </a>
    </div>
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>IF (Gejala)</th>
                        <th>THEN (Kesimpulan)</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aturan as $item)
                                        <tr class="row-hover align-top">
                                            <td><span class="badge badge-soft badge-primary">{{ $item->kode
                        }}</span></td>
                                            <td>
                                                <div class="flex flex-wrap items-center gap-1">
                                                    @foreach ($item->gejala as $g)
                                                                                    <span class="badge badge-outline" title="{{ $g->nama
                                                        }}">{{ $g->kode }}</span>
                                                                                    @if (!$loop->last) <span class="text-xs font-bold textbase-
                                                                                    content/50">AND</span> @endif
                                                    @endforeach
                                                </div>
                                                <ul class="mt-2 list-inside list-disc text-xs text-basecontent/
                        60">
                                                    @foreach ($item->gejala as $g)
                                                        <li>{{ $g->nama }}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>
                                                <span class="badge badge-secondary">{{ $item->penyakit->kode
                        }}</span>
                                                <span class="font-semibold">{{ $item->penyakit->nama }}</span>
                                            </td>
                                            <td class="text-right whitespace-nowrap">
                                                <a href="{{ route('admin.aturan.edit', $item) }}" title="Edit"
                                                    class="btn btn-circle btn-text btn-sm text-warning">
                                                    <x-icon name="pencil" class="size-5" />
                                                </a>
                                                <x-confirm-delete :action="route('admin.aturan.destroy', $item)" :name="'Aturan ' . $item->kode" />
                                            </td>
                                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-base-content/60">Belum
                                ada aturan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection