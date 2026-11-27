@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan '.$booking->booking_code.' — Auliia Decoration')
@section('page_title', 'Pesanan: '.$booking->booking_code)

@section('sidebar')
    <a class="side-link" href="{{ route('vendor.dashboard') }}">Beranda Dashboard</a>
    <div class="nav-section">Katalog</div>
    <a class="side-link" href="{{ route('vendor.decorations.index') }}">Dekorasi Saya</a>
    <a class="side-link" href="{{ route('vendor.packages.index') }}">Paket & Harga</a>
    <div class="nav-section">Operasional</div>
    <a class="side-link active" href="{{ route('vendor.bookings.index') }}">Pesanan Masuk</a>
    <a class="side-link" href="{{ route('vendor.consultations.index') }}">Konsultasi</a>
    <div class="nav-section">Akun</div>
    <a class="side-link" href="{{ route('vendor.profile') }}">Profil Bisnis</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="mb-1">{{ $booking->booking_code }}</h4>
                    <small class="text-muted">Masuk {{ $booking->created_at->format('d M Y H:i') }}</small>
                </div>
                @php $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary']; @endphp
                <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }} fs-6">{{ $booking->status }}</span>
            </div>
            <table class="table table-sm">
                <tr><th style="width:40%">Pelanggan</th><td>{{ $booking->customer_name }} ({{ $booking->phone ?: '-' }})</td></tr>
                <tr><th>Email</th><td>{{ $booking->user->email ?? '-' }}</td></tr>
                <tr><th>Paket</th><td>{{ $booking->package->name ?? '-' }} — Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td></tr>
                <tr><th>Tanggal Acara</th><td>{{ $booking->wedding_date->format('d F Y') }}</td></tr>
                <tr><th>Lokasi</th><td>{{ $booking->location }}</td></tr>
                <tr><th>Alamat</th><td>{{ $booking->address }}</td></tr>
                <tr><th>Catatan</th><td>{{ $booking->notes ?: '-' }}</td></tr>
                <tr><th>Desain Pelanggan</th>
                    <td>
                        @if ($booking->design)
                            <strong>{{ $booking->design->title }}</strong><br>
                            <small class="text-muted">{{ $booking->design->theme }} &middot; {{ $booking->design->flowers }} &middot; {{ $booking->design->pelaminan }}</small>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="panel">
            <h5 class="mb-3">Status Pembayaran Pelanggan</h5>
            @foreach ($booking->payments as $payment)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>{{ $payment->type === 'dp' ? 'DP (50%)' : 'Sisa Pembayaran' }} — Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                    <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $payment->status === 'paid' ? 'Lunas ('.$payment->proof_code.')' : 'Belum Bayar' }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel mb-4">
            <h5 class="mb-3">Ubah Status Pengerjaan</h5>
            <form method="POST" action="{{ route('vendor.bookings.status', $booking) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Baru</label>
                    <select name="status" class="form-select">
                        @php
                            $transitions = [
                                'pending' => ['accepted' => 'Terima Pesanan', 'rejected' => 'Tolak Pesanan'],
                                'accepted' => ['completed' => 'Tandai Selesai Dikerjakan', 'cancelled' => 'Batalkan Pesanan'],
                                'rejected' => [],
                                'completed' => [],
                                'cancelled' => [],
                            ];
                            $options = $transitions[$booking->status] ?? [];
                        @endphp
                        @forelse ($options as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @empty
                            <option value="" disabled selected>Status sudah final ({{ $booking->status }})</option>
                        @endforelse
                    </select>
                </div>
                @if (count($options))
                    <button class="btn btn-gold w-100">Simpan Status</button>
                @endif
            </form>
            <hr>
            <small class="text-muted">
                Alur: pending &rarr; accepted (customer bayar DP) &rarr; completed (customer beri ulasan).
            </small>
        </div>

        @if ($booking->review)
            <div class="panel">
                <h5 class="mb-2">Ulasan Pelanggan</h5>
                <div class="stars">@for ($i = 1; $i <= 5; $i++){{ $i <= $booking->review->rating ? 'â˜…' : 'â˜†' }}@endfor</div>
                <p class="small mb-0">{{ $booking->review->comment ?: '(tanpa komentar)' }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
