<?php

namespace Database\Seeders;

use App\Models\MenuMakanan;
use App\Models\PaketCatering;
use Illuminate\Database\Seeder;

/**
 * Data contoh: menu (Makanan, Minuman, Snack) dan paket catering.
 * Aman dijalankan berulang kali (updateOrCreate berdasarkan nama).
 * Jalankan: php artisan db:seed --class=MenuPaketSeeder
 */
class MenuPaketSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // ---------- MAKANAN ----------
            ['Nasi Ayam Bakar',        'Makanan', 25000, 'Nasi putih, ayam bakar bumbu kecap, lalapan, sambal terasi.'],
            ['Nasi Rendang Daging',    'Makanan', 32000, 'Nasi dengan rendang daging sapi empuk khas Minang dan sayur daun singkong.'],
            ['Nasi Ayam Geprek',       'Makanan', 22000, 'Ayam crispy geprek sambal bawang pedas, nasi hangat, dan timun.'],
            ['Nasi Kuning Komplit',    'Makanan', 27000, 'Nasi kuning, ayam suwir, telur dadar, orek tempe, dan kerupuk.'],
            ['Mie Goreng Spesial',     'Makanan', 20000, 'Mie goreng dengan telur, bakso, dan sayuran segar.'],
            ['Soto Ayam Lamongan',     'Makanan', 23000, 'Soto ayam kuah kuning gurih dengan koya, telur, dan soun.'],

            // ---------- MINUMAN ----------
            ['Es Teh Manis',           'Minuman',  5000, 'Teh segar dengan gula asli, disajikan dingin.'],
            ['Es Jeruk Peras',         'Minuman',  8000, 'Jeruk peras asli tanpa pengawet, segar dan manis asam.'],
            ['Jus Alpukat',            'Minuman', 15000, 'Alpukat mentega dengan susu cokelat kental manis.'],
            ['Es Kopi Susu',           'Minuman', 14000, 'Espresso, susu segar, dan gula aren.'],
            ['Lemon Tea',              'Minuman',  9000, 'Teh dengan perasan lemon segar.'],
            ['Air Mineral Botol',      'Minuman',  4000, 'Air mineral kemasan 600 ml.'],

            // ---------- SNACK ----------
            ['Risoles Ragout',         'Snack',    5000, 'Risoles isi ragout ayam dan sayuran, digoreng renyah.'],
            ['Lemper Ayam',            'Snack',    4000, 'Ketan gurih isi ayam suwir berbumbu, dibungkus daun pisang.'],
            ['Pisang Goreng Crispy',   'Snack',    4000, 'Pisang kepok goreng dengan tepung renyah.'],
            ['Kue Lapis Legit Mini',   'Snack',    6000, 'Lapis legit mini dengan aroma rempah.'],
            ['Tahu Isi',               'Snack',    3000, 'Tahu goreng isi sayuran dan wortel, disajikan dengan cabai rawit.'],
            ['Brownies Kukus',         'Snack',    7000, 'Brownies cokelat kukus yang lembut.'],
        ];

        foreach ($menus as [$nama, $kategori, $harga, $deskripsi]) {
            MenuMakanan::updateOrCreate(
                ['nama_menu' => $nama],
                ['kategori' => $kategori, 'harga' => $harga, 'deskripsi' => $deskripsi]
            );
        }

        $pakets = [
            // ---------- PAKET MAKANAN ----------
            ['Paket Nasi Box Hemat',     'Paket Makanan', 28000, 'Nasi, ayam goreng, telur balado, sayur, dan kerupuk. Cocok untuk rapat dan kegiatan kantor.'],
            ['Paket Nasi Box Premium',   'Paket Makanan', 45000, 'Nasi, rendang daging, ayam bakar, sayur, sambal, buah, dan air mineral.'],
            ['Paket Prasmanan 50 Porsi', 'Paket Makanan', 35000, 'Harga per porsi. Prasmanan 5 lauk, 2 sayur, nasi, dan kerupuk, lengkap dengan peralatan saji.'],

            // ---------- PAKET MINUMAN ----------
            ['Paket Minuman Segar',      'Paket Minuman', 15000, 'Pilihan es teh, es jeruk, atau lemon tea untuk setiap tamu (harga per orang).'],
            ['Paket Coffee Break',       'Paket Minuman', 22000, 'Kopi, teh hangat, dan air mineral, termasuk termos dan gelas (harga per orang).'],

            // ---------- PAKET SNACK ----------
            ['Paket Snack Box Rapat',    'Paket Snack',   18000, '2 jenis kue basah, 1 gorengan, dan air mineral dalam kotak.'],
            ['Paket Tea Time',           'Paket Snack',   25000, '3 jenis kue pilihan, teh atau kopi, dan buah potong (harga per orang).'],

            // ---------- PAKET KOMPLIT ----------
            ['Paket Komplit Syukuran',   'Paket Komplit', 55000, 'Nasi box premium, snack, dan minuman untuk acara syukuran atau ulang tahun (harga per orang).'],
            ['Paket Komplit Seminar',    'Paket Komplit', 65000, 'Coffee break pagi, makan siang prasmanan, dan snack sore (harga per orang).'],
        ];

        foreach ($pakets as [$nama, $jenis, $harga, $deskripsi]) {
            PaketCatering::updateOrCreate(
                ['nama_paket' => $nama],
                ['jenis' => $jenis, 'harga' => $harga, 'deskripsi' => $deskripsi]
            );
        }
    }
}
