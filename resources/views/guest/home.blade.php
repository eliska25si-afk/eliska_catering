<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eliska Catering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="{{ route('home') }}">Eliska Catering</a>
    <div>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
        @endauth
    </div>
</nav>

<main class="container py-5">
    <h2 class="mb-4">Paket Catering</h2>

    <div class="row g-4 mb-5">
        @forelse($pakets as $paket)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">
                    @if($paket->images->count())
                        <img src="{{ $paket->images->first()->url() }}" class="card-img-top"
                             style="height:180px;object-fit:cover;" alt="{{ $paket->nama_paket }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                             style="height:180px;">Belum ada gambar</div>
                    @endif
                    <div class="card-body">
                        <span class="badge bg-info text-dark">{{ $paket->jenis }}</span>
                        <h5 class="card-title mt-2">{{ $paket->nama_paket }}</h5>
                        <p class="fw-bold mb-2">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
                        <a href="{{ route('katalog.paket.show', $paket) }}" class="btn btn-primary btn-sm">
                            Lihat Detail
                            @if($paket->images->count() > 1)({{ $paket->images->count() }} foto)@endif
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada paket.</p>
        @endforelse
    </div>

    <h2 class="mb-4">Menu Kami</h2>

    <div class="row g-4">
        @forelse($menus as $menu)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">
                    {{-- tampilkan gambar pertama; jika belum ada gambar -> placeholder --}}
                    @if($menu->images->count())
                        <img src="{{ $menu->images->first()->url() }}" class="card-img-top"
                             style="height:180px;object-fit:cover;" alt="{{ $menu->nama_menu }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                             style="height:180px;">Belum ada gambar</div>
                    @endif
                    <div class="card-body">
                        <span class="badge bg-warning text-dark">{{ $menu->kategori }}</span>
                        <h5 class="card-title mt-2">{{ $menu->nama_menu }}</h5>
                        <p class="fw-bold mb-2">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                        <a href="{{ route('katalog.show', $menu) }}" class="btn btn-primary btn-sm">
                            Lihat Detail
                            @if($menu->images->count() > 1)({{ $menu->images->count() }} foto)@endif
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada menu.</p>
        @endforelse
    </div>
</main>
</body>
</html>

