@extends('layouts.admin')
@section('title', 'Tambah Gejala')
@section('content')
    <div class="card max-w-4xl">
        <div class="card-body">
            <h2 class="card-title mb-4">Tambah Gejala</h2>
            <form method="POST" action="{{ route('admin.gejala.store') }}">
                @csrf
                @include('admin.gejala._form')
            </form>
        </div>
    </div>
@endsection
