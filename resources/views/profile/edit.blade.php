@extends('layouts.app')

@section('title', 'Profil Saya - Eliska Catering')

@section('content')
<h2>Profil Saya</h2>

<div class="card mt-3">
    <div class="card-body">

        <div class="d-flex align-items-center gap-4 mb-4">
            @if($user->photoUrl())
                <img src="{{ $user->photoUrl() }}" alt="Foto profil"
                     class="rounded-circle border"
                     style="width:120px;height:120px;object-fit:cover;">
            @else
                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white"
                     style="width:120px;height:120px;font-size:3rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <div class="text-muted">{{ $user->email }}</div>
                <span class="badge bg-info text-dark">{{ $user->roleLabel() }}</span>
            </div>
        </div>

        {{-- enctype="multipart/form-data" WAJIB agar file ikut terkirim --}}
        <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Ganti Foto Profil</label>
                <input type="file" name="photo" id="photo"
                       class="form-control" accept="image/png,image/jpeg,image/webp">
                <div class="form-text">Format jpg/jpeg/png/webp, maksimal 2 MB.</div>
            </div>

            {{-- preview sebelum diupload --}}
            <img id="preview" class="rounded mb-3 d-none"
                 style="max-height:160px;" alt="Preview">

            <div>
                <button type="submit" class="btn btn-primary">Upload Foto</button>
            </div>
        </form>

        @if($user->photo)
            <form action="{{ route('profile.photo.destroy') }}" method="POST" class="mt-2"
                  onsubmit="return confirm('Hapus foto profil?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Foto</button>
            </form>
        @endif
    </div>
</div>

<script>
    document.getElementById('photo').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const img = document.getElementById('preview');
        if (!file) { img.classList.add('d-none'); return; }
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
    });
</script>
@endsection
