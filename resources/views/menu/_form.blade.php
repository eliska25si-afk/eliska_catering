@php $m = $menu ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama Menu</label>
    <input type="text" name="nama_menu" class="form-control"
           value="{{ old('nama_menu', $m?->nama_menu) }}"
           placeholder="Contoh: Nasi Ayam Sehat">
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori" class="form-control">
        <option value="">-- Pilih Kategori --</option>
        @foreach(['Makanan', 'Minuman', 'Snack'] as $k)
            <option value="{{ $k }}" {{ old('kategori', $m?->kategori) == $k ? 'selected' : '' }}>{{ $k }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" name="harga" class="form-control"
           value="{{ old('harga', $m?->harga) }}" placeholder="Contoh: 25000">
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="4"
              placeholder="Masukkan deskripsi menu">{{ old('deskripsi', $m?->deskripsi) }}</textarea>
</div>

{{-- gambar yang sudah ada (hanya di halaman edit) --}}
@if($m && $m->images->count())
    <div class="mb-3">
        <label class="form-label">Gambar Saat Ini</label>
        <div class="row g-2">
            @foreach($m->images as $img)
                <div class="col-6 col-md-3">
                    <div class="card h-100">
                        <img src="{{ $img->url() }}" class="card-img-top"
                             style="height:120px;object-fit:cover;" alt="Gambar menu">
                        <div class="card-body p-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       name="delete_images[]" value="{{ $img->id }}"
                                       id="del{{ $img->id }}">
                                <label class="form-check-label small" for="del{{ $img->id }}">Hapus</label>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- MULTIPLE UPLOAD: name="images[]" + atribut multiple --}}
<div class="mb-3">
    <label class="form-label">{{ $m ? 'Tambah Gambar' : 'Gambar Menu' }} (bisa lebih dari 1)</label>
    <input type="file" name="images[]" id="images" class="form-control"
           accept="image/png,image/jpeg,image/webp" multiple>
    <div class="form-text">Maksimal 5 gambar per upload, masing-masing 2 MB (jpg/png/webp).</div>
</div>

<div id="preview" class="d-flex flex-wrap gap-2 mb-3"></div>

<script>
    document.getElementById('images').addEventListener('change', function (e) {
        const box = document.getElementById('preview');
        box.innerHTML = '';
        Array.from(e.target.files).forEach(function (file) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.cssText = 'height:90px;width:90px;object-fit:cover;border-radius:8px;';
            box.appendChild(img);
        });
    });
</script>
