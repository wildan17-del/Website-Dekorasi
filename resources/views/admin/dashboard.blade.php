@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('sidebar')
    <a class="side-link active" href="{{ route('admin.dashboard') }}">Beranda & Laporan</a>
    <div class="nav-section">Manajemen</div>
    <a class="side-link" href="{{ route('admin.users.index') }}">Data Customer</a>
    <a class="side-link" href="{{ route('admin.vendors.index') }}">Data Vendor</a>
    <a class="side-link" href="{{ route('admin.decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('admin.packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('admin.bookings.index') }}">Pesanan & Transaksi</a>
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Customer</div>
            <div class="stat-value">{{ $totalUsers }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Vendor (terverifikasi)</div>
            <div class="stat-value">{{ $verifiedVendors }}/{{ $totalVendors }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Total Pesanan</div>
            <div class="stat-value">{{ $totalBookings }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Pesanan Selesai</div>
            <div class="stat-value">{{ $completedBookings }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border: 2px solid var(--wd-gold);">
            <div class="text-muted small">Total Pendapatan (accepted + completed)</div>
            <div class="stat-value" style="font-size: 1.5rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small">Sudah Dibayar Pelanggan</div>
            <div class="stat-value" style="font-size: 1.5rem;">Rp {{ number_format($paidRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small">Menunggu Verifikasi Vendor</div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ $pendingVendors }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Laporan Pendapatan</h4>
                <div class="d-flex gap-2">
                    @foreach ([7, 30, 90] as $days)
                        <a href="{{ route('admin.dashboard', ['range' => $days]) }}" class="btn btn-sm {{ $rangeDays === $days ? 'btn-gold' : 'btn-outline-gold' }}">{{ $days }} hari</a>
                    @endforeach
                </div>
            </div>
            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-sm table-hover">
                    <thead><tr><th>Tanggal</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($revenuePerDay as $row)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($row->day)->format('d M Y') }}</td>
                                <td class="text-end"><strong>Rp {{ number_format($row->total, 0, ',', '.') }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">Belum ada pendapatan pada rentang ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel mb-4">
            <h5 class="mb-3">Perlu Tindakan</h5>
            <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" class="btn btn-outline-gold w-100 mb-2 text-start">
                {{ $pendingVendors }} vendor menunggu verifikasi
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-outline-gold w-100 mb-2 text-start">
                {{ $pendingBookings }} pesanan menunggu konfirmasi
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-gold w-100 text-start">
                {{ $unreadConsultations }} konsultasi belum dibaca (global)
            </a>
        </div>
        <div class="panel">
            <h5 class="mb-3">Katalog</h5>
            <p class="small mb-1">Dekorasi: <strong>{{ $totalDecorations }}</strong></p>
            <p class="small mb-1">Paket: <strong>{{ $totalPackages }}</strong></p>
            <p class="small mb-0">Konsultasi unread: <strong>{{ $unreadConsultations }}</strong></p>
        </div>
    </div>
</div>

<div class="panel mt-4">
    <h4 class="mb-3">Pesanan Terbaru</h4>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Vendor</th><th>Paket</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($recentBookings as $booking)
                    <tr>
                        <td><a href="{{ route('admin.bookings.show', $booking) }}" class="link-gold">{{ $booking->booking_code }}</a></td>
                        <td>{{ $booking->user->name ?? '-' }}</td>
                        <td>{{ $booking->vendor->shop_name ?? '-' }}</td>
                        <td>{{ $booking->package->name ?? '-' }}</td>
                        <td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @php $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary']; @endphp
                            <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }}">{{ $booking->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
