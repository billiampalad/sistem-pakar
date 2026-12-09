@extends('layouts.kiosk')
@section('content')
    <div class="grid items-center gap-8 lg:grid-cols-2">
        {{-- Sambutan --}}
        <div>
            <span class="badge badge-soft badge-secondary badge-lg">Untuk Petani Cabai
                Rawit</span>
            <h1 class="mt-4 text-4xl leading-tight font-extrabold text-base-content lg:text-5xl">
                Daun cabai Anda bermasalah?
                <span class="text-primary">Cek di sini.</span>
            </h1>
            <p class="mt-4 text-xl text-base-content/70">
                Jawab beberapa pertanyaan sederhana dengan menyentuh tombol <strong>YA</strong>
                atau <strong>TIDAK</strong>.
                Sistem akan menelusuri gejala dan memberikan saran pengendalian.
            </p>
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                @foreach ([
                        ['1', 'Jawab pertanyaan', 'question'],
                        [
                            '2',
                            'Sistem menelusuri',
                            'link'
                        ],
                        ['3', 'Lihat hasil & saran', 'shield']
                    ] as [$no, $teks, $ikon])
                    <div class="card bg-base-100/80">
                        <div class="card-body items-center p-4 text-center">
                            <span class="flex size-12 items-center justify-center rounded-full
                            bg-primary/10 text-primary">
                                <x-icon :name="$ikon" class="size-6" />
                            </span>
                            <p class="text-base font-semibold">{{ $no }}. {{ $teks }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        {{-- Form mulai --}}
        <div class="card shadow-2xl">
            <div class="card-body gap-5 p-8">
                <h2 class="text-2xl font-extrabold">Mulai Diagnosa</h2>
                <form method="POST" action="{{ route('kiosk.mulai') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="nama_petani" class="label-text text-base font-semibold">Nama
                            <span class="font-normal text-base-content/50">(boleh dikosongkan)</span></label>
                        <input id="nama_petani" name="nama_petani" class="input input-xl" placeholder="Contoh: Pak Budi"
                            autocomplete="off">
                    </div>
                    <div>
                        <label for="lokasi" class="label-text text-base font-semibold">Desa /
                            Lokasi Kebun <span class="font-normal text-base-content/50">(boleh dikosongkan)</span></label>
                        <input id="lokasi" name="lokasi" class="input input-xl" placeholder="Contoh: Desa Sukamaju"
                            autocomplete="off">
                    </div>
                    <button type="submit" class="btn btn-primary btn-xl btn-block h-20 text-2xl">
                        <x-icon name="leaf" class="size-8" /> Mulai Diagnosa
                    </button>
                </form>
                <a href="{{ route('kiosk.info') }}" class="btn btn-secondary btn-soft btn-lg btn-block">
                    <x-icon name="info" class="size-6" /> Info Hama & Penyakit
                </a>
            </div>
        </div>
    </div>
@endsection