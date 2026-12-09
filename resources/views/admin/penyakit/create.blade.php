@extends('layouts.admin')
@section('title', 'Tambah Hama & Penyakit')
@section('content')
    <div class="card max-w-4xl">
        <div class="card-body">
            <h2 class="card-title mb-4">Tambah Hama & Penyakit</h2>
            <form method="POST" action="{{ route('admin.penyakit.store') }}">
                @csrf
                @include('admin.penyakit._form')
            </form>
        </div>
    </div>
@endsection