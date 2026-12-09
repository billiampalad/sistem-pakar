@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <div class="card bg-gradient-to-r from-primary to-emerald-700 text-white shadow-lg">
        <div class="card-body">
            <p class="text-sm text-white/80">Selamat datang,</p>
            <h2 class="text-3xl font-extrabold">{{ auth()->user()->name }}</h2>
            <p class="text-white/90">Ringkasan basis pengetahuan dan konsultasi petani.</p>
        </div>
    </div>

    {{-- Kartu statistik --}}
    @php
        $cards = [
            ['Hama & Penyakit', $stats['penyakit'], 'bug', 'bg-secondary/10 text-secondary'],
            ['Gejala', $stats['gejala'], 'list', 'bg-primary/10 text-primary'],
            ['Aturan (Rule)', $stats['aturan'], 'link', 'bg-accent/25 text-amber-700'],
            ['Total Konsultasi', $stats['konsultasi'], 'clipboard', 'bg-info/10 text-info'],
        ];
    @endphp
    <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $value, $icon, $color])
            <div class="card">
                <div class="card-body flex-row items-center gap-4">
                    <div class="flex size-12 items-center justify-center rounded-xl {{ $color }}">
                        <x-icon :name="$icon" class="size-6" />
                    </div>
                    <div>
                        <p class="text-sm text-base-content/60">{{ $label }}</p>
                        <p class="text-2xl font-extrabold">{{ $value }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Grafik batang sederhana: hama/penyakit terbanyak (lebar batang = persentase) --}}
        <div class="card">
            <div class="card-body">
                <h3 class="flex items-center gap-2 text-lg font-bold">
                    <x-icon name="chart" class="size-5 text-primary" />
                    Hama & Penyakit Terbanyak
                </h3>
                @php $maks = max($teratas->max('konsultasi_count') ?? 1, 1); @endphp
                <div class="mt-2 space-y-4">
                    @forelse ($teratas as $item)
                        <div>
                            <div class="mb-1 flex justify-between text-sm">
                                <span class="font-semibold">{{ $item->nama }}</span>
                                <span>{{ $item->konsultasi_count }} kali</span>
                            </div>
                            <div class="h-3 w-full rounded-full bg-base-200">
                                <div class="h-3 rounded-full bg-gradient-to-r from-primary to-secondary"
                                    style="width: {{ ($item->konsultasi_count / $maks) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-base-content/60">Belum ada konsultasi.</p>
                    @endforelse
                </div>
                <div class="mt-4 flex gap-3 text-sm">
                    <span class="badge badge-soft badge-success">Terdiagnosa: {{ $stats['terdiagnosa'] }}</span>
                    <span class="badge badge-soft badge-warning">Tidak ditemukan: {{ $stats['tidak_ditemukan'] }}</span>
                </div>
            </div>
        </div>

        {{-- Grafik konsultasi 7 hari terakhir --}}
        <div class="card">
            <div class="card-body">
                <h3 class="flex items-center gap-2 text-lg font-bold">
                    <x-icon name="calendar" class="size-5 text-primary" />
                    Konsultasi 7 Hari Terakhir
                </h3>
                @php $maksHari = max($harian->max('jumlah'), 1); @endphp
                <div class="mt-4 grid grid-cols-7 gap-3">
                    {{-- Baris 1: batang (tinggi sebanding jumlah) --}}
                    @foreach ($harian as $hari)
                        <div class="flex h-44 flex-col items-center justify-end gap-1">
                            <span class="text-xs font-semibold">{{ $hari['jumlah'] }}</span>
                            <div class="w-full rounded-t-lg bg-primary/80"
                                style="height: {{ max(($hari['jumlah'] / $maksHari) * 140, 4) }}px"></div>
                        </div>
                    @endforeach
                    {{-- Baris 2: label hari --}}
                    @foreach ($harian as $hari)
                        <span class="text-center text-xs leading-tight text-base-content/60">{{ $hari['label'] }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Konsultasi terbaru --}}
    <div class="card mt-6">
        <div class="card-header flex items-center justify-between">
            <h3 class="card-title">Konsultasi Terbaru</h3>
            <a href="{{ route('admin.konsultasi.index') }}" class="link link-primary link-hover text-sm font-semibold">
                Lihat semua
            </a>
        </div>
        <ul class="divide-y divide-base-content/10">
            @forelse ($terbaru as $item)
                <li class="flex items-center justify-between gap-4 px-6 py-3">
                    <div>
                        <p class="font-semibold">{{ $item->penyakit->nama ?? 'Tidak ditemukan' }}</p>
                        <p class="text-xs text-base-content/60">
                            {{ $item->nama_petani ?: 'Tanpa nama' }} · {{ $item->lokasi ?: '-' }} ·
                            {{ $item->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <a href="{{ route('admin.konsultasi.show', $item) }}" class="btn btn-soft btn-primary btn-sm">
                        Detail
                    </a>
                </li>
            @empty
                <li class="px-6 py-8 text-center text-sm text-base-content/60">Belum ada konsultasi.</li>
            @endforelse
        </ul>
    </div>
@endsection
