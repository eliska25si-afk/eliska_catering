@extends('layouts.app')

@section('title', 'Edit Paket Catering - Eliska Catering')

@section('content')
<h2>Edit Paket Catering</h2>

<div class="card mt-3">
    <div class="card-body">
        <form action="{{ route('paket.update', $paket) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('paket._form')

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection