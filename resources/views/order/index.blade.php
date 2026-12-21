@extends('layouts.app')

@section('title', 'Riwayat Pesanan - Eliska Catering')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">{{ auth()->user()->isAdmin() ? 'Semua Pesanan Makanan' : 'Riwayat Pesanan Saya' }}</h2>
    <a href="{{ route('order.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Pesan Makanan</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode</th>
            @if(auth()->user()->isAdmin()) <th>Pemesan</th> @endif
            <th>Tgl Antar</th>
            <th>Total</th>
            <th>Status</th>
            <th>Struk</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->kode }}</td>
                @if(auth()->user()->isAdmin()) <td>{{ $order->user->name }}</td> @endif
                <td>{{ $order->tanggal_antar->format('d-m-Y') }}</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td><span class="badge text-bg-secondary">{{ $order->status }}</span></td>
                <td><a href="{{ route('order.struk', $order) }}" class="btn btn-outline-primary btn-sm">Lihat Struk</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
