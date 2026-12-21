@php $p = $paket ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama Paket</label>
    <input type="text" name="nama_paket" class="form-control"
           value="{{ old('nama_paket', $p?->nama_paket) }}"
           placeholder="Contoh: Paket Sehat Hemat">
</div>

<div class="mb-3">
    <label class="form-label">Jenis</label>
    <select name="jenis" class="form-control">
        <option value="">-- Pilih Jenis --</option>
        @foreach(array_unique(array_filter(['Paket Makanan', 'Paket Minuman', 'Paket Snack', 'Paket Komplit', 'Harian', 'Mingguan', 'Acara', old('jenis', $p?->jenis)])) as $j)
            <option value="{{ $j }}" {{ old('jenis', $p?->jenis) == $j ? 'selected' : '' }}>{{ $j }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" name="harga" class="form-control"
           value="{{ old('harga', $p?->harga) }}" placeholder="Contoh: 25000">
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="4"
              placeholder="Masukkan deskripsi paket">{{ old('deskripsi', $p?->deskripsi) }}</textarea>
</div>

{{-- gambar yang sudah ada (hanya di halaman edit) --}}
@if($p && $p->images->count())
    <div class="mb-3">
        <label class="form-label">Gambar Saat Ini</label>
        <div class="row g-2">
            @foreach($p->images as $img)
                <div class="col-6 col-md-3">
                    <div class="card h-100">
                        <img src="{{ $img->url() }}" class="card-img-top"
                             style="height:120px;object-fit:cover;" alt="Gambar paket">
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

<div class="mb-3">
    <label class="form-label">{{ $p ? 'Tambah Gambar' : 'Gambar Paket' }} (bisa lebih dari 1)</label>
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
