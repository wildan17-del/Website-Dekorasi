@extends('layouts.dashboard')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')

@section('sidebar')
    <a class="side-link" href="{{ route('customer.dashboard') }}">Beranda Dashboard</a>
    <a class="side-link" href="{{ route('customer.designs.index') }}">Desain Saya</a>
    <a class="side-link" href="{{ route('customer.designs.create') }}">Buat Desain Baru</a>
    <a class="side-link" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a>
    <a class="side-link" href="{{ route('decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('packages.index') }}">Paket & Harga</a>
    <a class="side-link active" href="{{ route('customer.profile') }}">Profil Saya</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="panel">
            <h4 class="mb-4">Edit Profil</h4>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('customer.profile.update') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="0812xxxxxxx">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="address" rows="3" class="form-control" placeholder="Alamat rumah">{{ old('address', $user->address) }}</textarea>
                </div>
                <hr>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Baru (kosongkan jika tidak ganti)</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ulangi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
