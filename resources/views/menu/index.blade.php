@extends('layouts.app')

@section('title', 'Data Menu Makanan - Eliska Catering')

@section('content')
<h2>Data Menu Makanan</h2>

<a href="{{ route('menu.create') }}"
   class="btn btn-primary mb-3">

    + Tambah Menu

</a>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>Gambar</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

        @forelse($menus as $menu)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    <img src="{{ $menu->fotoUrl() }}" alt="{{ $menu->nama_menu }}"
                         style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
                    @if($menu->images->count() > 1)
                        <span class="badge bg-secondary">+{{ $menu->images->count() - 1 }}</span>
                    @endif
                    <form action="{{ route('menu.images.store', $menu) }}" method="POST"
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
                    {{ $menu->nama_menu }}
                </td>

                <td>
                    {{ $menu->kategori }}
                </td>

                <td>
                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                </td>

                <td>
                    {{ $menu->deskripsi }}
                </td>

                <td>

                    <a href="{{ route('menu.edit', $menu) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('menu.destroy', $menu) }}"
                          method="POST"
                          class="d-inline">

                        @csrf

                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus menu ini?')">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="7"
                    class="text-center">

                    Belum ada data menu makanan.

                </td>

            </tr>

        @endforelse

    </tbody>

</table>
@endsection