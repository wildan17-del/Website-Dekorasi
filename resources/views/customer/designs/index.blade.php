@extends('layouts.dashboard')

@section('title', 'Desain Saya')
@section('page_title', 'Virtual Design Wedding')

@section('sidebar')
    <a class="side-link" href="{{ route('customer.dashboard') }}">Beranda Dashboard</a>
    <a class="side-link active" href="{{ route('customer.designs.index') }}">Desain Saya</a>
    <a class="side-link" href="{{ route('customer.designs.create') }}">Buat Desain Baru</a>
    <a class="side-link" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a>
    <a class="side-link" href="{{ route('decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('customer.profile') }}">Profil Saya</a>
@endsection

@section('topbar_actions')
    <a href="{{ route('customer.designs.create') }}" class="btn btn-gold">+ Desain Baru</a>
@endsection

@section('content')
<div class="row g-4">
    @forelse ($designs as $design)
        <div class="col-md-4">
            <div class="card-wd">
                <div class="p-4" style="background: linear-gradient(135deg, {{ $design->color }}, #ffffff); min-height: 130px;">
                    <span class="badge-theme text-capitalize">{{ $design->theme }}</span>
                    <h5 class="mt-2 mb-1" style="color: var(--wd-dark)">{{ $design->title }}</h5>
                    <small class="text-muted">{{ $design->flowers }} &middot; {{ $design->pelaminan }}</small>
                </div>
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge {{ $design->status === 'sent' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $design->status === 'sent' ? 'Terkirim' : 'Draft' }}
                        </span>
                        <small class="text-muted">{{ $design->created_at->format('d M Y') }}</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('customer.designs.show', $design) }}" class="btn btn-sm btn-pink flex-grow-1">Detail</a>
                        <form method="POST" action="{{ route('customer.designs.destroy', $design) }}" onsubmit="return confirm('Hapus desain ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-gold">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel text-center py-5">
                <h4>Belum ada desain tersimpan</h4>
                <p class="text-muted">Mulai rancang konsep dekorasi pernikahanmu secara digital.</p>
                <a href="{{ route('customer.designs.create') }}" class="btn btn-gold">Buat Desain Pertama</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
