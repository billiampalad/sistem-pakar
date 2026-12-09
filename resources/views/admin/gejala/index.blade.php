@extends('layouts.admin')
@section('title', 'Gejala')
@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">Data Gejala</h2>
            <p class="text-sm text-base-content/60">Fakta yang akan ditanyakan kepada petani.</p>
        </div>
        <a href="{{ route('admin.gejala.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="size-5" /> Tambah Gejala
        </a>
    </div>
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Gejala & Pertanyaan</th>
                        <th>Dipakai</th>
                        <th class="textright">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gejala as $item)
                                        <tr class="row-hover">
                                            <td><span class="badge badge-soft badge-primary">{{ $item->kode
                        }}</span></td>
                                            <td>
                                                <p class="font-semibold">{{ $item->nama }}</p>
                                                <p class="flex items-center gap-1 text-xs text-base-content/60">
                                                    <x-icon name="question" class="size-4 shrink-0" /> {{ $item->pertanyaan }}
                                                </p>
                                            </td>
                                            <td class="whitespace-nowrap">{{ $item->aturan_count }} aturan</td>
                                            <td class="text-right whitespace-nowrap">
                                                <a href="{{ route('admin.gejala.edit', $item) }}" title="Edit"
                                                    class="btn btn-circle btn-text btn-sm text-warning">
                                                    <x-icon name="pencil" class="size-5" />
                                                </a>
                                                <x-confirm-delete :action="route('admin.gejala.destroy', $item)" :name="$item->kode . ' - ' . $item->nama" />
                                            </td>
                                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-base-content/60">Belum
                                ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection