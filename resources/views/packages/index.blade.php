@extends('layouts.app')

@section('title', 'Paket & Harga — Auliia Decoration')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Paket & Harga</h1>
        <p class="text-muted mx-auto" style="max-width: 640px;">
            Tiga pilihan paket dekorasi dengan fasilitas lengkap dari Auliia Decoration.
            Pilih paket yang sesuai kebutuhan dan budget pernikahanmu.
        </p>
    </div>

    @php $tiers = ['silver', 'gold', 'premium']; @endphp
    <div class="row g-4 justify-content-center">
        @foreach ($tiers as $tier)
            @php $tierPackages = $packages->get($tier, collect()); @endphp
            @foreach ($tierPackages->take(1) as $package)
                <div class="col-lg-4 col-md-6">
                    <div class="card-wd p-4 d-flex flex-column h-100
                        {{ $tier === 'gold' ? '' : '' }}"
                        @if ($tier === 'gold') style="border: 2px solid var(--wd-gold); transform: scale(1.03);" @endif>
                        <div class="text-center">
                            <span class="badge-theme text-capitalize">{{ $tier }}</span>
                            <h3 class="fw-bold mt-2 mb-1">{{ $package->name }}</h3>
                            <div class="price-wd" style="font-size: 2rem;">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                        </div>
                        <hr>
                        <ul class="list-unstyled flex-grow-1">
                            @foreach ($package->facilities as $facility)
                                <li class="mb-2 d-flex gap-2">
                                    <span style="color: var(--wd-gold)">&#10003;</span>
                                    <span class="small">{{ $facility }}</span>
                                </li>
                            @endforeach
                        </ul>
                        @auth
                            @if (auth()->user()->isCustomer())
                                <a href="{{ route('customer.bookings.create', ['package' => $package->id]) }}" class="btn btn-gold w-100 mt-3">Pesan Sekarang</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-gold w-100 mt-3">Masuk untuk Pesan</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-gold w-100 mt-3">Masuk untuk Pesan</a>
                        @endauth
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>

    <div class="row g-4 mt-2">
        @foreach ($tiers as $tier)
            @php $others = $packages->get($tier, collect())->slice(1); @endphp
            @foreach ($others as $package)
                <div class="col-md-4">
                    <div class="card-wd p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge-theme text-capitalize">{{ $tier }}</span>
                                <h5 class="mt-2 mb-0">{{ $package->name }}</h5>
                            </div>
                            <div class="text-end">
                                <div class="price-wd">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                                @auth
                                    @if (auth()->user()->isCustomer())
                                        <a href="{{ route('customer.bookings.create', ['package' => $package->id]) }}" class="btn btn-sm btn-pink mt-2">Pesan</a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>

    <div class="card-wd p-5 mt-5 text-center" style="background: linear-gradient(120deg, #fff, var(--wd-pink));">
        <h3 class="fw-bold">Belum yakin memilih paket?</h3>
        <p class="text-muted">Rancang dulu konsep dekorasimu lewat fitur Virtual Design Wedding, lalu kirim ke Auliia Decoration untuk konsultasi gratis.</p>
        <a href="{{ route('customer.designs.create') }}" class="btn btn-gold">Mulai Virtual Design</a>
    </div>
</div>
@endsection
