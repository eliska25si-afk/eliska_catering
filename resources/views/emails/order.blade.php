<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; background:#f3f4f6; padding:24px;">
    <div style="max-width:560px; margin:auto; background:#fff; border-radius:12px; padding:28px;">
        <h2 style="color:#0b2a5b; margin-top:0;">Terima kasih, {{ $order->nama_penerima }}!</h2>
        <p>Pesanan Anda di <strong>Eliska Catering</strong> sudah kami terima. Berikut struknya:</p>

        <table style="width:100%; font-size:14px; margin-bottom:12px;" cellpadding="4">
            <tr><td>No. Struk</td><td style="text-align:right;"><strong>{{ $order->kode }}</strong></td></tr>
            <tr><td>Tanggal Pesan</td><td style="text-align:right;">{{ $order->created_at->format('d M Y H:i') }}</td></tr>
            <tr><td>Tanggal Antar</td><td style="text-align:right;">{{ $order->tanggal_antar->format('d M Y') }}</td></tr>
            <tr><td>Status</td><td style="text-align:right;">{{ $order->status }}</td></tr>
        </table>

        <table style="width:100%; border-collapse:collapse; font-size:14px;" cellpadding="8">
            <thead>
                <tr style="background:#f3f4f6; text-align:left;">
                    <th>Menu</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <td>{{ $item->nama_menu }}<br>
                            <small style="color:#6b7280;">Rp {{ number_format($item->harga, 0, ',', '.') }}</small></td>
                        <td style="text-align:center;">{{ $item->qty }}</td>
                        <td style="text-align:right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="text-align:right;"><strong>TOTAL</strong></td>
                    <td style="text-align:right;"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>

        <p style="font-size:14px; margin-top:18px;">
            <strong>Alamat antar:</strong><br>{{ $order->alamat }}<br>
            <small>{{ $order->nama_penerima }} &middot; {{ $order->no_hp }}</small>
        </p>

        @if($order->catatan)
            <p style="font-size:14px;"><strong>Catatan:</strong> {{ $order->catatan }}</p>
        @endif

        <p style="text-align:center; margin:24px 0 0;">
            <a href="{{ route('order.struk', $order) }}"
               style="background:#1d4ed8; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none;">
                Lihat / Cetak Struk
            </a>
        </p>
    </div>
</body>
</html>
