<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uji Tampilan - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-base-200 p-6 font-sans">
    {{-- Komponen "card" dari FlyonUI --}}
    <div class="card w-full max-w-lg shadow-xl">
        <div class="card-body gap-4">
            <span class="badge badge-soft badge-primary">Pertemuan 9</span>
            <h1 class="card-title text-2xl">Uji Tailwind + FlyonUI + Alpine.js</h1>
            <p class="text-base-content/70">
                Jika kartu ini tampil rapi dan tombol di bawah dapat menambah angka,
                berarti Tailwind CSS, FlyonUI, dan Alpine.js sudah terpasang dengan benar.
                Sistem Pakar Cabai Rawit — Pertemuan 9
                Halaman 14
            </p>
            {{-- Alpine.js: data "jumlah" disimpan di x-data --}}
            <div x-data="{ jumlah: 0 }" class="flex items-center gap-4">
                <button type="button" class="btn btn-primary" @click="jumlah++">Tambah</button>
                <button type="button" class="btn btn-secondary btn-soft" @click="jumlah =
0">Reset</button>
                <span class="text-lg">Jumlah klik: <strong x-text="jumlah"></strong></span>
            </div>
            <div class="alert alert-soft alert-success">Database:
                {{ config('database.connections.' . config('database.default') . '.database') }}</div>
        </div>
    </div>
</body>

</html>
