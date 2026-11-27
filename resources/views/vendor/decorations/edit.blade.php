@extends('layouts.dashboard')

@section('title', 'Edit Dekorasi')
@section('page_title', 'Edit Dekorasi: '.$decoration->name)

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

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="panel">
            <h4 class="mb-4">Edit Dekorasi</h4>
            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('vendor.decorations.update', $decoration) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                @include('vendor.decorations._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-gold">Perbarui Dekorasi</button>
                    <a href="{{ route('vendor.decorations.index') }}" class="btn btn-outline-gold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
