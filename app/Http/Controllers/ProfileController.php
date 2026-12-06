<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    // ===== SINGLE FILE UPLOAD =====
    public function updatePhoto(Request $request)
    {
        // 1. Validasi: wajib ada, harus gambar, tipe tertentu, maks 2 MB
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.mimes'    => 'Format foto harus jpg, jpeg, png, atau webp.',
            'photo.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();

        // 2. Hapus foto lama (jika ada) supaya storage tidak menumpuk
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        // 3. Simpan file ke storage/app/public/profile-photos (nama acak otomatis)
        $path = $request->file('photo')->store('profile-photos', 'public');

        // 4. Simpan PATH-nya saja ke database (bukan file-nya)
        $user->update(['photo' => $path]);

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function destroyPhoto(Request $request)
    {
        $user = $request->user();

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
            $user->update(['photo' => null]);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }
}
