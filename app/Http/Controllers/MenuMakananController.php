<?php

namespace App\Http\Controllers;

use App\Models\MenuImage;
use App\Models\MenuMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuMakananController extends Controller
{
    public function index()
    {
        $menus = MenuMakanan::with('images')->latest()->get();

        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.create');
    }

    // aturan validasi dipakai bersama oleh store & update
    private function rules(): array
    {
        return [
            'nama_menu' => 'required|string|max:100',
            'kategori'  => 'required|string|max:50',
            'harga'     => 'required|integer|min:0',
            'deskripsi' => 'required|string',

            // ===== MULTIPLE UPLOAD =====
            // "images"   -> harus array (name="images[]" di form), maks 5 file
            // "images.*" -> aturan untuk SETIAP file di dalam array
            'images'      => 'nullable|array|max:5',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_images'   => 'nullable|array',
            'delete_images.*' => 'integer',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // data teks -> tabel menu_makanans (tanpa field file)
        $menu = MenuMakanan::create(
            collect($validated)->only(['nama_menu', 'kategori', 'harga', 'deskripsi'])->all()
        );

        // setiap file -> disimpan ke storage, path-nya -> tabel menu_images
        $this->saveImages($request, $menu);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu makanan berhasil ditambahkan.');
    }

    public function edit(MenuMakanan $menu)
    {
        $menu->load('images');

        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, MenuMakanan $menu)
    {
        $validated = $request->validate($this->rules());

        $menu->update(
            collect($validated)->only(['nama_menu', 'kategori', 'harga', 'deskripsi'])->all()
        );

        // hapus gambar lama yang dicentang admin (hanya milik menu ini)
        if (!empty($validated['delete_images'])) {
            $menu->images()
                ->whereIn('id', $validated['delete_images'])
                ->get()
                ->each(function (MenuImage $image) {
                    Storage::disk('public')->delete($image->path);
                    $image->delete();
                });
        }

        // tambah gambar baru (jika ada)
        $this->saveImages($request, $menu);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu makanan berhasil diperbarui.');
    }

    // hapus 1 gambar langsung dari halaman edit
    public function destroyImage(MenuImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $menuId = $image->menu_makanan_id;
        $image->delete();

        return redirect()
            ->route('menu.edit', $menuId)
            ->with('success', 'Gambar berhasil dihapus.');
    }

    public function destroy(MenuMakanan $menu)
    {
        // hapus semua file fisik dulu (baris DB ikut terhapus lewat cascade)
        foreach ($menu->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $menu->delete();

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu makanan berhasil dihapus.');
    }

    // tombol "Tambah Foto" di tabel data
    public function storeImages(Request $request, MenuMakanan $menu)
    {
        $request->validate([
            'images'   => 'required|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $this->saveImages($request, $menu);

        // foto yang baru diupload jadi gambar utama (lihat fotoUrl)
        return redirect()->route('menu.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    private function saveImages(Request $request, MenuMakanan $menu): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        // LOOP: tiap file disimpan, tiap file -> 1 baris di menu_images
        foreach ($request->file('images') as $file) {
            $path = $file->store('menu-images', 'public');

            $menu->images()->create(['path' => $path]);
        }
    }
}
