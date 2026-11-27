@extends('layouts.app')

@section('title', 'Auliia Decoration — Wujudkan Dekorasi Pernikahan Impianmu')

@section('content')
<section class="hero-wd py-5">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge-gold badge mb-3">Jasa Dekorasi Pernikahan #1 di Magelang</span>
                <h1 class="display-4 fw-bold mb-3">Wujudkan Dekorasi<br>Pernikahan <span style="color: var(--wd-gold)">Impianmu</span></h1>
                <p class="lead mb-4" style="color: var(--wd-muted)">
                    Auliia Decoration melayani dekorasi <strong>pernikahan</strong>, <strong>lamaran</strong>,
                    dan <strong>wisuda</strong> dari konsep hingga hari-H.
                    Rancang konsep desain secara virtual, pesan paket, dan bayar dengan mudah.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('customer.designs.create') }}" class="btn btn-gold btn-lg">Mulai Desain Virtual</a>
                    <a href="{{ route('decorations.index') }}" class="btn btn-outline-gold btn-lg">Lihat Katalog</a>
                </div>
                <div class="row mt-5 g-3">
                    <div class="col-4">
                        <div class="fw-bold" style="color: var(--wd-gold); font-size: 1.5rem">500+</div>
                        <small class="text-muted">Dekorasi Terpasang</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold" style="color: var(--wd-gold); font-size: 1.5rem">2.500+</div>
                        <small class="text-muted">Pernikahan Terlaksana</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold" style="color: var(--wd-gold); font-size: 1.5rem">4.8/5</div>
                        <small class="text-muted">Rating Pelanggan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-wd p-4 text-center h-100">
                <div class="fs-1 fw-bold mb-2" style="color: var(--wd-gold); font-family: 'Cormorant Garamond', serif;">01</div>
                <h4>Virtual Design Wedding</h4>
                <p class="text-muted small mb-0">Rancang konsep dekorasi secara digital: tema, warna, bunga, ornamen, hingga model pelaminan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-wd p-4 text-center h-100">
                <div class="fs-1 fw-bold mb-2" style="color: var(--wd-gold); font-family: 'Cormorant Garamond', serif;">02</div>
                <h4>Pemesanan Online</h4>
                <p class="text-muted small mb-0">Pilih paket, isi detail acara, pantau status pesanan sampai selesai.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-wd p-4 text-center h-100">
                <div class="fs-1 fw-bold mb-2" style="color: var(--wd-gold); font-family: 'Cormorant Garamond', serif;">03</div>
                <h4>Pembayaran Aman</h4>
                <p class="text-muted small mb-0">Bayar DP di muka, sisa pembayaran belakangan, dengan simulasi pembayaran yang jelas.</p>
            </div>
        </div>
    </div>
</section>

<section class="container py-4">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div class="section-title mb-0">
            <h2 class="fw-bold mb-0">Dekorasi Populer</h2>
            <small class="text-muted">Konsep dekorasi yang paling banyak disukai calon pengantin</small>
        </div>
        <a href="{{ route('decorations.index') }}" class="link-gold">Lihat semua &rarr;</a>
    </div>
    <div class="row g-4 mt-1">
        @forelse ($popularDecorations as $decoration)
            <div class="col-md-4">
                <div class="card-wd">
                    <img src="{{ $decoration->imageUrl() }}" alt="{{ $decoration->name }}">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge-theme text-capitalize">{{ $decoration->theme }}</span>
                            <span class="badge-gold">Populer</span>
                        </div>
                        <h5 class="mb-1">{{ $decoration->name }}</h5>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="price-wd">Rp {{ number_format($decoration->price, 0, ',', '.') }}</span>
                            <a href="{{ route('decorations.show', $decoration) }}" class="btn btn-sm btn-pink">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-wd">Belum ada dekorasi populer.</div></div>
        @endforelse
    </div>
</section>

<section class="container py-5">
    <div class="section-title">
        <h2 class="fw-bold mb-0">Paket & Harga</h2>
        <small class="text-muted">Pilih paket sesuai kebutuhan dan budget pernikahanmu</small>
    </div>
    <div class="row g-4">
        @foreach ($packages as $package)
            <div class="col-md-4">
                <div class="card-wd p-4 text-center h-100 d-flex flex-column
                    {{ $package->tier === 'gold' ? 'border-gold' : '' }}"
                    @if ($package->tier === 'gold') style="border: 2px solid var(--wd-gold);" @endif>
                    <span class="badge-theme text-capitalize mb-2">{{ $package->tier }}</span>
                    <h4 class="fw-bold">{{ $package->name }}</h4>
                    <div class="price-wd my-2">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                    <ul class="list-unstyled text-start small text-muted flex-grow-1">
                        @foreach (array_slice($package->facilities, 0, 5) as $facility)
                            <li class="mb-1">&#10003; {{ $facility }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('packages.index') }}" class="btn btn-gold mt-2">Pesan Sekarang</a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="container pb-5">
    <div class="card-wd p-5 text-center" style="background: linear-gradient(120deg, #fff, var(--wd-pink));">
        <h2 class="fw-bold">Tentang Auliia Decoration</h2>
        <p class="text-muted mx-auto" style="max-width: 760px;">
            <strong>Auliia Decoration</strong> adalah jasa dekorasi pernikahan yang melayani dekorasi
            dari konsep hingga pelaksanaan hari-H. Fitur unggulan
            <em>Virtual Design Wedding</em> memungkinkanmu merancang konsep dekorasi secara digital,
            lalu mengirimkannya ke tim kami untuk konsultasi — semua dalam satu tempat.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
            <a href="{{ route('register') }}" class="btn btn-gold">Daftar Gratis</a>
            <a href="{{ route('packages.index') }}" class="btn btn-outline-gold">Lihat Paket</a>
        </div>
    </div>
</section>
@endsection
