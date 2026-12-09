<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- select-none: teks tidak terseleksi saat layar disentuh berkali-kali --}}

<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-base-100 to-red-50 font-sans
text-lg antialiased select-none">
    {{-- ================= HEADER KIOSK ================= --}}
    <header class="bg-primary text-primary-content shadow-lg">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ route('kiosk.home') }}" class="flex items-center gap-3">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-white/15">
                    <x-icon name="leaf" class="size-7" />
                </span>
                <span class="leading-tight">
                    <span class="block text-xl font-extrabold">Klinik Tanaman Cabai Rawit</span>
                    <span class="block text-sm text-white/80">Sistem Pakar Diagnosa Hama &
                        Penyakit Daun</span>
                </span>
            </a>
            {{-- Jam digital (Alpine.js) --}}
            <div x-data="{ jam: '', perbarui() { this.jam = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) } }" x-init="perbarui(); setInterval(() => perbarui(), 1000)"
                class="hidden text-right sm:block">
                <p class="text-3xl font-extrabold tabular-nums" x-text="jam"></p>
                <p class="text-sm text-white/80">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-6 py-8">
        @yield('content')
    </main>
    {{-- ================= TIMER OTOMATIS (MODE KIOSK) =================
    Jika layar tidak disentuh selama 90 detik, muncul hitung mundur 10 detik,
    lalu kiosk kembali ke layar awal agar siap dipakai petani berikutnya. --}}
    @hasSection('idle')
        <div x-data="{
            diam: 0, hitung: 10, peringatan: false,
            reset() { this.diam = 0; this.peringatan = false; this.hitung = 10 },
            }" x-init="setInterval(() => {
            diam++;
            if (diam >= 90) { peringatan = true; hitung--; }
            if (hitung <= 0) { window.location = @js(route('kiosk.ulang')) }
            }, 1000)" @click.window="reset()" @touchstart.window="reset()" @keydown.window="reset()">
            <div x-show="peringatan" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex
            items-center justify-center bg-black/60 p-6">
                <div class="card w-full max-w-md text-center shadow-2xl">
                    <div class="card-body items-center gap-4">
                        <x-icon name="clock" class="size-14 text-warning" />
                        <h2 class="text-2xl font-extrabold">Masih di sana?</h2>
                        <p>Layar akan kembali ke awal dalam <strong class="text-3xl text-secondary" x-text="hitung"></strong>
                            detik.</p>
                        <button type="button" class="btn btn-primary btn-lg btn-block">Saya masih
                            di sini</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</body>

</html>