<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $menu->nama_menu }} - Eliska Catering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme')
</head>
<body class="bg-light">
<nav class="navbar navbar-dark app-nav px-3">
    <a class="navbar-brand" href="{{ route('home') }}">Eliska Catering</a>
</nav>

<main class="container py-5">
    <a href="{{ route('home') }}" class="btn btn-secondary btn-sm mb-3">&laquo; Kembali</a>

    <div class="row g-4">
        <div class="col-md-6">
            {{-- MULTIPLE IMAGES: loop semua gambar menu -> carousel --}}
            @if($menu->images->count())
                <div id="menuCarousel" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($menu->images as $img)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img src="{{ $img->url() }}" class="d-block w-100"
                                     style="height:380px;object-fit:cover;" alt="{{ $menu->nama_menu }}">
                            </div>
                        @endforeach
                    </div>
                    @if($menu->images->count() > 1)
                        <button class="carousel-control-prev" type="button"
                                data-bs-target="#menuCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button"
                                data-bs-target="#menuCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @else
                <img src="{{ $menu->fotoUrl() }}" class="d-block w-100 rounded shadow-sm"
                     style="height:380px;object-fit:cover;" alt="{{ $menu->nama_menu }}">
            @endif
        </div>

        <div class="col-md-6">
            <span class="badge bg-warning text-dark">{{ $menu->kategori }}</span>
            <h2 class="mt-2">{{ $menu->nama_menu }}</h2>
            <h4 class="text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h4>
            <p class="mt-3">{{ $menu->deskripsi }}</p>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
