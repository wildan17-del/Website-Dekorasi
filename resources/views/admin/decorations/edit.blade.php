@extends('layouts.dashboard')

@section('title', 'Edit Dekorasi')
@section('page_title', 'Edit Dekorasi: '.$decoration->name)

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
    <a href="{{ route('admin.decorations.index') }}" class="btn btn-outline-gold">Kembali</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="panel">
            <h4 class="mb-4">Edit Dekorasi</h4>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.decorations.update', $decoration) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                @include('admin.decorations._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-gold">Perbarui Dekorasi</button>
                    <a href="{{ route('admin.decorations.index') }}" class="btn btn-outline-gold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
