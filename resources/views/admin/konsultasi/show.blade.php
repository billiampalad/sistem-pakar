@extends('layouts.admin')
@section('title', 'Detail Konsultasi')
@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Konsultasi #{{ $konsultasi->id }}</h3>
                <dl class="space-y-2 text-sm">
                    <div>
                        <dt class="text-base-content/60">Waktu</dt>
                        <dd class="font-semibold">{{ $konsultasi->created_at->translatedFormat('l, d F Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-base-content/60">Petani</dt>
                        <dd class="font-semibold">{{ $konsultasi->nama_petani ?: 'Tanpa nama' }}</dd>
                    </div>
                    <div>
                        <dt class="text-base-content/60">Lokasi</dt>
                        <dd class="font-semibold">{{ $konsultasi->lokasi ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-base-content/60">Jumlah pertanyaan</dt>
                        <dd class="font-semibold">{{ $konsultasi->jumlah_pertanyaan }}</dd>
                    </div>
                    <div>
                        <dt class="text-base-content/60">Hasil</dt>
                        <dd>
                            @if ($konsultasi->status === 'terdiagnosa')
                                <span class="badge badge-success">{{ $konsultasi->penyakit->nama ?? '-' }}</span>
                                <p class="mt-1 font-mono text-xs">{{ $konsultasi->aturan?->teks }}</p>
                            @else
                                <span class="badge badge-warning">Tidak ditemukan</span>
                            @endif
                        </dd>
                    </div>
                </dl>
                <a href="{{ route('admin.konsultasi.index') }}" class="btn btn-text mt-4 print:hidden">
                    <x-icon name="arrow-left" class="size-5" /> Kembali
                </a>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Jawaban Petani</h3>
                    <div class="overflow-x-auto">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gejala</th>
                                    <th>Jawaban</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($konsultasi->jawaban as $j)
                                    <tr>
                                        <td>{{ $j->urutan }}</td>
                                        <td><strong>{{ $j->gejala->kode }}</strong> — {{ $j->gejala->nama }}</td>
                                        <td>
                                            <span class="badge badge-soft {{ $j->jawaban ? 'badge-success' : 'badge-error' }}">
                                                {{ $j->jawaban ? 'Ya' : 'Tidak' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Jejak Penalaran (Backward Chaining)</h3>
                    <ol class="space-y-2">
                        @foreach ($jejak as $langkah)
                            <li
                                class="flex items-start gap-3 rounded-box p-3 {{ $langkah['hasil'] === 'terbukti' ? 'bg-success/10' : 'bg-base-200' }}">
                                <x-icon :name="$langkah['hasil'] === 'terbukti' ? 'check-circle' : 'x-mark'"
                                    class="mt-0.5 size-5 shrink-0 {{ $langkah['hasil'] === 'terbukti' ? 'text-success' : 'text-error' }}" />
                                <span>
                                    <strong>{{ $langkah['hipotesis'] }}</strong> — {{ $langkah['alasan'] }}
                                </span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection
