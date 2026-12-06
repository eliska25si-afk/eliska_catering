@extends('layouts.app')

@section('title', 'Tambah Menu Makanan - Eliska Catering')

@section('content')
<h2>Tambah Menu Makanan</h2>

<div class="card mt-3">
    <div class="card-body">
        {{-- enctype="multipart/form-data" WAJIB untuk upload file --}}
        <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('menu._form')

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
