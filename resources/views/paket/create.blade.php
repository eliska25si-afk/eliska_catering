@extends('layouts.app')

@section('title', 'Tambah Paket Catering - Eliska Catering')

@section('content')
<h2>Tambah Paket Catering</h2>

<div class="card mt-3">
    <div class="card-body">
        <form action="{{ route('paket.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('paket._form')

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
