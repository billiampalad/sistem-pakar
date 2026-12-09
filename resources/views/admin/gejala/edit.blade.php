@extends('layouts.admin')
@section('title', 'Edit Gejala')
@section('content')
    <div class="card max-w-4xl">
        <div class="card-body">
            <h2 class="card-title mb-4">Edit {{ $gejala->nama }}</h2>
            <form method="POST" action="{{ route('admin.gejala.update', $gejala) }}">
                @csrf
                @method('PUT')
                @include('admin.gejala._form')
            </form>
        </div>
    </div>
@endsection
