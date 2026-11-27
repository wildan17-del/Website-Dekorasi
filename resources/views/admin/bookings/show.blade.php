@extends('layouts.dashboard')

@section('title', 'Detail Pesanan Admin')
@section('page_title', 'Detail: '.$booking->booking_code)

@section('sidebar')
    <a class="side-link" href="{{ route('admin.dashboard') }}">Beranda & Laporan</a>
    <div class="nav-section">Manajemen</div>
    <a class="side-link" href="{{ route('admin.users.index') }}">Data Pengguna</a>
    <a class="side-link" href="{{ route('admin.vendors.index') }}">Data Vendor</a>
    <a class="side-link" href="{{ route('admin.decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('admin.packages.index') }}">Paket & Harga</a>
    <a class="side-link active" href="{{ route('admin.bookings.index') }}">Pesanan & Transaksi</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="mb-1">{{ $booking->booking_code }}</h4>
                    <small class="text-muted">{{ $booking->created_at->format('d M Y H:i') }}</small>
                </div>
                @php $badge = ['pending' => 'bg-warning text-dark', 'accepted' => 'bg-success', 'completed' => 'bg-primary', 'rejected' => 'bg-danger', 'cancelled' => 'bg-secondary']; @endphp
                <span class="badge {{ $badge[$booking->status] ?? 'bg-secondary' }} fs-6">{{ $booking->status }}</span>
            </div>
            <table class="table table-sm">
                <tr><th style="width:38%">Pelanggan</th><td>{{ $booking->user->name ?? '-' }} ({{ $booking->user->email ?? '-' }})</td></tr>
                <tr><th>Vendor</th><td>{{ $booking->vendor->shop_name ?? '-' }} — {{ $booking->vendor->user->email ?? '-' }}</td></tr>
                <tr><th>Paket</th><td>{{ $booking->package->name ?? '-' }} ({{ ucfirst($booking->package->tier ?? '-') }})</td></tr>
                <tr><th>Tanggal Acara</th><td>{{ $booking->wedding_date->format('d F Y') }}</td></tr>
                <tr><th>Lokasi</th><td>{{ $booking->location }} — {{ $booking->address }}</td></tr>
                <tr><th>Catatan</th><td>{{ $booking->notes ?: '-' }}</td></tr>
                <tr><th>Desain</th><td>{{ $booking->design ? $booking->design->title.' ('.$booking->design->theme.')' : '-' }}</td></tr>
                <tr><th>Ulasan</th>
                    <td>
                        @if ($booking->review)
                            <span class="stars">@for ($i = 1; $i <= 5; $i++){{ $i <= $booking->review->rating ? 'â˜…' : 'â˜†' }}@endfor</span>
                            {{ $booking->review->comment ?: '-' }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="panel">
            <h5 class="mb-3">Pembayaran</h5>
            <table class="table table-sm">
                <thead><tr><th>Jenis</th><th>Nominal</th><th>Metode</th><th>Status</th><th>Ref</th><th>Tanggal Bayar</th></tr></thead>
                <tbody>
                    @foreach ($booking->payments as $payment)
                        <tr>
                            <td>{{ $payment->type === 'dp' ? 'DP' : 'Pelunasan' }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>{{ $payment->method ? strtoupper($payment->method) : '-' }}</td>
                            <td><span class="badge {{ $payment->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">{{ $payment->status }}</span></td>
                            <td>{{ $payment->proof_code ?: '-' }}</td>
                            <td>{{ $payment->paid_at?->format('d M Y H:i') ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel mb-4">
            <h5 class="mb-3">Ubah Status (Override Admin)</h5>
            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <select name="status" class="form-select">
                        @foreach (['pending', 'accepted', 'rejected', 'completed', 'cancelled'] as $s)
                            <option value="{{ $s }}" {{ $booking->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-gold w-100">Simpan Status</button>
            </form>
        </div>
        <div class="panel">
            <h5 class="mb-3">Ringkasan Keuangan</h5>
            <div class="d-flex justify-content-between mb-2"><span>Total</span><strong>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>DP</span><strong>Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Sisa</span><strong>Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</strong></div>
            <hr>
            <div class="d-flex justify-content-between"><span>Sudah masuk kas</span>
                <strong style="color: var(--wd-gold)">Rp {{ number_format($booking->payments->where('status', 'paid')->sum('amount'), 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection
