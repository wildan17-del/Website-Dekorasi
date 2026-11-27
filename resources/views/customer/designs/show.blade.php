@extends('layouts.dashboard')

@section('title', 'Detail Desain')
@section('page_title', 'Detail Desain: '.$design->title)

@section('sidebar')
    <a class="side-link" href="{{ route('customer.dashboard') }}">Beranda Dashboard</a>
    <a class="side-link active" href="{{ route('customer.designs.index') }}">Desain Saya</a>
    <a class="side-link" href="{{ route('customer.designs.create') }}">Buat Desain Baru</a>
    <a class="side-link" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a>
    <a class="side-link" href="{{ route('decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('customer.profile') }}">Profil Saya</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge-theme text-capitalize">{{ $design->theme }}</span>
                    <h3 class="fw-bold mt-2 mb-0">{{ $design->title }}</h3>
                    <small class="text-muted">Dibuat {{ $design->created_at->format('d M Y H:i') }}</small>
                </div>
                <span class="badge {{ $design->status === 'sent' ? 'bg-success' : 'bg-secondary' }}">
                    {{ $design->status === 'sent' ? 'Terkirim' : 'Draft' }}
                </span>
            </div>

            <table class="table table-sm">
                <tr><th style="width: 40%">Tema</th><td class="text-capitalize">{{ $design->theme }}</td></tr>
                <tr><th>Warna</th><td><span class="theme-dot me-2" style="background: {{ $design->color }}"></span>{{ $design->color }}</td></tr>
                <tr><th>Bunga</th><td>{{ $design->flowers }}</td></tr>
                <tr><th>Ornamen</th><td>{{ $design->ornaments }}</td></tr>
                <tr><th>Pelaminan</th><td>{{ $design->pelaminan }}</td></tr>
                <tr><th>Catatan</th><td>{{ $design->notes ?: '-' }}</td></tr>
                <tr><th>Status Kirim</th><td>{{ $design->vendor ? 'Terkirim ke '.$design->vendor->shop_name : 'Belum dikirim' }}</td></tr>
            </table>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('customer.designs.create') }}" class="btn btn-outline-gold">Buat Desain Lain</a>
                <form method="POST" action="{{ route('customer.designs.destroy', $design) }}" onsubmit="return confirm('Hapus desain ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-pink">Hapus Desain</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel mb-4">
            <h5 class="mb-3">Preview Desain</h5>
            <div class="rounded-4 p-4 text-center" style="background: linear-gradient(135deg, {{ $design->color }}, #ffffff); min-height: 300px; border: 3px solid var(--wd-gold);">
                <div class="mx-auto mb-3 rounded-circle" style="width: 84px; height: 84px; background: rgba(255,255,255,0.8); border: 4px solid var(--wd-gold); display:flex; align-items:center; justify-content:center; font-family: Georgia, serif; color: var(--wd-gold); font-size: 1.5rem;">AD</div>
                <span class="badge-theme text-capitalize">{{ $design->theme }}</span>
                <h4 class="fw-bold mt-2" style="color: var(--wd-dark)">{{ $design->title }}</h4>
                <p class="mb-1" style="color: var(--wd-dark)"><strong>Pelaminan:</strong> {{ $design->pelaminan }}</p>
                <p class="mb-1 small" style="color: var(--wd-muted)"><strong>Bunga:</strong> {{ $design->flowers }}</p>
                <p class="mb-0 small" style="color: var(--wd-muted)"><strong>Ornamen:</strong> {{ $design->ornaments }}</p>
            </div>
        </div>

        <div class="panel">
            <h5 class="mb-3">{{ $vendors->count() === 1 ? 'Kirim ke '.$vendors->first()->shop_name.' untuk Konsultasi' : 'Kirim ke Vendor untuk Konsultasi' }}</h5>
            @if ($design->status === 'sent' && $design->vendor)
                <div class="alert alert-wd mb-3">
                    Sudah dikirim ke <strong>{{ $design->vendor->shop_name }}</strong>.
                    <a href="{{ route('vendor.show', $design->vendor) }}" class="link-gold">Lihat profil</a>
                </div>
            @endif
            <form method="POST" action="{{ route('customer.designs.send', $design) }}">
                @csrf
                <div class="mb-3">
                    @if ($vendors->count() === 1)
                        <label class="form-label fw-semibold">Vendor Tujuan</label>
                        <input type="hidden" name="vendor_id" value="{{ $vendors->first()->id }}">
                        <div class="form-control bg-light text-muted">{{ $vendors->first()->shop_name }}</div>
                    @else
                        <label class="form-label fw-semibold">Pilih Vendor</label>
                        <select name="vendor_id" class="form-select" required>
                            <option value="">-- Pilih vendor terverifikasi --</option>
                            @foreach ($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ $design->vendor_id === $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->shop_name }} ({{ $vendor->city ?? 'Indonesia' }})
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <button class="btn btn-gold w-100">{{ $design->status === 'sent' ? 'Kirim Ulang Desain' : 'Kirim Desain untuk Konsultasi' }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
