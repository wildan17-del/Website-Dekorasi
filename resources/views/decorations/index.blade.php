@extends('layouts.app')

@section('title', 'Katalog Dekorasi — Auliia Decoration')

@section('content')
<div class="container py-5">
    <div class="section-title">
        <h1 class="fw-bold mb-0">Katalog Dekorasi</h1>
        <small class="text-muted">Pilih jenis acara dulu, baru saring tema &amp; harganya</small>
    </div>

    @php
        $baseQuery = request()->except(['category', 'page']);
        $categoryLabels = $categoryLabels ?? \App\Models\Decoration::categoryLabels();
    @endphp

    <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Jenis acara">
        <a href="{{ route('decorations.index', $baseQuery) }}"
           class="btn btn-sm {{ ! request()->filled('category') ? 'btn-gold' : 'btn-outline-gold' }}">
            Semua
        </a>
        @foreach ($categoryLabels as $key => $label)
            <a href="{{ route('decorations.index', array_merge($baseQuery, ['category' => $key])) }}"
               class="btn btn-sm {{ request('category') === $key ? 'btn-gold' : 'btn-outline-gold' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('decorations.index') }}" class="card-wd p-4 mb-4">
        @if (request()->filled('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold" for="filterSearch">Pencarian</label>
                <input type="search" id="filterSearch" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Nama / tema dekorasi...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold" for="filterTheme">Gaya</label>
                <select name="theme" id="filterTheme" class="form-select">
                    <option value="">Semua Gaya</option>
                    @foreach ($themes as $theme)
                        <option value="{{ $theme }}" {{ request('theme') === $theme ? 'selected' : '' }}>{{ ucfirst($theme) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold" for="filterMin">Harga Min</label>
                <input type="number" id="filterMin" name="min_price" value="{{ request('min_price') }}"
                       class="form-control" placeholder="0" min="0" inputmode="numeric">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold" for="filterMax">Harga Max</label>
                <input type="number" id="filterMax" name="max_price" value="{{ request('max_price') }}"
                       class="form-control" placeholder="10000000" min="0" inputmode="numeric">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold" for="filterSort">Urutkan</label>
                <select name="sort" id="filterSort" class="form-select">
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-gold">Filter</button>
            </div>
        </div>
        @if ($hasFilter ?? false)
            <div class="mt-3">
                <a href="{{ route('decorations.index') }}" class="small link-gold">&times; Reset semua filter</a>
            </div>
        @endif
    </form>

    <p class="small text-muted mb-4">
        Menampilkan <strong>{{ $decorations->total() }}</strong> dekorasi
        @if (request()->filled('category'))
            untuk kategori <strong>{{ $categoryLabels[request('category')] ?? ucfirst(request('category')) }}</strong>
        @endif
    </p>

    <div class="row g-4">
        @forelse ($decorations as $decoration)
            <div class="col-md-4">
                <div class="card-wd">
                    <img src="{{ $decoration->imageUrl() }}" alt="{{ $decoration->name }}">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge-theme">{{ $decoration->categoryLabel() }}</span>
                            @if ($decoration->is_popular)<span class="badge-gold">Populer</span>@endif
                        </div>
                        <h5 class="mb-1">{{ $decoration->name }}</h5>
                        <div class="mb-1"><small class="text-muted text-capitalize">Gaya {{ $decoration->theme }}</small></div>
                        <p class="small text-muted mb-3" style="min-height: 40px;">
                            {{ \Str::limit($decoration->description ?? '', 80) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-wd">Rp {{ number_format($decoration->price, 0, ',', '.') }}</span>
                            <a href="{{ route('decorations.show', $decoration) }}" class="btn btn-sm btn-pink">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-wd text-center">
                    Tidak ada dekorasi yang cocok dengan filter.
                    <a href="{{ route('decorations.index') }}" class="link-gold">Tampilkan semua dekorasi</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $decorations->links() }}
    </div>
</div>
@endsection
