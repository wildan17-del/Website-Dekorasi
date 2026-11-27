@extends('layouts.dashboard')

@section('title', 'Profil Bisnis')
@section('page_title', 'Profil Bisnis')

@section('sidebar')
    <a class="side-link" href="{{ route('vendor.dashboard') }}">Beranda Dashboard</a>
    <div class="nav-section">Katalog</div>
    <a class="side-link" href="{{ route('vendor.decorations.index') }}">Dekorasi Saya</a>
    <a class="side-link" href="{{ route('vendor.packages.index') }}">Paket & Harga</a>
    <div class="nav-section">Operasional</div>
    <a class="side-link" href="{{ route('vendor.bookings.index') }}">Pesanan Masuk</a>
    <a class="side-link" href="{{ route('vendor.consultations.index') }}">Konsultasi</a>
    <div class="nav-section">Akun</div>
    <a class="side-link active" href="{{ route('vendor.profile') }}">Profil Bisnis</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel">
            <h4 class="mb-4">Edit Profil Bisnis</h4>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('vendor.profile.update') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Toko *</label>
                    <input type="text" name="shop_name" class="form-control" required value="{{ old('shop_name', $vendor->shop_name) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Ceritakan tentang toko dekorasi Anda...">{{ old('description', $vendor->description) }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kota</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $vendor->city) }}" placeholder="Magelang">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $vendor->phone) }}" placeholder="0812xxxxxxx">
                    </div>
                </div>
                <div class="mb-4 mt-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="address" rows="2" class="form-control" placeholder="Alamat toko">{{ old('address', $vendor->address) }}</textarea>
                </div>
                <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel mb-4">
            <h5 class="mb-3">Status Verifikasi</h5>
            @if ($vendor->is_verified)
                <span class="badge-gold fs-6">&#10003; Terverifikasi</span>
            @else
                <span class="badge-theme fs-6">Menunggu Verifikasi Admin</span>
            @endif
            <p class="small text-muted mt-3 mb-0">
                Admin memverifikasi toko Anda agar customer percaya dan pesanan aktif.
                Lengkapi data profil agar cepat diverifikasi.
            </p>
        </div>
        <div class="panel mb-4">
            <h5 class="mb-3">Akun Login</h5>
            <p class="small mb-1">Nama: <strong>{{ $vendor->user->name }}</strong></p>
            <p class="small mb-1">Email: <strong>{{ $vendor->user->email }}</strong></p>
            <p class="small mb-0">Role: <strong>vendor</strong></p>
        </div>
        <div class="panel">
            <h5 class="mb-3">Halaman Publik</h5>
            <p class="small text-muted">Lihat bagaimana toko Anda tampil untuk customer.</p>
            <a href="{{ route('vendor.show', $vendor) }}" class="btn btn-outline-gold w-100">Buka Halaman Toko</a>
        </div>
    </div>
</div>
@endsection
