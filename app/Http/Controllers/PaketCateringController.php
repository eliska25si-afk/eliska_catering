<?php

namespace App\Http\Controllers;

use App\Models\PaketCatering;
use App\Models\PaketImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketCateringController extends Controller
{
    public function index()
    {
        $pakets = PaketCatering::with('images')->latest()->get();

        return view('paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('paket.create');
    }

    private function rules(): array
    {
        return [
            'nama_paket' => 'required|string|max:100',
            'jenis'      => 'required|string|max:50',
            'harga'      => 'required|integer|min:0',
            'deskripsi'  => 'required|string',

            // MULTIPLE UPLOAD
            'images'          => 'nullable|array|max:5',
            'images.*'        => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_images'   => 'nullable|array',
            'delete_images.*' => 'integer',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $paket = PaketCatering::create(
            collect($validated)->only(['nama_paket', 'jenis', 'harga', 'deskripsi'])->all()
        );

        $this->saveImages($request, $paket);

        return redirect()
            ->route('paket.index')
            ->with('success', 'Paket catering berhasil ditambahkan.');
    }

    public function edit(PaketCatering $paket)
    {
        $paket->load('images');

        return view('paket.edit', compact('paket'));
    }

    public function update(Request $request, PaketCatering $paket)
    {
        $validated = $request->validate($this->rules());

        $paket->update(
            collect($validated)->only(['nama_paket', 'jenis', 'harga', 'deskripsi'])->all()
        );

        // hapus gambar lama yang dicentang (hanya milik paket ini)
        if (!empty($validated['delete_images'])) {
            $paket->images()
                ->whereIn('id', $validated['delete_images'])
                ->get()
                ->each(function (PaketImage $image) {
                    Storage::disk('public')->delete($image->path);
                    $image->delete();
                });
        }

        $this->saveImages($request, $paket);

        return redirect()
            ->route('paket.index')
            ->with('success', 'Paket catering berhasil diperbarui.');
    }

    public function destroy(PaketCatering $paket)
    {
        // hapus file fisik dulu (baris DB ikut terhapus lewat cascade)
        foreach ($paket->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $paket->delete();

        return redirect()
            ->route('paket.index')
            ->with('success', 'Paket catering berhasil dihapus.');
    }

    // tombol "Tambah Foto" di tabel data
    public function storeImages(Request $request, PaketCatering $paket)
    {
        $request->validate([
            'images'   => 'required|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $this->saveImages($request, $paket);

        // foto yang baru diupload jadi gambar utama (lihat fotoUrl)
        return redirect()->route('paket.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    private function saveImages(Request $request, PaketCatering $paket): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        foreach ($request->file('images') as $file) {
            $path = $file->store('paket-images', 'public');

            $paket->images()->create(['path' => $path]);
        }
    }
}
