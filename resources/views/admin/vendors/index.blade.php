@extends('layouts.dashboard')

@section('title', 'Data Vendor')
@section('page_title', 'Manajemen Vendor')

@section('sidebar')
    <a class="side-link" href="{{ route('admin.dashboard') }}">Beranda & Laporan</a>
    <div class="nav-section">Manajemen</div>
    <a class="side-link" href="{{ route('admin.users.index') }}">Data Pengguna</a>
    <a class="side-link active" href="{{ route('admin.vendors.index') }}">Data Vendor</a>
    <a class="side-link" href="{{ route('admin.decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('admin.packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('admin.bookings.index') }}">Pesanan & Transaksi</a>
@endsection

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.vendors.index') }}" class="btn btn-sm {{ !$status ? 'btn-gold' : 'btn-outline-gold' }}">Semua</a>
    <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-gold' : 'btn-outline-gold' }}">Menunggu Verifikasi</a>
    <a href="{{ route('admin.vendors.index', ['status' => 'verified']) }}" class="btn btn-sm {{ $status === 'verified' ? 'btn-gold' : 'btn-outline-gold' }}">Terverifikasi</a>
    <form method="GET" action="{{ route('admin.vendors.index') }}" class="d-flex gap-2 ms-auto">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama toko...">
        <button class="btn btn-sm btn-pink">Cari</button>
    </form>
</div>

<div class="row g-4">
    @forelse ($vendors as $vendor)
        <div class="col-md-4">
            <div class="panel text-center">
                <img src="{{ $vendor->logo ?: asset('images/vendor-logo.svg') }}" class="rounded-circle mx-auto mb-2" style="width: 72px; height: 72px; object-fit: cover;" alt="">
                <h5 class="mb-1">{{ $vendor->shop_name }}</h5>
                <small class="text-muted d-block">{{ $vendor->city ?: 'Indonesia' }} &middot; {{ $vendor->user->email ?? '-' }}</small>
                <div class="stars my-2 small">&#9733;&#9733;&#9733;&#9733;&#9733; {{ number_format($vendor->rating, 1) }} ({{ $vendor->total_reviews }})</div>
                <span class="badge {{ $vendor->is_verified ? 'bg-success' : 'bg-warning text-dark' }} mb-3">
                    {{ $vendor->is_verified ? 'Terverifikasi' : 'Belum Diverifikasi' }}
                </span>
                <div class="d-flex gap-2">
                    <a href="{{ route('vendor.show', $vendor) }}" class="btn btn-sm btn-outline-gold flex-grow-1">Halaman Publik</a>
                    <form method="POST" action="{{ route('admin.vendors.verify', $vendor) }}">
                        @csrf @method('PUT')
                        <button class="btn btn-sm {{ $vendor->is_verified ? 'btn-pink' : 'btn-gold' }}">
                            {{ $vendor->is_verified ? 'Cabut' : 'Verifikasi' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="panel text-center text-muted py-5">Tidak ada vendor.</div></div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">{{ $vendors->links() }}</div>
@endsection
