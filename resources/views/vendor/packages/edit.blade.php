@extends('layouts.dashboard')

@section('title', 'Edit Paket')
@section('page_title', 'Edit Paket: '.$package->name)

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

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="panel">
            <h4 class="mb-4">Edit Paket</h4>
            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('vendor.packages.update', $package) }}">
                @csrf @method('PUT')
                @include('vendor.packages._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-gold">Perbarui Paket</button>
                    <a href="{{ route('vendor.packages.index') }}" class="btn btn-outline-gold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
