@extends('layouts.app')

@section('title', 'Edit Menu Makanan - Eliska Catering')

@section('content')
<h2>Edit Menu Makanan</h2>

<div class="card mt-3">
    <div class="card-body">
        <form action="{{ route('menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('menu._form')

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
