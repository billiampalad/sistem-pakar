<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-primary via-emerald-700 to-secondary font-sans
antialiased">
    <div class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center text-white">
                <div
                    class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bgwhite/
15 ring-1 ring-white/30">
                    <x-icon name="leaf" class="size-8" />
                </div>
                <h1 class="text-2xl font-extrabold">Sistem Pakar Cabai Rawit</h1>
                <p class="mt-1 text-sm text-white/80">Masuk sebagai administrator / pakar</p>
            </div>
            {{-- Komponen "card" FlyonUI --}}
            <div class="card shadow-2xl">
                <div class="card-body gap-5 p-8">
                    @if (session('success'))
                        <div class="alert alert-soft alert-success flex items-center gap-3 textsm">
                            <x-icon name="check-circle" class="size-5 shrink-0" /> {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-soft alert-error flex items-start gap-3 text-sm" role="alert">
                            <x-icon name="warning" class="size-5 shrink-0" />
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="label-text font-semibold">Email</label>
                            <div class="input items-center gap-2">
                                <x-icon name="envelope" class="size-5 shrink-0 text-basecontent/
50" />
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                    autofocus class="grow" placeholder="admin@pakar.test">
                            </div>
                        </div>
                        {{-- Alpine.js: tombol lihat/sembunyikan password --}}
                        <div x-data="{ show: false }">
                            <label for="password" class="label-text fontsemibold">
                                Password</label>
                            <div class="input items-center gap-2">
                                <x-icon name="lock" class="size-5 shrink-0 text-base-content/50" />
                                <input id="password" name="password" required class="grow"
                                    :type="show ? 'text' : 'password'" type="password" placeholder="••••••••">
                                <button type="button" @click="show = !show"
                                    class="text-basecontent/
50 hover:text-primary" aria-label="Lihat password">
                                    <x-icon name="eye" class="size-5" x-show="!show" />
                                    <x-icon name="eye-slash" class="size-5" x-show="show" x-cloak />
                                </button>
                            </div>
                        </div>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="remember" class="checkbox checkboxprimary
checkbox-sm">
                            <span class="label-text">Ingat saya</span>
                        </label>
                        <button type="submit" class="btn btn-primary btn-block btnlg">
                            Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
