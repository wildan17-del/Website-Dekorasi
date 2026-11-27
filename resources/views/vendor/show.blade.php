@extends('layouts.app')

@section('title', $vendor->shop_name.' — Auliia Decoration')

@section('content')
<div class="container py-5">
    <div class="card-wd p-4 p-md-5 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-auto text-center">
                <img src="{{ $vendor->logo ?: asset('images/vendor-logo.svg') }}" alt="{{ $vendor->shop_name }}"
                     class="rounded-circle" style="width: 110px; height: 110px; object-fit: cover;">
            </div>
            <div class="col-md">
                <h1 class="fw-bold mb-1">
                    {{ $vendor->shop_name }}
                    @if ($vendor->is_verified)
                        <span class="badge-gold align-middle">&#10003; Terverifikasi</span>
                    @else
                        <span class="badge-theme align-middle">Belum diverifikasi</span>
                    @endif
                </h1>
                <p class="text-muted mb-2">{{ $vendor->city ?? 'Indonesia' }} &middot; {{ $vendor->phone ?? '-' }}</p>
                <p class="mb-2">{{ $vendor->description ?? 'Belum ada deskripsi vendor.' }}</p>
                <div class="d-flex gap-3 flex-wrap small">
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <strong style="color: var(--wd-gold)">{{ number_format($vendor->rating, 1) }}/5</strong>
                    <span class="text-muted">{{ $vendor->total_reviews }} ulasan</span>
                    <span class="text-muted">{{ $vendor->decorations->count() }} dekorasi</span>
                    <span class="text-muted">{{ $vendor->packages->count() }} paket</span>
                </div>
            </div>
            <div class="col-md-auto">
                @auth
                    @if (auth()->user()->isCustomer())
                        <button class="btn btn-gold w-100" data-bs-toggle="modal" data-bs-target="#consultModal">Konsultasi Vendor</button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-gold w-100">Masuk untuk Konsultasi</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="section-title"><h3 class="fw-bold mb-0">Katalog Dekorasi</h3></div>
            <div class="row g-3">
                @forelse ($vendor->decorations as $decoration)
                    <div class="col-md-6">
                        <div class="card-wd">
                            <img src="{{ $decoration->imageUrl() }}" alt="{{ $decoration->name }}" style="height: 160px;">
                            <div class="p-3">
                                <span class="badge-theme text-capitalize">{{ $decoration->theme }}</span>
                                <h6 class="mt-2 mb-1">{{ $decoration->name }}</h6>
                                <span class="price-wd">Rp {{ number_format($decoration->price, 0, ',', '.') }}</span>
                                <div class="mt-2">
                                    <a href="{{ route('decorations.show', $decoration) }}" class="btn btn-sm btn-outline-gold w-100">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-wd">Vendor ini belum memiliki katalog dekorasi.</div></div>
                @endforelse
            </div>

            <div class="section-title mt-4"><h3 class="fw-bold mb-0">Ulasan Pelanggan</h3></div>
            @forelse ($reviews as $review)
                <div class="card-wd p-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $review->user->name ?? 'Pelanggan' }}</strong>
                        <span class="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </span>
                    </div>
                    <p class="small text-muted mb-1">{{ $review->created_at->format('d M Y') }}</p>
                    <p class="mb-0 small">{{ $review->comment ?? '(tanpa komentar)' }}</p>
                </div>
            @empty
                <div class="alert alert-wd">Belum ada ulasan untuk vendor ini.</div>
            @endforelse
        </div>

        <div class="col-lg-4">
            <div class="section-title"><h3 class="fw-bold mb-0">Paket Tersedia</h3></div>
            @forelse ($vendor->packages as $package)
                <div class="card-wd p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge-theme text-capitalize">{{ $package->tier }}</span>
                            <h6 class="mt-2 mb-0">{{ $package->name }}</h6>
                        </div>
                        <span class="price-wd">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                    </div>
                    <ul class="small text-muted mb-2 mt-2">
                        @foreach (array_slice($package->facilities, 0, 3) as $facility)
                            <li>{{ $facility }}</li>
                        @endforeach
                    </ul>
                    @auth
                        @if (auth()->user()->isCustomer())
                            <a href="{{ route('customer.bookings.create', ['package' => $package->id]) }}" class="btn btn-sm btn-pink w-100">Pesan Paket Ini</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-pink w-100">Masuk untuk Pesan</a>
                    @endauth
                </div>
            @empty
                <div class="alert alert-wd">Belum ada paket.</div>
            @endforelse
        </div>
    </div>
</div>

@auth
    @if (auth()->user()->isCustomer())
        <div class="modal fade" id="consultModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 18px;">
                    <form method="POST" action="{{ route('customer.consult', $vendor) }}">
                        @csrf
                        <div class="modal-header" style="background: var(--wd-cream);">
                            <h5 class="modal-title fw-bold">Konsultasi {{ $vendor->shop_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Subjek</label>
                                <input type="text" name="subject" class="form-control" required placeholder="Contoh: Konsultasi tema rustic">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pesan</label>
                                <textarea name="message" rows="5" class="form-control" required placeholder="Sampaikan konsep dekorasi yang Anda inginkan...">{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-gold">Kirim Konsultasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endauth
@endsection
