@extends('layouts.dashboard')

@section('title', 'Katalog Dekorasi')
@section('page_title', 'Manajemen Katalog Dekorasi')

@section('sidebar')
    <a class="side-link" href="{{ route('admin.dashboard') }}">Beranda & Laporan</a>
    <div class="nav-section">Manajemen</div>
    <a class="side-link" href="{{ route('admin.users.index') }}">Data Pengguna</a>
    <a class="side-link" href="{{ route('admin.vendors.index') }}">Data Vendor</a>
    <a class="side-link active" href="{{ route('admin.decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('admin.packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('admin.bookings.index') }}">Pesanan & Transaksi</a>
@endsection

@section('topbar_actions')
    <a href="{{ route('admin.decorations.create') }}" class="btn btn-gold">+ Tambah Dekorasi</a>
@endsection

@section('content')
<form method="GET" action="{{ route('admin.decorations.index') }}" class="d-flex gap-2 mb-4 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 220px;" placeholder="Cari dekorasi...">
    <select name="category" class="form-select form-select-sm" style="width: 150px;">
        <option value="">Semua jenis</option>
        @foreach ($categoryLabels as $key => $label)
            <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <select name="theme" class="form-select form-select-sm" style="width: 160px;">
        <option value="">Semua tema</option>
        @foreach ($themes as $theme)
            <option value="{{ $theme }}" {{ request('theme') === $theme ? 'selected' : '' }}>{{ ucfirst($theme) }}</option>
        @endforeach
    </select>
    <button class="btn btn-sm btn-gold">Filter</button>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Foto</th><th>Nama</th><th>Vendor</th><th>Jenis</th><th>Gaya</th><th>Harga</th><th>Populer</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($decorations as $decoration)
                    <tr>
                        <td><img src="{{ $decoration->imageUrl() }}" alt="" style="width: 64px; height: 44px; object-fit: cover; border-radius: 8px;"></td>
                        <td><strong>{{ $decoration->name }}</strong></td>
                        <td>{{ $decoration->vendor->shop_name ?? '-' }}</td>
                        <td><span class="badge-theme">{{ $decoration->categoryLabel() }}</span></td>
                        <td><span class="badge-theme text-capitalize">{{ $decoration->theme }}</span></td>
                        <td>Rp {{ number_format($decoration->price, 0, ',', '.') }}</td>
                        <td>{{ $decoration->is_popular ? 'Ya' : '-' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('decorations.show', $decoration) }}" class="btn btn-sm btn-outline-gold">Lihat</a>
                                <a href="{{ route('admin.decorations.edit', $decoration) }}" class="btn btn-sm btn-gold">Edit</a>
                                <form method="POST" action="{{ route('admin.decorations.popular', $decoration) }}">
                                    @csrf @method('PUT')
                                    <button class="btn btn-sm btn-gold">{{ $decoration->is_popular ? 'Unpopuler' : 'Populerkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.decorations.destroy', $decoration) }}" onsubmit="return confirm('Hapus dekorasi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-pink">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Tidak ada dekorasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $decorations->links() }}</div>
</div>
@endsection
