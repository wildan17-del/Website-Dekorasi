@extends('layouts.dashboard')

@section('title', 'Form Pemesanan')
@section('page_title', 'Pemesanan Baru')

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
        <div class="panel">
            <h4 class="mb-1">Form Pemesanan</h4>
            <p class="text-muted small mb-4">
                Paket dipilih: <strong>{{ $package->name }}</strong> ({{ ucfirst($package->tier) }})
                oleh <strong>{{ $package->vendor->shop_name }}</strong> —
                <span class="price-wd">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
            </p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('customer.bookings.store') }}">
                @csrf
                <input type="hidden" name="package_id" value="{{ $package->id }}">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Pemesan *</label>
                        <input type="text" name="customer_name" class="form-control" required value="{{ old('customer_name', auth()->user()->name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}" placeholder="0812xxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pernikahan *</label>
                        <input type="date" name="wedding_date" class="form-control" required value="{{ old('wedding_date') }}" min="{{ now()->addDay()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Acara *</label>
                        <input type="text" name="location" class="form-control" required value="{{ old('location') }}" placeholder="Contoh: Gedung Wirasena, Magelang">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Acara *</label>
                        <textarea name="address" rows="2" class="form-control" required placeholder="Alamat lengkap lokasi acara">{{ old('address') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Lampirkan Desain Virtual (opsional)</label>
                        <select name="design_id" class="form-select">
                            <option value="">-- Tanpa desain --</option>
                            @foreach ($designs as $design)
                                <option value="{{ $design->id }}" {{ old('design_id') == $design->id ? 'selected' : '' }}>
                                    {{ $design->title }} ({{ $design->theme }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Belum punya desain? <a href="{{ route('customer.designs.create') }}" class="link-gold">Buat Virtual Design dulu</a></small>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan (opsional)</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Permintaan khusus, jumlah tamu, dll.">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="card-wd p-3 mt-4" style="background: var(--wd-cream);">
                    <div class="d-flex justify-content-between small mb-1"><span>Total Paket</span><strong>Rp {{ number_format($package->price, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between small mb-1"><span>DP (50%) dibayar di muka</span><strong style="color: var(--wd-gold)">Rp {{ number_format(round($package->price * 0.5), 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between small"><span>Sisa pembayaran</span><strong>Rp {{ number_format($package->price - round($package->price * 0.5), 0, ',', '.') }}</strong></div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-gold">Kirim Pesanan</button>
                    <a href="{{ route('packages.index') }}" class="btn btn-outline-gold">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <h6 class="fw-bold mb-3">Rincian Paket</h6>
            <ul class="list-unstyled small">
                @foreach ($package->facilities as $facility)
                    <li class="mb-2"><span style="color: var(--wd-gold)">&#10003;</span> {{ $facility }}</li>
                @endforeach
            </ul>
            @if ($package->description)
                <hr>
                <p class="small text-muted mb-0">{{ $package->description }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
