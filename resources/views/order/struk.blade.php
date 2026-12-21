@extends('layouts.app')

@section('title', 'Struk ' . $order->kode)

@section('content')
<style>
    .struk { max-width: 420px; margin: 0 auto; background: #fff; padding: 24px;
             border: 1px dashed #9ca3af; font-family: 'Courier New', monospace; font-size: 14px; }
    .struk hr { border-top: 1px dashed #6b7280; opacity: 1; }
    .struk table { width: 100%; }
    .struk .r { text-align: right; }
    @media print {
        nav, footer, .no-print, .alert { display: none !important; }
        body { background: #fff !important; }
        .struk { border: none; }
    }
</style>

<div class="struk">
    <div class="text-center">
        <strong style="font-size:18px;">ELISKA CATERING</strong><br>
        Rasa terbaik untuk setiap acara
    </div>
    <hr>
    <table>
        <tr><td>No. Struk</td><td class="r">{{ $order->kode }}</td></tr>
        <tr><td>Tgl Pesan</td><td class="r">{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Tgl Antar</td><td class="r">{{ $order->tanggal_antar->format('d/m/Y') }}</td></tr>
        <tr><td>Penerima</td><td class="r">{{ $order->nama_penerima }}</td></tr>
        <tr><td>No. HP</td><td class="r">{{ $order->no_hp }}</td></tr>
    </table>
    <hr>
    <table>
        @foreach($order->items as $item)
            <tr><td colspan="2">{{ $item->nama_menu }}</td></tr>
            <tr>
                <td>{{ $item->qty }} x {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="r">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <hr>
    <table>
        <tr style="font-size:16px;"><td><strong>TOTAL</strong></td>
            <td class="r"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td></tr>
        <tr><td>Status</td><td class="r">{{ $order->status }}</td></tr>
    </table>
    <hr>
    <div>Alamat antar:<br>{{ $order->alamat }}</div>
    @if($order->catatan)
        <div class="mt-2">Catatan: {{ $order->catatan }}</div>
    @endif
    <hr>
    <div class="text-center">Terima kasih sudah memesan!</div>
</div>

<div class="text-center mt-3 no-print d-flex gap-2 justify-content-center">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary">Riwayat Pesanan</a>
</div>
@endsection
