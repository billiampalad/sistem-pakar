@extends('layouts.admin')
@section('title', 'Edit Hama & Penyakit')
@section('content')
    <div class="card max-w-4xl">
        <div class="card-body">
            <h2 class="card-title mb-4">Edit {{ $penyakit->nama }}</h2>
            <form method="POST" action="{{ route('admin.penyakit.update', $penyakit) }}">
                @csrf
                @method('PUT')
                @include('admin.penyakit._form')
            </form>
        </div>
    </div>
@endsection