@extends('layouts.dashboard')

@section('title', 'Detail Pesanan '.$booking->booking_code.' — Auliia Decoration')
@section('page_title', 'Pesanan: '.$booking->booking_code)

@section('sidebar')
    <a class="side-link" href="{{ route('customer.dashboard') }}">Beranda Dashboard</a>
    <a class="side-link" href="{{ route('customer.designs.index') }}">Desain Saya</a>
    <a class="side-link" href="{{ route('customer.designs.create') }}">Buat Desain Baru</a>
    <a class="side-link active" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a>
    <a class="side-link" href="{{ route('decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('customer.profile') }}">Profil Saya</a>
@endsection

@section('content')
@php
    $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary'];
@endphp
<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="mb-1">{{ $booking->booking_code }}</h4>
                    <small class="text-muted">Dibuat {{ $booking->created_at->format('d M Y H:i') }}</small>
                </div>
                <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }} fs-6">{{ $booking->status }}</span>
            </div>
            <table class="table table-sm">
                <tr><th style="width:40%">Vendor</th><td><a href="{{ route('vendor.show', $booking->vendor_id) }}" class="link-gold">{{ $booking->vendor->shop_name ?? '-' }}</a></td></tr>
                <tr><th>Paket</th><td>{{ $booking->package->name ?? '-' }} ({{ ucfirst($booking->package->tier ?? '-') }})</td></tr>
                <tr><th>Nama Pemesan</th><td>{{ $booking->customer_name }}</td></tr>
                <tr><th>HP</th><td>{{ $booking->phone ?: '-' }}</td></tr>
                <tr><th>Tanggal Pernikahan</th><td>{{ $booking->wedding_date->format('d F Y') }}</td></tr>
                <tr><th>Lokasi</th><td>{{ $booking->location }}</td></tr>
                <tr><th>Alamat</th><td>{{ $booking->address }}</td></tr>
                <tr><th>Catatan</th><td>{{ $booking->notes ?: '-' }}</td></tr>
                <tr><th>Desain Dilampirkan</th>
                    <td>
                        @if ($booking->design)
                            <a href="{{ route('customer.designs.show', $booking->design) }}" class="link-gold">{{ $booking->design->title }}</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('customer.payments.show', $booking) }}" class="btn btn-gold">Lihat Pembayaran</a>
                @if (in_array($booking->status, ['pending', 'rejected'], true))
                    <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button class="btn btn-pink">Batalkan Pesanan</button>
                    </form>
                @endif
                @if ($booking->status === 'completed' && ! $booking->review)
                    <a href="{{ route('customer.reviews.create', $booking) }}" class="btn btn-outline-gold">Beri Ulasan</a>
                @endif
            </div>
        </div>

        @if ($booking->review)
            <div class="panel">
                <h5 class="mb-2">Ulasanmu</h5>
                <div class="stars">@for ($i = 1; $i <= 5; $i++){{ $i <= $booking->review->rating ? 'â˜…' : 'â˜†' }}@endfor</div>
                <p class="small mb-0">{{ $booking->review->comment ?: '(tanpa komentar)' }}</p>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="panel mb-4">
            <h5 class="mb-3">Ringkasan Biaya</h5>
            <div class="d-flex justify-content-between mb-2"><span>Total</span><strong>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>DP (50%)</span><strong style="color: var(--wd-gold)">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between mb-3"><span>Sisa Pembayaran</span><strong>Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</strong></div>
            <hr>
            <h6 class="fw-bold">Status Pembayaran</h6>
            @foreach ($booking->payments as $payment)
                <div class="d-flex justify-content-between small mb-1">
                    <span>{{ $payment->type === 'dp' ? 'DP' : 'Pelunasan' }}</span>
                    <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $payment->status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                    </span>
                </div>
            @endforeach
            <a href="{{ route('customer.payments.show', $booking) }}" class="btn btn-pink w-100 mt-3">Ke Halaman Pembayaran</a>
        </div>

        <div class="panel">
            <h5 class="mb-3">Alur Status Pesanan</h5>
            <ol class="small mb-0 ps-3">
                <li><strong>pending</strong> — menunggu konfirmasi vendor</li>
                <li><strong>accepted</strong> — diterima, DP dibayar</li>
                <li><strong>completed</strong> — selesai dikerjakan</li>
                <li><strong>rejected / cancelled</strong> — ditolak / dibatalkan</li>
            </ol>
        </div>
    </div>
</div>
@endsection
