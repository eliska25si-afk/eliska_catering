@extends('layouts.app')

@section('title', 'Data Paket Catering - Eliska Catering')

@section('content')
<h2>Data Paket Catering</h2>

<a href="{{ route('paket.create') }}"
   class="btn btn-primary mb-3">

    + Tambah Paket

</a>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Paket</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

        @forelse($pakets as $paket)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    <img src="{{ $paket->fotoUrl() }}" alt="{{ $paket->nama_paket }}"
                         style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
                    @if($paket->images->count() > 1)
                        <span class="badge bg-secondary">+{{ $paket->images->count() - 1 }}</span>
                    @endif
                    <form action="{{ route('paket.images.store', $paket) }}" method="POST"
                          enctype="multipart/form-data" class="mt-1">
                        @csrf
                        <label class="btn btn-outline-primary btn-sm">
                            + Tambah Foto
                            <input type="file" name="images[]" accept="image/png,image/jpeg,image/webp"
                                   multiple hidden onchange="this.form.submit()">
                        </label>
                    </form>
                </td>

                <td>
                    {{ $paket->nama_paket }}
                </td>

                <td>
                    {{ $paket->jenis }}
                </td>

                <td>
                    Rp {{ number_format($paket->harga, 0, ',', '.') }}
                </td>

                <td>
                    {{ $paket->deskripsi }}
                </td>

                <td>

                    <a href="{{ route('paket.edit', $paket) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('paket.destroy', $paket) }}"
                          method="POST"
                          class="d-inline">

                        @csrf

                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus paket ini?')">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="7"
                    class="text-center">

                    Belum ada data paket catering.

                </td>

            </tr>

        @endforelse

    </tbody>

</table>
@endsection