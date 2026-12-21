<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontak - Eliska Catering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme')
</head>
<body class="bg-light">
<nav class="navbar navbar-dark app-nav px-3">
    <a class="navbar-brand" href="{{ route('home') }}">Eliska Catering</a>
    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Home</a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
        @endauth
    </div>
</nav>

<main class="container py-5" style="max-width:640px;">
    <h2 class="mb-1">Hubungi Kami</h2>
    <p class="text-muted">Tulis pertanyaan atau pesan Anda. Kami akan membalas lewat email.</p>

    @include('partials.alert')

    <form method="POST" action="{{ route('kontak.send') }}" class="card shadow-sm card-body">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', auth()->user()->name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Subjek</label>
            <input type="text" name="subjek" class="form-control" value="{{ old('subjek') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Pesan</label>
            <textarea name="pesan" rows="5" class="form-control" required>{{ old('pesan') }}</textarea>
        </div>
        <button class="btn btn-primary">Kirim Pesan</button>
    </form>
</main>
</body>
</html>
