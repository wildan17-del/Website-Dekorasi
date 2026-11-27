@extends('layouts.dashboard')

@section('title', 'Paket & Harga')
@section('page_title', 'Kelola Paket & Harga')

@section('sidebar')
    <a class="side-link" href="{{ route('vendor.dashboard') }}">Beranda Dashboard</a>
    <div class="nav-section">Katalog</div>
    <a class="side-link" href="{{ route('vendor.decorations.index') }}">Dekorasi Saya</a>
    <a class="side-link active" href="{{ route('vendor.packages.index') }}">Paket & Harga</a>
    <div class="nav-section">Operasional</div>
    <a class="side-link" href="{{ route('vendor.bookings.index') }}">Pesanan Masuk</a>
    <a class="side-link" href="{{ route('vendor.consultations.index') }}">Konsultasi</a>
    <div class="nav-section">Akun</div>
    <a class="side-link" href="{{ route('vendor.profile') }}">Profil Bisnis</a>
@endsection

@section('topbar_actions')
    <a href="{{ route('vendor.packages.create') }}" class="btn btn-gold">+ Tambah Paket</a>
@endsection

@section('content')
<div class="row g-4">
    @forelse ($packages as $package)
        <div class="col-md-4">
            <div class="panel">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="badge-theme text-capitalize">{{ $package->tier }}</span>
                        <h5 class="mt-2 mb-1">{{ $package->name }}</h5>
                    </div>
                    <span class="price-wd">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                </div>
                <ul class="small text-muted mt-2">
                    @foreach ($package->facilities as $facility)
                        <li>{{ $facility }}</li>
                    @endforeach
                </ul>
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('vendor.packages.edit', $package) }}" class="btn btn-sm btn-outline-gold flex-grow-1">Edit</a>
                    <form method="POST" action="{{ route('vendor.packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-pink">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel text-center py-5">
                <h4>Belum ada paket</h4>
                <p class="text-muted">Buat paket Silver, Gold, dan Premium untuk customer.</p>
                <a href="{{ route('vendor.packages.create') }}" class="btn btn-gold">Tambah Paket</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
