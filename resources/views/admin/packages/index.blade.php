@extends('layouts.dashboard')

@section('title', 'Paket & Harga')
@section('page_title', 'Manajemen Paket & Harga')

@section('sidebar')
    <a class="side-link" href="{{ route('admin.dashboard') }}">Beranda & Laporan</a>
    <div class="nav-section">Manajemen</div>
    <a class="side-link" href="{{ route('admin.users.index') }}">Data Pengguna</a>
    <a class="side-link" href="{{ route('admin.vendors.index') }}">Data Vendor</a>
    <a class="side-link" href="{{ route('admin.decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link active" href="{{ route('admin.packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('admin.bookings.index') }}">Pesanan & Transaksi</a>
@endsection

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.packages.index') }}" class="btn btn-sm {{ !request('tier') ? 'btn-gold' : 'btn-outline-gold' }}">Semua</a>
    @foreach (['silver', 'gold', 'premium'] as $tier)
        <a href="{{ route('admin.packages.index', ['tier' => $tier]) }}" class="btn btn-sm {{ request('tier') === $tier ? 'btn-gold' : 'btn-outline-gold' }}">{{ ucfirst($tier) }}</a>
    @endforeach
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Nama</th><th>Vendor</th><th>Tier</th><th>Harga</th><th>Fasilitas</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($packages as $package)
                    <tr>
                        <td><strong>{{ $package->name }}</strong></td>
                        <td>{{ $package->vendor->shop_name ?? '-' }}</td>
                        <td><span class="badge-theme text-capitalize">{{ $package->tier }}</span></td>
                        <td>Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                        <td><small class="text-muted">{{ count($package->facilities) }} fasilitas</small></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('packages.index') }}" class="btn btn-sm btn-outline-gold">Lihat</a>
                                <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-pink">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada paket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $packages->links() }}</div>
</div>
@endsection
