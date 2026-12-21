<?php

namespace App\Http\Controllers;

use App\Models\MenuMakanan;
use App\Models\Order;
use App\Models\PaketCatering;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = ['user' => $user];

        if ($user->isAdmin()) {
            $data['stats'] = [
                'pelanggan'  => DB::table('pelanggans')->count(),
                'paket'      => DB::table('paket_caterings')->count(),
                'menu'       => DB::table('menu_makanans')->count(),
                'pesanan'    => DB::table('pesanans')->count(),
                'pendapatan' => (int) DB::table('pesanans')->where('status', '!=', 'Dibatalkan')->sum('total_harga'),
                'user'       => User::count(),
                // pesan makanan (fitur order + struk)
                'order'           => DB::table('orders')->count(),
                'pendapatanOrder' => (int) DB::table('orders')->where('status', '!=', 'Dibatalkan')->sum('total'),
            ];

            // 5 pesanan paket terbaru (Query Builder + join)
            $data['pesananTerbaru'] = DB::table('pesanans')
                ->join('pelanggans', 'pelanggans.id', '=', 'pesanans.pelanggan_id')
                ->join('paket_caterings', 'paket_caterings.id', '=', 'pesanans.paket_catering_id')
                ->select(
                    'pesanans.id',
                    'pelanggans.nama as pelanggan',
                    'paket_caterings.nama_paket',
                    'pesanans.tanggal_acara',
                    'pesanans.jumlah_porsi',
                    'pesanans.total_harga',
                    'pesanans.status'
                )
                ->latest('pesanans.created_at')
                ->limit(5)
                ->get();

            // 5 order makanan terbaru
            $data['orderTerbaru'] = Order::with('user')->latest()->limit(5)->get();

            // data grafik
            $data['perStatus']   = DB::table('pesanans')
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $data['menuPerKategori'] = DB::table('menu_makanans')
                ->select('kategori', DB::raw('COUNT(*) as total'))
                ->groupBy('kategori')
                ->pluck('total', 'kategori');

            // 5 menu terlaris dari tabel order_items
            $data['menuTerlaris'] = DB::table('order_items')
                ->select('nama_menu', DB::raw('SUM(qty) as terjual'))
                ->groupBy('nama_menu')
                ->orderByDesc('terjual')
                ->limit(5)
                ->get();
        } else {
            $data['menus']  = MenuMakanan::with('images')->orderBy('nama_menu')->get()->groupBy('kategori');
            $data['pakets'] = PaketCatering::with('images')->latest()->limit(6)->get();
            $data['ordersSaya'] = Order::where('user_id', $user->id)->latest()->limit(3)->get();
            $data['jumlahOrder'] = Order::where('user_id', $user->id)->count();
        }

        return view('dashboard', $data);
    }
}
