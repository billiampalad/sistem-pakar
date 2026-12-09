@extends('layouts.kiosk')
@section('idle', true)
@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-extrabold">Info Hama & Penyakit Daun Cabai Rawit</h1>
        <a href="{{ route('kiosk.home') }}" class="btn btn-outline btn-lg">
            <x-icon name="arrow-left" class="size-6" /> Kembali
        </a>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        @foreach ($penyakit as $p)
            {{-- Kartu bisa dibuka/tutup untuk melihat saran (Alpine.js) --}}
            <div x-data="{ buka: false }" class="card">
                <div class="card-body">
                    <button type="button" @click="buka = !buka"
                        class="flex w-full items-start justify-between gap-3 text-left">
                        <span>
                            <span
                                class="badge badge-soft {{ $p->jenis === 'hama' ? 'badge-warning' : 'badge-secondary' }}">
                                {{ ucfirst($p->jenis) }}
                            </span>
                            <span class="mt-2 block text-xl font-extrabold">{{ $p->nama }}</span>
                            <span class="block text-sm text-base-content/60 italic">{{ $p->penyebab }}</span>
                        </span>
                        <x-icon name="chevron-down" class="size-6 shrink-0 transition"
                            x-bind:class="buka && 'rotate-180'" />
                    </button>

                    <div x-show="buka" x-transition class="mt-3 space-y-3 text-base">
                        <p>{{ $p->deskripsi }}</p>
                        <p class="rounded-box bg-primary/10 p-3">
                            <strong class="text-primary">Pengendalian:</strong> {{ $p->pengendalian }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
