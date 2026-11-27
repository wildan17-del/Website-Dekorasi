@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk')
@section('page_title', 'Pesanan Masuk')

@section('sidebar')
    <a class="side-link" href="{{ route('vendor.dashboard') }}">Beranda Dashboard</a>
    <div class="nav-section">Katalog</div>
    <a class="side-link" href="{{ route('vendor.decorations.index') }}">Dekorasi Saya</a>
    <a class="side-link" href="{{ route('vendor.packages.index') }}">Paket & Harga</a>
    <div class="nav-section">Operasional</div>
    <a class="side-link active" href="{{ route('vendor.bookings.index') }}">Pesanan Masuk</a>
    <a class="side-link" href="{{ route('vendor.consultations.index') }}">Konsultasi</a>
    <div class="nav-section">Akun</div>
    <a class="side-link" href="{{ route('vendor.profile') }}">Profil Bisnis</a>
@endsection

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('vendor.bookings.index') }}" class="btn btn-sm {{ !$status ? 'btn-gold' : 'btn-outline-gold' }}">Semua</a>
    @foreach (['pending', 'accepted', 'completed', 'rejected', 'cancelled'] as $s)
        <a href="{{ route('vendor.bookings.index', ['status' => $s]) }}" class="btn btn-sm {{ $status === $s ? 'btn-gold' : 'btn-outline-gold' }}">{{ $s }}</a>
    @endforeach
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Paket</th><th>Tanggal Acara</th><th>Total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->booking_code }}</strong></td>
                        <td>{{ $booking->customer_name }}<br><small class="text-muted">{{ $booking->phone ?: '-' }}</small></td>
                        <td>{{ $booking->package->name ?? '-' }}</td>
                        <td>{{ $booking->wedding_date->format('d M Y') }}</td>
                        <td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @php $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary']; @endphp
                            <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }}">{{ $booking->status }}</span>
                        </td>
                        <td><a href="{{ route('vendor.bookings.show', $booking) }}" class="btn btn-sm btn-pink">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada pesanan dengan status ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
