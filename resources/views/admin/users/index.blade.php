@extends('layouts.dashboard')

@section('title', 'Data Pengguna')
@section('page_title', 'Manajemen Pengguna')

@section('sidebar')
    <a class="side-link" href="{{ route('admin.dashboard') }}">Beranda & Laporan</a>
    <div class="nav-section">Manajemen</div>
    <a class="side-link active" href="{{ route('admin.users.index') }}">Data Pengguna</a>
    <a class="side-link" href="{{ route('admin.vendors.index') }}">Data Vendor</a>
    <a class="side-link" href="{{ route('admin.decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('admin.packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('admin.bookings.index') }}">Pesanan & Transaksi</a>
@endsection

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm {{ !$role ? 'btn-gold' : 'btn-outline-gold' }}">Semua</a>
    <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="btn btn-sm {{ $role === 'customer' ? 'btn-gold' : 'btn-outline-gold' }}">Customer</a>
    <a href="{{ route('admin.users.index', ['role' => 'vendor']) }}" class="btn btn-sm {{ $role === 'vendor' ? 'btn-gold' : 'btn-outline-gold' }}">Vendor</a>
    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn btn-sm {{ $role === 'admin' ? 'btn-gold' : 'btn-outline-gold' }}">Admin</a>
    <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2 ms-auto">
        @if ($role)<input type="hidden" name="role" value="{{ $role }}">@endif
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama/email...">
        <button class="btn btn-sm btn-pink">Cari</button>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>HP</th><th>Terdaftar</th><th>Ubah Role</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ ['admin' => 'bg-danger', 'vendor' => 'bg-warning text-dark', 'customer' => 'bg-primary'][$user->role] }}">{{ $user->role }}</span></td>
                        <td>{{ $user->phone ?: '-' }}</td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.role', $user) }}" class="d-flex gap-1">
                                    @csrf @method('PUT')
                                    <select name="role" class="form-select form-select-sm" style="width: auto;">
                                        @foreach (['customer', 'vendor', 'admin'] as $r)
                                            <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ $r }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-gold">Simpan</button>
                                </form>
                            @else
                                <small class="text-muted">(akun Anda)</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $users->links() }}</div>
</div>
@endsection
