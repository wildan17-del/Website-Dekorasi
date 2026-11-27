@extends('layouts.dashboard')

@section('title', 'Pesanan & Transaksi')
@section('page_title', 'Pesanan & Transaksi')

@section('sidebar')
    <a class="side-link" href="{{ route('admin.dashboard') }}">Beranda & Laporan</a>
    <div class="nav-section">Manajemen</div>
    <a class="side-link" href="{{ route('admin.users.index') }}">Data Pengguna</a>
    <a class="side-link" href="{{ route('admin.vendors.index') }}">Data Vendor</a>
    <a class="side-link" href="{{ route('admin.decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('admin.packages.index') }}">Paket & Harga</a>
    <a class="side-link active" href="{{ route('admin.bookings.index') }}">Pesanan & Transaksi</a>
@endsection

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm {{ !$status ? 'btn-gold' : 'btn-outline-gold' }}">Semua</a>
    @foreach (['pending', 'accepted', 'completed', 'rejected', 'cancelled'] as $s)
        <a href="{{ route('admin.bookings.index', ['status' => $s]) }}" class="btn btn-sm {{ $status === $s ? 'btn-gold' : 'btn-outline-gold' }}">{{ $s }}</a>
    @endforeach
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="d-flex gap-2 ms-auto">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari kode pesanan...">
        <button class="btn btn-sm btn-pink">Cari</button>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Vendor</th><th>Paket</th><th>Total</th><th>DP</th><th>Bayar</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    @php
                        $paidCount = $booking->payments->where('status', 'paid')->count();
                        $totalCount = $booking->payments->count();
                    @endphp
                    <tr>
                        <td><strong>{{ $booking->booking_code }}</strong></td>
                        <td>{{ $booking->user->name ?? '-' }}</td>
                        <td>{{ $booking->vendor->shop_name ?? '-' }}</td>
                        <td>{{ $booking->package->name ?? '-' }}</td>
                        <td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $paidCount === $totalCount ? 'bg-success' : ($paidCount > 0 ? 'bg-warning text-dark' : 'bg-secondary') }}">{{ $paidCount }}/{{ $totalCount }}</span></td>
                        <td>
                            @php $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary']; @endphp
                            <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }}">{{ $booking->status }}</span>
                        </td>
                        <td><a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-pink">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Tidak ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $bookings->links() }}</div>
</div>
@endsection
