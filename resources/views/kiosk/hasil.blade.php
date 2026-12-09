@extends('layouts.kiosk')
@section('idle', true)
@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        @if ($konsultasi->status === 'terdiagnosa')
            @php $p = $konsultasi->penyakit; @endphp
            {{-- Hasil diagnosa --}}
            <div class="card overflow-hidden shadow-2xl">
                <div class="bg-gradient-to-r from-secondary to-orange-500 p-8 text-white">
                    <p class="flex items-center gap-2 text-lg font-semibold text-white/90">
                        <x-icon name="check-circle" class="size-6" /> Hasil Diagnosa {{
                $konsultasi->nama_petani ? 'untuk ' . $konsultasi->nama_petani : '' }}
                    </p>
                    <h1 class="mt-2 text-4xl font-extrabold lg:text-5xl">{{ $p->nama }}</h1>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="badge badge-lg border-0 bg-white/20 text-white">{{
                ucfirst($p->jenis) }}</span>
                        <span class="text-white/90 italic">{{ $p->penyebab }}</span>
                    </div>
                </div>
                <div class="card-body grid gap-8 p-8 md:grid-cols-2">
                    <div>
                        <h2 class="mb-2 flex items-center gap-2 text-xl font-extrabold"><x-icon name="info"
                                class="size-6 text-info" /> Tentang</h2>
                        <p class="text-base-content/80">{{ $p->deskripsi }}</p>
                    </div>
                    <div class="rounded-box bg-primary/10 p-5">
                        <h2 class="mb-2 flex items-center gap-2 text-xl font-extrabold textprimary">
                            < x-icon name="shield" class="size-6" /> Saran Pengendalian
                        </h2>
                        <p class="text-base-content/90">{{ $p->pengendalian }}</p>
                    </div>
                </div>
            </div>
            {{-- Gejala yang dijawab YA --}}
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title text-xl">Gejala yang Anda temukan</h2>
                    <ul class="space-y-2">
                        @foreach ($konsultasi->jawaban->where('jawaban', true) as $j)
                            <li class="flex items-start gap-3">
                                <x-icon name="check" class="mt-1 size-5 shrink-0 text-primary" />
                                {{ $j->gejala->nama }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="card shadow-2xl">
                <div class="card-body items-center gap-4 p-10 text-center">
                    <span class="flex size-20 items-center justify-center rounded-full bgwarning/
                    20 text-warning">
                        <x-icon name="warning" class="size-12" />
                    </span>
                    <h1 class="text-3xl font-extrabold">Hama / penyakit belum dapat
                        ditentukan</h1>
                    <p class="max-w-2xl text-base-content/70">
                        Gejala yang Anda jawab tidak cocok dengan aturan yang ada di sistem.
                        Silakan bawa contoh daun ke <strong>Penyuluh Pertanian Lapangan
                            (PPL)</strong> atau petugas POPT terdekat.
                    </p>
                </div>
            </div>
        @endif
        {{-- Fasilitas penjelasan "Bagaimana?" --}}
        <div x-data="{ buka: false }" class="card">
            <div class="card-body">
                <button type="button" @click="buka = !buka" class="flex w-full items-center
        justify-between text-left">
                    <span class="flex items-center gap-2 text-xl font-bold"><x-icon name="link" class="size-6 text-info" />
                        Bagaimana sistem menyimpulkan?</span>
                    <x-icon name="chevron-down" class="size-6 transition" x-bind:class="buka &&
        'rotate-180'" />
                </button>
                <div x-show="buka" x-transition class="mt-4 space-y-2">
                    <p class="text-base text-base-content/70">Sistem menjawab {{ $konsultasi->jumlah_pertanyaan }}
                        pertanyaan dan menguji hipotesis berikut secara berurutan (backward
                        chaining):</p>
                    @foreach ($jejak as $langkah)
                                <div class="flex items-start gap-3 rounded-box p-3 {{ $langkah['hasil']
                        === 'terbukti' ? 'bg-success/10' : 'bg-base-200' }}">
                                    <x-icon :name="$langkah['hasil'] === 'terbukti' ? 'check-circle' :
                            'x-mark'" class="mt-0.5 size-5 shrink-0 {{ $langkah['hasil'] ===
                        'terbukti' ? 'text-success' : 'text-error' }}" />
                                    <span class="text-base"><strong>{{ $langkah['hipotesis'] }}</strong>
                                        — {{ $langkah['alasan'] }}</span>
                                </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 print:hidden">
            <button type="button" onclick="window.print()" class="btn btn-outline btn-lg h-16">
                <x-icon name="printer" class="size-6" /> Cetak Hasil
            </button>
            <a href="{{ route('kiosk.ulang') }}" class="btn btn-primary btn-lg h-16 text-xl">
                <x-icon name="refresh" class="size-6" /> Selesai
            </a>
        </div>
    </div>
@endsection