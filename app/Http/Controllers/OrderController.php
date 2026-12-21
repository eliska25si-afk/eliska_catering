<?php

namespace App\Http\Controllers;

use App\Mail\OrderMail;
use App\Models\MenuMakanan;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    // Riwayat pesanan: admin melihat semua, pelanggan hanya miliknya
    public function index()
    {
        $user = auth()->user();

        $orders = Order::with('user')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        return view('order.index', compact('orders'));
    }

    // Form pesan makanan: daftar menu + input jumlah
    public function create()
    {
        $menus = MenuMakanan::with('images')->orderBy('kategori')->orderBy('nama_menu')->get();

        return view('order.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerima'  => 'required|string|max:100',
            'no_hp'          => 'required|string|max:20',
            'alamat'         => 'required|string',
            'tanggal_antar'  => 'required|date|after_or_equal:today',
            'catatan'        => 'nullable|string|max:500',
            'qty'            => 'required|array',
            'qty.*'          => 'nullable|integer|min:0|max:100',
        ]);

        // ambil hanya menu yang qty-nya > 0
        $dipilih = collect($validated['qty'])
            ->map(fn ($q) => (int) $q)
            ->filter(fn ($q) => $q > 0);

        if ($dipilih->isEmpty()) {
            return back()->withInput()->withErrors(['qty' => 'Pilih minimal satu menu (jumlah lebih dari 0).']);
        }

        // harga diambil dari database, BUKAN dari input user
        $menus = MenuMakanan::whereIn('id', $dipilih->keys())->get()->keyBy('id');

        $order = DB::transaction(function () use ($validated, $dipilih, $menus) {
            $total = 0;
            $items = [];

            foreach ($dipilih as $menuId => $qty) {
                $menu = $menus->get($menuId);
                if (! $menu) {
                    continue;
                }
                $subtotal = $menu->harga * $qty;
                $total   += $subtotal;

                $items[] = [
                    'menu_makanan_id' => $menu->id,
                    'nama_menu'       => $menu->nama_menu,
                    'harga'           => $menu->harga,
                    'qty'             => $qty,
                    'subtotal'        => $subtotal,
                ];
            }

            $order = Order::create([
                'kode'          => Order::buatKode(),
                'user_id'       => auth()->id(),
                'nama_penerima' => $validated['nama_penerima'],
                'no_hp'         => $validated['no_hp'],
                'alamat'        => $validated['alamat'],
                'tanggal_antar' => $validated['tanggal_antar'],
                'catatan'       => $validated['catatan'] ?? null,
                'total'         => $total,
                'status'        => 'Menunggu',
            ]);

            $order->items()->createMany($items);

            return $order;
        });

        // Kirim email konfirmasi + struk (pesanan tetap sukses walau email gagal)
        $pesan = 'Pesanan berhasil dibuat. Berikut struk Anda.';
        try {
            $order->load('items', 'user');
            Mail::to($order->user->email)->send(new OrderMail($order));
            $pesan .= ' Struk juga dikirim ke ' . $order->user->email . '.';
        } catch (\Throwable $e) {
            Log::error('Gagal kirim email struk: ' . $e->getMessage());
            $pesan .= ' (Email struk gagal dikirim.)';
        }

        return redirect()->route('order.struk', $order)->with('success', $pesan);
    }

    // Halaman struk (bisa dicetak / simpan PDF lewat browser)
    public function struk(Order $order)
    {
        $this->izinkan($order);
        $order->load('items', 'user');

        return view('order.struk', compact('order'));
    }

    // Hanya pemilik pesanan atau admin yang boleh melihat struk
    private function izinkan(Order $order): void
    {
        $user = auth()->user();

        abort_unless($user->isAdmin() || $order->user_id === $user->id, 403, 'Struk ini bukan milik Anda.');
    }
}
