@extends('layouts.admin')
@section('title', 'Edit Aturan')
@section('content')
    <div class="card max-w-5xl">
        <div class="card-body">
            <h2 class="card-title mb-4">Edit Aturan {{ $aturan->kode }}</h2>
            <form method="POST" action="{{ route('admin.aturan.update', $aturan) }}">
                @csrf
                @method('PUT')
                @include('admin.aturan._form')
            </form>
        </div>
    </div>
@endsection