@extends('layouts.app')

@section('title', $decoration->name.' — Auliia Decoration')

@section('content')
<div class="container py-5">
    <nav aria-label="Breadcrumb" class="small text-muted mb-4">
        <a href="{{ route('home') }}" class="link-gold">Beranda</a> /
        <a href="{{ route('decorations.index') }}" class="link-gold">Katalog</a> /
        <a href="{{ route('decorations.index', ['category' => $decoration->category]) }}" class="link-gold">{{ $decoration->categoryLabel() }}</a> /
        {{ $decoration->name }}
    </nav>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-wd">
                <img src="{{ $decoration->imageUrl() }}" alt="{{ $decoration->name }}" style="height: 380px;">
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge-theme">{{ $decoration->categoryLabel() }}</span>
            <span class="badge-theme text-capitalize ms-2">Gaya {{ $decoration->theme }}</span>
            @if ($decoration->is_popular)<span class="badge-gold ms-2">Populer</span>@endif
            <h1 class="fw-bold mt-2 mb-2">{{ $decoration->name }}</h1>
            <div class="price-wd fs-2 mb-3">Rp {{ number_format($decoration->price, 0, ',', '.') }}</div>
            <p class="text-muted">{{ $decoration->description ?? 'Belum ada deskripsi untuk dekorasi ini.' }}</p>

            <div class="card-wd p-4 mt-3">
                <h5 class="mb-2">Dekorasi Oleh</h5>
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $decoration->vendor->logo ?: asset('images/vendor-logo.svg') }}" alt="logo" class="rounded-circle" style="width: 56px; height: 56px; object-fit: cover;">
                    <div>
                        <strong>{{ $decoration->vendor->shop_name ?? '-' }}</strong><br>
                        <small class="text-muted">{{ $decoration->vendor->city ?? 'Indonesia' }} &middot;
                            Rating <span class="stars">&#9733;</span> {{ number_format($decoration->vendor->rating ?? 0, 1) }}
                            ({{ $decoration->vendor->total_reviews ?? 0 }} ulasan)
                        </small>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <a href="{{ route('vendor.show', $decoration->vendor_id) }}" class="btn btn-outline-gold btn-sm">Lihat Profil Auliia Decoration</a>
                    @auth
                        @if (auth()->user()->isCustomer())
                            <a href="{{ route('customer.bookings.create', ['package' => $decoration->vendor->packages->first()?->id]) }}" class="btn btn-pink btn-sm">Pesan Dekorasi Ini</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-pink btn-sm">Masuk untuk Memesan</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @if ($relatedDecorations->isNotEmpty())
        <div class="mt-5">
            <div class="section-title"><h3 class="fw-bold mb-0">Dekorasi Serupa</h3></div>
            <div class="row g-4">
                @foreach ($relatedDecorations as $related)
                    <div class="col-md-4">
                        <div class="card-wd">
                            <img src="{{ $related->imageUrl() }}" alt="{{ $related->name }}">
                            <div class="p-3">
                                <h6 class="mb-1">{{ $related->name }}</h6>
                                <span class="price-wd">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                                <div class="mt-2">
                                    <a href="{{ route('decorations.show', $related) }}" class="btn btn-sm btn-outline-gold w-100">Lihat</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
