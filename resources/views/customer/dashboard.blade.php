@extends('layouts.dashboard')

@section('title', 'Dashboard Customer')
@section('page_title', 'Dashboard Customer')

@section('sidebar')
    <a class="side-link active" href="{{ route('customer.dashboard') }}">Beranda Dashboard</a>
    <a class="side-link" href="{{ route('customer.designs.index') }}">Desain Saya</a>
    <a class="side-link" href="{{ route('customer.designs.create') }}">Buat Desain Baru</a>
    <a class="side-link" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a>
    <a class="side-link" href="{{ route('decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('customer.profile') }}">Profil Saya</a>
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Total Pesanan</div>
            <div class="stat-value">{{ $totalBookings }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Menunggu Konfirmasi</div>
            <div class="stat-value">{{ $pendingBookings }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Pesanan Selesai</div>
            <div class="stat-value">{{ $completedBookings }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Desain Tersimpan</div>
            <div class="stat-value">{{ $totalDesigns }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Pesanan Terbaru</h4>
                <a href="{{ route('customer.bookings.index') }}" class="btn btn-sm btn-outline-gold">Semua Pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>Kode</th><th>Vendor</th><th>Paket</th><th>Tanggal</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td><a href="{{ route('customer.bookings.show', $booking) }}" class="link-gold">{{ $booking->booking_code }}</a></td>
                                <td>{{ $booking->vendor->shop_name ?? '-' }}</td>
                                <td>{{ $booking->package->name ?? '-' }}</td>
                                <td>{{ $booking->wedding_date->format('d M Y') }}</td>
                                <td>
                                    @php
                                        $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary'];
                                    @endphp
                                    <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }}">{{ $booking->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan. <a href="{{ route('decorations.index') }}" class="link-gold">Mulai jelajahi katalog</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel mb-4">
            <h4 class="mb-3">Langkah Cepat</h4>
            <a href="{{ route('customer.designs.create') }}" class="btn btn-gold w-100 mb-2">Buat Virtual Design</a>
            <a href="{{ route('decorations.index') }}" class="btn btn-pink w-100 mb-2">Cari Dekorasi</a>
            <a href="{{ route('packages.index') }}" class="btn btn-outline-gold w-100">Lihat Paket</a>
        </div>
        <div class="panel">
            <h4 class="mb-2">Profil</h4>
            <p class="small text-muted mb-1">Nama: <strong>{{ $user->name }}</strong></p>
            <p class="small text-muted mb-1">Email: <strong>{{ $user->email }}</strong></p>
            <p class="small text-muted mb-0">HP: <strong>{{ $user->phone ?? '-' }}</strong></p>
            <a href="{{ route('customer.profile') }}" class="btn btn-sm btn-outline-gold mt-3 w-100">Edit Profil</a>
        </div>
    </div>
</div>
@endsection
