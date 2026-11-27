@extends('layouts.dashboard')

@section('title', 'Pembayaran '.$booking->booking_code.' — Auliia Decoration')
@section('page_title', 'Pembayaran: '.$booking->booking_code)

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
<div class="row g-4 justify-content-center">
    <div class="col-lg-7">
        <div class="panel mb-4">
            <h4 class="mb-3">Rincian Biaya</h4>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card text-center">
                        <div class="small text-muted">Total Biaya</div>
                        <div class="stat-value" style="font-size: 1.4rem;">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card text-center" style="border: 2px solid var(--wd-gold);">
                        <div class="small text-muted">Uang Muka (DP 50%)</div>
                        <div class="stat-value" style="font-size: 1.4rem;">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card text-center">
                        <div class="small text-muted">Sisa Pembayaran</div>
                        <div class="stat-value" style="font-size: 1.4rem;">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold">Status Pembayaran</h5>
            @foreach ($booking->payments as $payment)
                <div class="card-wd p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <strong>{{ $payment->type === 'dp' ? 'Uang Muka (DP)' : 'Sisa Pembayaran' }}</strong><br>
                            <span class="price-wd">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            @if ($payment->paid_at)
                                <br><small class="text-muted">Dibayar {{ $payment->paid_at->format('d M Y H:i') }} via {{ strtoupper($payment->method ?: '-') }} &middot; Ref: {{ $payment->proof_code }}</small>
                            @endif
                        </div>
                        <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : 'bg-secondary' }} fs-6">
                            {{ $payment->status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                        </span>
                    </div>

                    @if ($payment->status !== 'paid')
                        @if (in_array($booking->status, ['pending', 'rejected', 'cancelled'], true))
                            <div class="alert alert-wd small mt-2 mb-0">
                                Pembayaran dapat dilakukan setelah pesanan dikonfirmasi vendor.
                            </div>
                        @else
                            <hr class="my-3">
                            <form method="POST" action="{{ route('customer.payments.pay', $booking) }}">
                                @csrf
                                <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-5">
                                        <label class="form-label small fw-semibold">Metode Pembayaran</label>
                                        <select name="method" class="form-select form-select-sm" required>
                                            <option value="transfer">Transfer Bank</option>
                                            <option value="ewallet">E-Wallet</option>
                                            <option value="qris">QRIS</option>
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <button type="submit" class="btn btn-gold w-100"
                                            onclick="return confirm('Simulasikan pembayaran {{ $payment->type === 'dp' ? 'DP' : 'pelunasan' }} sebesar Rp {{ number_format($payment->amount, 0, ',', '.') }}?')">
                                            Bayar Sekarang (Simulasi)
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>

        <div class="alert alert-wd small">
            <strong>Simulasi pembayaran:</strong> Auliia Decoration belum terhubung payment gateway.
            Tombol di atas akan menandai pembayaran sebagai lunas dan menghasilkan kode referensi
            untuk keperluan demonstrasi/pengujian.
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <h6 class="fw-bold mb-3">Info Pesanan</h6>
            <p class="small mb-1">Kode: <strong>{{ $booking->booking_code }}</strong></p>
            <p class="small mb-1">Vendor: <strong>{{ $booking->vendor->shop_name ?? '-' }}</strong></p>
            <p class="small mb-1">Paket: <strong>{{ $booking->package->name ?? '-' }}</strong></p>
            <p class="small mb-1">Tanggal acara: <strong>{{ $booking->wedding_date->format('d M Y') }}</strong></p>
            <p class="small mb-3">Status: <span class="badge {{ ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary'][$booking->status] ?? 'bg-secondary' }}">{{ $booking->status }}</span></p>
            <a href="{{ route('customer.bookings.show', $booking) }}" class="btn btn-outline-gold w-100 btn-sm">Kembali ke Pesanan</a>
        </div>
    </div>
</div>
@endsection
