@extends('layouts.dashboard')

@section('title', 'Pesanan Saya')
@section('page_title', 'Pesanan Saya')

@section('sidebar')
    <a class="side-link" href="{{ route('customer.dashboard') }}">Beranda Dashboard</a>
    <a class="side-link" href="{{ route('customer.designs.index') }}">Desain Saya</a>
    <a class="side-link" href="{{ route('customer.designs.create') }}">Buat Desain Baru</a>
    <a class="side-link active" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a>
    <a class="side-link" href="{{ route('decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('customer.profile') }}">Profil Saya</a>
@endsection

@section('topbar_actions')
    <a href="{{ route('decorations.index') }}" class="btn btn-gold">+ Pesan Baru</a>
@endsection

@section('content')
<div class="row g-4">
    @forelse ($bookings as $booking)
        <div class="col-md-6">
            <div class="panel">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h5 class="mb-1">{{ $booking->booking_code }}</h5>
                        <small class="text-muted">{{ $booking->vendor->shop_name ?? '-' }} &middot; {{ $booking->package->name ?? '-' }}</small>
                    </div>
                    @php
                        $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary'];
                    @endphp
                    <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }}">{{ $booking->status }}</span>
                </div>
                <table class="table table-sm mb-2">
                    <tr><th style="width:45%">Tanggal Pernikahan</th><td>{{ $booking->wedding_date->format('d M Y') }}</td></tr>
                    <tr><th>Lokasi</th><td>{{ $booking->location }}</td></tr>
                    <tr><th>Total</th><td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td></tr>
                    <tr><th>DP (50%)</th><td>Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</td></tr>
                    <tr><th>Sisa</th><td>Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</td></tr>
                </table>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('customer.bookings.show', $booking) }}" class="btn btn-sm btn-pink">Detail</a>
                    <a href="{{ route('customer.payments.show', $booking) }}" class="btn btn-sm btn-outline-gold">Pembayaran</a>
                    @if ($booking->status === 'completed' && ! $booking->review)
                        <a href="{{ route('customer.reviews.create', $booking) }}" class="btn btn-sm btn-gold">Beri Ulasan</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel text-center py-5">
                <h4>Belum ada pesanan</h4>
                <p class="text-muted">Pilih dekorasi atau paket untuk mulai memesan.</p>
                <a href="{{ route('packages.index') }}" class="btn btn-gold">Lihat Paket</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
