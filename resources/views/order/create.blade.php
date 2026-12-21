@extends('layouts.app')

@section('title', 'Pesan Makanan - Eliska Catering')

@section('content')
<style>
    .food-card { border:0; border-radius:1.1rem; overflow:hidden; background:#fff; box-shadow:0 4px 16px rgba(0,0,0,.08);
                 transition:transform .18s, box-shadow .18s, outline-color .18s; outline:3px solid transparent; }
    .food-card:hover { transform:translateY(-4px); box-shadow:0 12px 26px rgba(194,50,31,.18); }
    .food-card.dipilih { outline-color:#f59e0b; }
    .food-img { position:relative; height:150px; overflow:hidden; }
    .food-img img { width:100%; height:100%; object-fit:cover; }
    .price-tag { position:absolute; right:10px; bottom:10px; background:#fff; color:#15803d; font-weight:700;
                 border-radius:2rem; padding:.15rem .7rem; font-size:.85rem; box-shadow:0 3px 8px rgba(0,0,0,.2); }
    .cat-badge { position:absolute; left:10px; top:10px; border-radius:2rem; padding:.2rem .7rem; font-size:.7rem; font-weight:600; color:#fff; }
    .cat-Makanan { background:#ea580c; } .cat-Minuman { background:#e85d2a; } .cat-Snack { background:#a855f7; }
    .stepper { display:flex; align-items:center; justify-content:center; gap:.4rem; }
    .stepper button { width:34px; height:34px; border-radius:50%; border:0; font-weight:700; font-size:1.1rem; line-height:1; }
    .stepper .minus { background:#e2e8f0; color:#334155; }
    .stepper .plus  { background:#c2321f; color:#fff; }
    .stepper input { width:54px; text-align:center; border:1px solid #efd3b0; border-radius:.6rem; padding:.3rem 0; font-weight:600; }
    .cat-btn { border-radius:2rem; padding:.4rem 1.1rem; font-weight:500; border:2px solid #c2321f; color:#c2321f; background:#fff; }
    .cat-btn.active, .cat-btn:hover { background:#c2321f; color:#fff; }
    .cart-box { position:sticky; top:84px; }
    .cart-line { display:flex; justify-content:space-between; font-size:.88rem; padding:.2rem 0; border-bottom:1px dashed #e2e8f0; }
</style>

<h2 class="mb-3"><i class="bi bi-cart-plus"></i> Pesan Makanan</h2>

<form method="POST" action="{{ route('order.store') }}">
    @csrf
    <div class="row g-4">
        {{-- ============ DAFTAR MENU ============ --}}
        <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2 mb-3" id="filterKategori">
                <button type="button" class="cat-btn active" data-k="">Semua</button>
                @foreach($menus->pluck('kategori')->unique() as $k)
                    <button type="button" class="cat-btn" data-k="{{ $k }}">
                        <i class="bi {{ ['Makanan'=>'bi-egg-fried','Minuman'=>'bi-cup-straw','Snack'=>'bi-cookie'][$k] ?? 'bi-dot' }}"></i> {{ $k }}
                    </button>
                @endforeach
            </div>

            <div class="row g-3">
                @forelse($menus as $menu)
                    <div class="col-6 col-md-4 menu-item" data-kategori="{{ $menu->kategori }}">
                        <div class="food-card h-100 d-flex flex-column" id="card-{{ $menu->id }}">
                            <div class="food-img">
                                <img src="{{ $menu->fotoUrl() }}" alt="{{ $menu->nama_menu }}" loading="lazy">
                                <span class="cat-badge cat-{{ $menu->kategori }}">{{ $menu->kategori }}</span>
                                <span class="price-tag">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="fw-bold mb-1">{{ $menu->nama_menu }}</div>
                                <div class="text-muted small flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($menu->deskripsi, 60) }}</div>
                                <div class="stepper">
                                    <button type="button" class="minus" data-id="{{ $menu->id }}">&minus;</button>
                                    <input type="number" min="0" max="100" name="qty[{{ $menu->id }}]"
                                           value="{{ old('qty.' . $menu->id, 0) }}" class="qty-input"
                                           data-id="{{ $menu->id }}" data-nama="{{ $menu->nama_menu }}" data-harga="{{ $menu->harga }}">
                                    <button type="button" class="plus" data-id="{{ $menu->id }}">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-light border">Belum ada menu.</div></div>
                @endforelse
            </div>
        </div>

        {{-- ============ KERANJANG + DATA PENGIRIMAN ============ --}}
        <div class="col-lg-4">
            <div class="card cart-box">
                <div class="card-header fw-semibold bg-white"><i class="bi bi-bag"></i> Ringkasan Pesanan</div>
                <div class="card-body">
                    <div id="cartLines" class="mb-2"><div class="text-muted small">Belum ada menu dipilih.</div></div>
                    <div class="d-flex justify-content-between fs-5 fw-bold mb-3">
                        <span>Total</span><span id="total" class="text-success">Rp 0</span>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small mb-1">Nama Penerima</label>
                        <input type="text" name="nama_penerima" class="form-control" value="{{ old('nama_penerima', auth()->user()->name) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat') }}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Tanggal Antar</label>
                        <input type="date" name="tanggal_antar" class="form-control" min="{{ now()->toDateString() }}" value="{{ old('tanggal_antar') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small mb-1">Catatan (opsional)</label>
                        <textarea name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-bag-check"></i> Pesan Sekarang</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    const inputs  = document.querySelectorAll('.qty-input');
    const cartEl  = document.getElementById('cartLines');
    const totalEl = document.getElementById('total');
    const rp = n => 'Rp ' + n.toLocaleString('id-ID');

    // hitung total di browser (hanya tampilan; harga asli dihitung ulang di server)
    function hitung() {
        let total = 0, html = '';
        inputs.forEach(i => {
            const q = Math.max(0, parseInt(i.value) || 0);
            document.getElementById('card-' + i.dataset.id).classList.toggle('dipilih', q > 0);
            if (q > 0) {
                const sub = q * parseInt(i.dataset.harga);
                total += sub;
                html += `<div class="cart-line"><span>${q} x ${i.dataset.nama}</span><span>${rp(sub)}</span></div>`;
            }
        });
        cartEl.innerHTML = html || '<div class="text-muted small">Belum ada menu dipilih.</div>';
        totalEl.textContent = rp(total);
    }

    function ubah(id, delta) {
        const i = document.querySelector('.qty-input[data-id="' + id + '"]');
        i.value = Math.min(100, Math.max(0, (parseInt(i.value) || 0) + delta));
        hitung();
    }
    document.querySelectorAll('.plus').forEach(b => b.addEventListener('click', () => ubah(b.dataset.id, 1)));
    document.querySelectorAll('.minus').forEach(b => b.addEventListener('click', () => ubah(b.dataset.id, -1)));
    inputs.forEach(i => i.addEventListener('input', hitung));
    hitung();

    // filter kategori
    document.querySelectorAll('#filterKategori .cat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#filterKategori .cat-btn').forEach(b => b.classList.toggle('active', b === btn));
            document.querySelectorAll('.menu-item').forEach(c => {
                c.style.display = (!btn.dataset.k || c.dataset.kategori === btn.dataset.k) ? '' : 'none';
            });
        });
    });
</script>
@endsection
