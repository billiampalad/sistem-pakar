@extends('layouts.kiosk')
@section('idle', true)
@section('content')
    <div class="mx-auto max-w-4xl">
        {{-- Nomor pertanyaan --}}
        <div class="mb-6 flex items-center justify-between">
            <span class="badge badge-primary badge-xl">Pertanyaan ke-{{ $nomor }}</span>
            <a href="{{ route('kiosk.ulang') }}" class="btn btn-text btn-lg text-base-content/60">
                <x-icon name="x-mark" class="size-6" /> Batal
            </a>
        </div>
        <div class="card shadow-2xl">
            <div class="card-body gap-8 p-8 lg:p-12">
                <div class="flex items-start gap-5">
                    <span class="flex size-16 shrink-0 items-center justify-center rounded-2xl
        bg-accent/30 text-amber-700">
                        <x-icon name="question" class="size-10" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold tracking-wider text-base-content/50
        uppercase">Perhatikan daun cabai Anda</p>
                        <h1 class="mt-2 text-3xl leading-snug font-extrabold lg:text-4xl">{{
        $gejala->pertanyaan }}</h1>
                    </div>
                </div>
                {{-- Tombol jawaban besar agar mudah disentuh --}}
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([
                            'ya' => ['YA', 'btn-primary', 'check'],
                            'tidak' => [
                                'TIDAK',
                                'btn-secondary',
                                'x-mark'
                            ]
                        ] as $nilai => [$label, $warna, $ikon])
                        <form method="POST" action="{{ route('kiosk.jawab') }}">
                            @csrf
                            <input type="hidden" name="gejala_id" value="{{ $gejala->id }}">
                            <input type="hidden" name="jawaban" value="{{ $nilai }}">
                            <button type="submit" class="btn {{ $warna }} btn-block h-28 text-4xl
                                font-extrabold shadow-lg">
                                <x-icon :name="$ikon" class="size-10" /> {{ $label }}
                            </button>
                        </form>
                    @endforeach
                </div>
                {{-- Fasilitas penjelasan "Mengapa?" (Alpine.js) --}}
                <div x-data="{ buka: false }" class="rounded-box bg-base-200 p-4">
                    <button type="button" @click="buka = !buka" class="flex w-full items-center
        justify-between text-left font-semibold">
                        <span class="flex items-center gap-2"><x-icon name="info" class="size-6
        text-info" /> Mengapa pertanyaan ini diajukan?</span>
                        <x-icon name="chevron-down" class="size-5 transition" x-bind:class="buka
        && 'rotate-180'" />
                    </button>
                    <div x-show="buka" x-transition class="mt-3 space-y-1 text-base text-base-content/80">
                        <p>Sistem sedang membuktikan dugaan <strong>{{ $aturan->penyakit->nama
        }}</strong> menggunakan aturan <strong>{{ $aturan->kode }}</strong>:</p>
                        <p class="font-mono text-sm">{{ $aturan->teks }}</p>
                        <p>Gejala yang ditanyakan: <strong>{{ $gejala->kode }} — {{ $gejala->nama
        }}</strong>.</p>
                    </div>
                </div>
            </div>
        </div>
        @if ($nomor > 1)
            <form method="POST" action="{{ route('kiosk.kembali') }}" class="mt-6">
                @csrf
                <button type="submit" class="btn btn-outline btn-lg">
                    <x-icon name="arrow-left" class="size-6" /> Ubah jawaban sebelumnya
                </button>
            </form>
        @endif
    </div>
@endsection