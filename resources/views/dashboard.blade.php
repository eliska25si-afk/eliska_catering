@extends('layouts.app')

@section('title', 'Dashboard - Eliska Catering')

@section('content')
@php
    $rp   = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $ikonKategori = ['Makanan' => 'bi-egg-fried', 'Minuman' => 'bi-cup-straw', 'Snack' => 'bi-cookie'];
    $warnaStatus  = ['Menunggu' => 'warning', 'Diproses' => 'info', 'Selesai' => 'success', 'Dibatalkan' => 'danger'];
@endphp

<style>
    .hero {
        background: linear-gradient(120deg, rgba(74,29,18,.93), rgba(194,50,31,.82)),
                    url('{{ asset('catering-services-website-template/img/background-site.jpg') }}') center/cover;
        border-radius: 1.5rem; color: #fff; border-bottom: 5px solid #f59e0b;
        box-shadow: 0 14px 34px rgba(194,50,31,.30); position: relative; overflow: hidden;
    }
    .hero::after {
        content: ''; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px;
        border-radius: 50%; background: rgba(245,158,11,.25);
    }
    main.page .hero h2::after { display: none; }
    .hero .btn-light { color: var(--navy); font-weight: 600; }

    .stat-card { border: 0; border-radius: 1.1rem; color: #fff; position: relative; overflow: hidden;
                 transition: transform .18s, box-shadow .18s; box-shadow: 0 8px 22px rgba(0,0,0,.12); }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(0,0,0,.18); }
    .stat-card .bi-bg { position: absolute; right: -8px; bottom: -14px; font-size: 5.2rem; opacity: .18; }
    .g-blue   { background: linear-gradient(135deg, #c2321f, #e85d2a); }
    .g-orange { background: linear-gradient(135deg, #ea580c, #f59e0b); }
    .g-green  { background: linear-gradient(135deg, #059669, #34d399); }
    .g-purple { background: linear-gradient(135deg, #7c3aed, #a78bfa); }

    .soft-card { border: 0; border-radius: 1.1rem; box-shadow: 0 4px 18px rgba(194,50,31,.08); }
    .money-card { background: linear-gradient(135deg, #ecfdf5, #fff); border-left: 6px solid #10b981; }

    .menu-card { border: 0; border-radius: 1.1rem; overflow: hidden; transition: transform .18s, box-shadow .18s;
                 box-shadow: 0 4px 16px rgba(0,0,0,.08); }
    .menu-card:hover { transform: translateY(-5px); box-shadow: 0 14px 28px rgba(194,50,31,.18); }
    .menu-card img, .menu-card .ph { height: 140px; width: 100%; object-fit: cover; }
    .menu-card .ph { display:flex; align-items:center; justify-content:center; color:#fff; font-size:2.4rem;
                     background: linear-gradient(135deg, #c2321f, #f5a623); }

    .paket-card { border: 0; border-radius: 1.1rem; background: #fff; box-shadow: 0 4px 18px rgba(194,50,31,.10);
                  border-top: 5px solid #f59e0b; transition: transform .18s; }
    .paket-card:hover { transform: translateY(-4px); }

    .cat-pill { border-radius: 2rem; padding: .35rem 1rem; font-weight: 500; }
    .rank { width: 28px; height: 28px; border-radius: 50%; background: #fef3c7; color: #b45309;
            display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem; }
</style>

{{-- ================= HERO ================= --}}
<div class="hero p-4 p-md-5 mb-4">
    <div class="position-relative" style="z-index:1">
        <span class="badge bg-light text-dark mb-2"><i class="bi bi-person-badge"></i> {{ $user->roleLabel() }}</span>
        <h2 class="fw-bold mb-1 text-white">Halo, {{ $user->name }}! 👋</h2>
        <p class="mb-3 opacity-90">
            @if($user->isAdmin())
                Pantau pesanan, paket, menu, dan penjualan Eliska Catering dalam satu tempat.
            @else
                Hidangan lezat untuk setiap acara Anda. Pilih menu favorit, kami antar sampai tujuan.
            @endif
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('order.create') }}" class="btn btn-warning"><i class="bi bi-cart-plus"></i> Pesan Makanan</a>
            <a href="{{ route('order.index') }}" class="btn btn-light"><i class="bi bi-receipt-cutoff"></i>
                {{ $user->isAdmin() ? 'Semua Order' : 'Pesanan Saya' }}</a>
            <a href="{{ route('kontak.show') }}" class="btn btn-outline-light"><i class="bi bi-envelope"></i> Kontak</a>
        </div>
    </div>
</div>

@if($user->isAdmin())
{{-- ================= ADMIN ================= --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Pesanan Paket', $stats['pesanan'],   'bi-receipt',       'g-orange', route('pesanan.index')],
            ['Order Makanan', $stats['order'],     'bi-cart-check',    'g-green',  route('order.index')],
            ['Pelanggan',     $stats['pelanggan'], 'bi-people-fill',   'g-blue',   route('pelanggan.index')],
            ['Menu & Paket',  $stats['menu'] . ' / ' . $stats['paket'], 'bi-egg-fried', 'g-purple', route('menu.index')],
        ];
    @endphp
    @foreach($cards as [$label, $value, $icon, $grad, $link])
        <div class="col-6 col-lg-3">
            <a href="{{ $link }}" class="text-decoration-none">
                <div class="card stat-card {{ $grad }} h-100">
                    <div class="card-body">
                        <div class="small opacity-90">{{ $label }}</div>
                        <div class="fs-2 fw-bold lh-1 mt-1">{{ $value }}</div>
                        <i class="bi {{ $icon }} bi-bg"></i>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card soft-card money-card h-100"><div class="card-body">
            <div class="text-muted small"><i class="bi bi-cash-coin"></i> Pendapatan Pesanan Paket</div>
            <div class="fs-2 fw-bold text-success">{{ $rp($stats['pendapatan']) }}</div>
            <small class="text-muted">Tidak termasuk status Dibatalkan</small>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card soft-card money-card h-100"><div class="card-body">
            <div class="text-muted small"><i class="bi bi-bag-check"></i> Pendapatan Order Makanan</div>
            <div class="fs-2 fw-bold text-success">{{ $rp($stats['pendapatanOrder']) }}</div>
            <small class="text-muted">Dari struk pesan makanan</small>
        </div></div>
    </div>
</div>

{{-- GRAFIK --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-4">
        <div class="card soft-card h-100"><div class="card-body">
            <h5 class="mb-3"><i class="bi bi-pie-chart-fill text-warning"></i> Pesanan per Status</h5>
            @if($perStatus->sum() > 0)
                <canvas id="chartStatus" height="220"></canvas>
            @else
                <div class="text-muted text-center py-5">Belum ada pesanan.</div>
            @endif
        </div></div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card soft-card h-100"><div class="card-body">
            <h5 class="mb-3"><i class="bi bi-bar-chart-fill text-primary"></i> Menu per Kategori</h5>
            @if($menuPerKategori->sum() > 0)
                <canvas id="chartKategori" height="220"></canvas>
            @else
                <div class="text-muted text-center py-5">Belum ada menu.</div>
            @endif
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card soft-card h-100"><div class="card-body">
            <h5 class="mb-3"><i class="bi bi-trophy-fill text-warning"></i> Menu Terlaris</h5>
            @forelse($menuTerlaris as $i => $m)
                <div class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                    <span class="rank">{{ $i + 1 }}</span>
                    <span class="flex-grow-1">{{ $m->nama_menu }}</span>
                    <span class="badge bg-primary">{{ $m->terjual }} terjual</span>
                </div>
            @empty
                <div class="text-muted text-center py-5">Belum ada order makanan.</div>
            @endforelse
        </div></div>
    </div>
</div>

{{-- TABEL TERBARU --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card soft-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Pesanan Paket Terbaru</h5>
                <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-outline-primary">Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Pelanggan</th><th>Paket</th><th class="text-end">Total</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($pesananTerbaru as $p)
                        <tr>
                            <td>{{ $p->pelanggan }}</td>
                            <td>{{ $p->nama_paket }}<div class="text-muted small">{{ $p->jumlah_porsi }} porsi</div></td>
                            <td class="text-end">{{ $rp($p->total_harga) }}</td>
                            <td><span class="badge bg-{{ $warnaStatus[$p->status] ?? 'secondary' }}">{{ $p->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card soft-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0"><i class="bi bi-receipt-cutoff"></i> Order Makanan Terbaru</h5>
                <a href="{{ route('order.index') }}" class="btn btn-sm btn-outline-primary">Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Kode</th><th>Pemesan</th><th class="text-end">Total</th><th>Struk</th></tr></thead>
                    <tbody>
                    @forelse($orderTerbaru as $o)
                        <tr>
                            <td>{{ $o->kode }}</td>
                            <td>{{ $o->user->name }}</td>
                            <td class="text-end">{{ $rp($o->total) }}</td>
                            <td><a href="{{ route('order.struk', $o) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada order.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div></div>
    </div>
</div>

<h5 class="mb-3">Aksi Cepat</h5>
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('pesanan.create') }}" class="btn btn-warning"><i class="bi bi-plus-circle"></i> Pesanan Baru</a>
    <a href="{{ route('menu.create') }}" class="btn btn-outline-primary"><i class="bi bi-egg-fried"></i> Tambah Menu</a>
    <a href="{{ route('paket.create') }}" class="btn btn-outline-primary"><i class="bi bi-box-seam"></i> Tambah Paket</a>
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary"><i class="bi bi-bar-chart-line"></i> Laporan</a>
    <a href="{{ route('users.index') }}" class="btn btn-outline-primary"><i class="bi bi-person-gear"></i> Data User ({{ $stats['user'] }})</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const warna = { Menunggu: '#f59e0b', Diproses: '#e85d2a', Selesai: '#10b981', Dibatalkan: '#ef4444' };

    @if($perStatus->sum() > 0)
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: @json($perStatus->keys()),
            datasets: [{ data: @json($perStatus->values()),
                         backgroundColor: @json($perStatus->keys()).map(s => warna[s] || '#94a3b8') }]
        },
        options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
    });
    @endif

    @if($menuPerKategori->sum() > 0)
    new Chart(document.getElementById('chartKategori'), {
        type: 'bar',
        data: {
            labels: @json($menuPerKategori->keys()),
            datasets: [{ label: 'Jumlah menu', data: @json($menuPerKategori->values()),
                         backgroundColor: ['#c2321f', '#e85d2a', '#f59e0b', '#10b981'], borderRadius: 8 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    @endif
</script>

@else
{{-- ================= PELANGGAN ================= --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat-card g-orange"><div class="card-body">
            <div class="small opacity-90">Pesanan Saya</div>
            <div class="fs-2 fw-bold lh-1 mt-1">{{ $jumlahOrder }}</div>
            <i class="bi bi-bag-check bi-bg"></i>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card g-blue"><div class="card-body">
            <div class="small opacity-90">Menu Tersedia</div>
            <div class="fs-2 fw-bold lh-1 mt-1">{{ $menus->flatten()->count() }}</div>
            <i class="bi bi-egg-fried bi-bg"></i>
        </div></div>
    </div>
</div>

@if($ordersSaya->count())
<div class="card soft-card mb-4"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0"><i class="bi bi-receipt-cutoff"></i> Pesanan Terakhir Saya</h5>
        <a href="{{ route('order.index') }}" class="btn btn-sm btn-outline-primary">Semua</a>
    </div>
    @foreach($ordersSaya as $o)
        <div class="d-flex align-items-center justify-content-between py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
            <div>
                <div class="fw-semibold">{{ $o->kode }}</div>
                <small class="text-muted">Antar {{ $o->tanggal_antar->format('d M Y') }} &middot; {{ $rp($o->total) }}</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-{{ $warnaStatus[$o->status] ?? 'secondary' }}">{{ $o->status }}</span>
                <a href="{{ route('order.struk', $o) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> Struk</a>
            </div>
        </div>
    @endforeach
</div></div>
@endif

<h5 class="mb-3"><i class="bi bi-box-seam-fill text-warning"></i> Paket Catering</h5>
<div class="row g-3 mb-4">
    @forelse($pakets as $paket)
        <div class="col-md-6 col-lg-4">
            <div class="paket-card h-100 overflow-hidden">
                <img src="{{ $paket->fotoUrl() }}" alt="{{ $paket->nama_paket }}" style="width:100%;height:150px;object-fit:cover;">
                <div class="p-3">
                <span class="badge bg-warning text-dark mb-2">{{ $paket->jenis }}</span>
                <h5 class="fw-bold mb-1">{{ $paket->nama_paket }}</h5>
                <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($paket->deskripsi, 95) }}</p>
                <div class="fs-5 fw-bold text-success">{{ $rp($paket->harga) }}</div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border">Paket catering akan segera tersedia.</div></div>
    @endforelse
</div>

@foreach($menus as $kategori => $list)
    <h5 class="mb-3 mt-4"><i class="bi {{ $ikonKategori[$kategori] ?? 'bi-egg-fried' }} text-primary"></i> {{ $kategori }}</h5>
    <div class="row g-3 mb-2">
        @foreach($list as $i => $menu)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card menu-card h-100">
                    <img src="{{ $menu->fotoUrl() }}" alt="{{ $menu->nama_menu }}">
                    <div class="card-body p-2">
                        <div class="fw-semibold small">{{ $menu->nama_menu }}</div>
                        <div class="text-success fw-bold small">{{ $rp($menu->harga) }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endforeach

<div class="text-center my-4">
    <a href="{{ route('order.create') }}" class="btn btn-primary btn-lg"><i class="bi bi-cart-plus"></i> Pesan Sekarang</a>
</div>
@endif
@endsection
