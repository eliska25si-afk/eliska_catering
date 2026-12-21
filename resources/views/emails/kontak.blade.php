<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; background:#f3f4f6; padding:24px;">
    <div style="max-width:560px; margin:auto; background:#fff; border-radius:12px; padding:28px;">
        <h2 style="color:#0b2a5b; margin-top:0;">Pesan baru dari form Kontak</h2>
        <table style="width:100%; font-size:14px;" cellpadding="6">
            <tr><td style="width:90px;">Nama</td><td>{{ $data['nama'] }}</td></tr>
            <tr><td>Email</td><td>{{ $data['email'] }}</td></tr>
            <tr><td>Subjek</td><td>{{ $data['subjek'] }}</td></tr>
        </table>
        <hr style="border:none; border-top:1px solid #e5e7eb;">
        <p style="white-space:pre-line; font-size:14px;">{{ $data['pesan'] }}</p>
        <p style="font-size:12px; color:#9ca3af;">Tekan "Balas" untuk membalas langsung ke {{ $data['email'] }}.</p>
    </div>
</body>
</html>
