@extends('layouts.dashboard')

@section('title', 'Dashboard Vendor')
@section('page_title', 'Dashboard Vendor')

@section('sidebar')
    <a class="side-link active" href="{{ route('vendor.dashboard') }}">Beranda Dashboard</a>
    <div class="nav-section">Katalog</div>
    <a class="side-link" href="{{ route('vendor.decorations.index') }}">Dekorasi Saya</a>
    <a class="side-link" href="{{ route('vendor.packages.index') }}">Paket & Harga</a>
    <div class="nav-section">Operasional</div>
    <a class="side-link" href="{{ route('vendor.bookings.index') }}">Pesanan Masuk</a>
    <a class="side-link" href="{{ route('vendor.consultations.index') }}">Konsultasi</a>
    <div class="nav-section">Akun</div>
    <a class="side-link" href="{{ route('vendor.profile') }}">Profil Bisnis</a>
@endsection

@section('topbar_actions')
    <a href="{{ route('vendor.decorations.create') }}" class="btn btn-gold">+ Dekorasi</a>
    <a href="{{ route('vendor.packages.create') }}" class="btn btn-pink">+ Paket</a>
@endsection

@section('content')
@if (! $vendor->is_verified)
    <div class="alert alert-warning mb-4">
        Profil Anda <strong>belum diverifikasi admin</strong>. Pesanan dari customer akan aktif setelah akun diverifikasi.
        Lengkapi profil bisnis di menu <a href="{{ route('vendor.profile') }}" class="link-gold">Profil Bisnis</a>.
    </div>
@endif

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
            <div class="text-muted small">Dekorasi / Paket</div>
            <div class="stat-value">{{ $totalDecorations }} / {{ $totalPackages }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Potensi Pendapatan</div>
            <div class="stat-value" style="font-size: 1.4rem;">Rp {{ number_format($acceptedRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Pesanan Terbaru</h4>
                <a href="{{ route('vendor.bookings.index') }}" class="btn btn-sm btn-outline-gold">Semua Pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>Kode</th><th>Pelanggan</th><th>Paket</th><th>Acara</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td><a href="{{ route('vendor.bookings.show', $booking) }}" class="link-gold">{{ $booking->booking_code }}</a></td>
                                <td>{{ $booking->customer_name }}</td>
                                <td>{{ $booking->package->name ?? '-' }}</td>
                                <td>{{ $booking->wedding_date->format('d M Y') }}</td>
                                <td>
                                    @php $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary']; @endphp
                                    <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }}">{{ $booking->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel mb-4">
            <h5 class="mb-2">Rating Toko</h5>
            <div class="stars fs-4">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <div class="stat-value" style="font-size: 1.6rem;">{{ number_format($vendor->rating, 1) }}/5</div>
            <small class="text-muted">dari {{ $vendor->total_reviews }} ulasan</small>
        </div>
        <div class="panel">
            <h5 class="mb-3">Konsultasi</h5>
            <p class="small text-muted">Anda punya <strong>{{ $unreadConsultations }}</strong> konsultasi belum dibaca.</p>
            <a href="{{ route('vendor.consultations.index') }}" class="btn btn-gold w-100 btn-sm">Buka Kotak Konsultasi</a>
            <a href="{{ route('vendor.profile', $vendor) }}" class="btn btn-outline-gold w-100 btn-sm mt-2">Lihat Halaman Publik</a>
        </div>
    </div>
</div>
@endsection
