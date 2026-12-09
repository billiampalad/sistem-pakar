@extends('layouts.admin')
@section('title', 'Tambah Aturan')
@section('content')
    <div class="card max-w-5xl">
        <div class="card-body">
            <h2 class="card-title mb-4">Tambah Aturan</h2>
            <form method="POST" action="{{ route('admin.aturan.store') }}">
                @csrf
                @include('admin.aturan._form')
            </form>
        </div>
    </div>
@endsection