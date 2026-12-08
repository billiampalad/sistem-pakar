@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <div class="card bg-gradient-to-r from-primary to-emerald-700 text-white shadow-lg">
        <div class="card-body">
            <p class="text-sm text-white/80">Selamat datang,</p>
            <h2 class="text-3xl font-extrabold">{{ auth()->user()->name }}</h2>
            <p class="text-white/90">Kelola basis pengetahuan sistem pakar diagnosa hama &
                penyakit daun cabai rawit.</p>
        </div>
    </div>
    {{-- Ringkasan basis pengetahuan --}}
    @php
        $cards = [
            ['Hama & Penyakit', $stats['penyakit'], 'bug', 'bg-secondary/10 text-secondary'],
            ['Gejala', $stats['gejala'], 'list', 'bg-primary/10 text-primary'],
            ['Aturan (Rule)', $stats['aturan'], 'link', 'bg-accent/25 text-amber-700'],
        ];
    @endphp
    <div class="mt-6 grid gap-6 sm:grid-cols-3">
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
    {{-- Daftar aturan dalam bentuk IF ... THEN ... --}}
    <div class="card mt-6">
        <div class="card-header">
            <h3 class="card-title">Basis Aturan</h3>
            <p class="text-sm text-base-content/60">Aturan yang dipakai mesin inferensi backward
                chaining.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Aturan</th>
                        <th>Kesimpulan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aturan as $rule)
                        <tr class="row-hover">
                            <td><span class="badge badge-soft badge-primary">{{ $rule->kode }}</span></td>
                            <td class="font-mono text-sm">{{ $rule->teks }}</td>
                            <td>{{ $rule->penyakit->nama }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
