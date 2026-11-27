@extends('layouts.dashboard')

@section('title', 'Dekorasi Saya')
@section('page_title', 'Kelola Dekorasi')

@section('sidebar')
    <a class="side-link" href="{{ route('vendor.dashboard') }}">Beranda Dashboard</a>
    <div class="nav-section">Katalog</div>
    <a class="side-link active" href="{{ route('vendor.decorations.index') }}">Dekorasi Saya</a>
    <a class="side-link" href="{{ route('vendor.packages.index') }}">Paket & Harga</a>
    <div class="nav-section">Operasional</div>
    <a class="side-link" href="{{ route('vendor.bookings.index') }}">Pesanan Masuk</a>
    <a class="side-link" href="{{ route('vendor.consultations.index') }}">Konsultasi</a>
    <div class="nav-section">Akun</div>
    <a class="side-link" href="{{ route('vendor.profile') }}">Profil Bisnis</a>
@endsection

@section('topbar_actions')
    <a href="{{ route('vendor.decorations.create') }}" class="btn btn-gold">+ Tambah Dekorasi</a>
@endsection

@section('content')
<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Foto</th><th>Nama</th><th>Jenis</th><th>Gaya</th><th>Harga</th><th>Populer</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($decorations as $decoration)
                    <tr>
                        <td><img src="{{ $decoration->imageUrl() }}" alt="" style="width: 70px; height: 48px; object-fit: cover; border-radius: 8px;"></td>
                        <td><strong>{{ $decoration->name }}</strong></td>
                        <td><span class="badge-theme">{{ $decoration->categoryLabel() }}</span></td>
                        <td><span class="badge-theme text-capitalize">{{ $decoration->theme }}</span></td>
                        <td>Rp {{ number_format($decoration->price, 0, ',', '.') }}</td>
                        <td>{{ $decoration->is_popular ? 'Ya' : '-' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('vendor.decorations.edit', $decoration) }}" class="btn btn-sm btn-outline-gold">Edit</a>
                                <form method="POST" action="{{ route('vendor.decorations.destroy', $decoration) }}" onsubmit="return confirm('Hapus dekorasi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-pink">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada dekorasi. Klik "+ Tambah Dekorasi" untuk mulai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
