@extends('layouts.dashboard')

@section('title', 'Beri Ulasan')
@section('page_title', 'Ulasan untuk '.$booking->vendor->shop_name)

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
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="panel">
            <h4 class="mb-1">Beri Rating & Ulasan</h4>
            <p class="text-muted small mb-4">
                Pesanan <strong>{{ $booking->booking_code }}</strong> — {{ $booking->package->name }}
                oleh <strong>{{ $booking->vendor->shop_name }}</strong>
            </p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('customer.reviews.store', $booking) }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Rating</label>
                    <div class="d-flex gap-2" id="starPicker">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="star-option" style="cursor: pointer; font-size: 2rem; color: var(--wd-gold);">
                                <input type="radio" name="rating" value="{{ $i }}" class="d-none" {{ old('rating') == $i ? 'checked' : ($i === 5 ? 'checked' : '') }}>
                                <span class="star-icon" data-value="{{ $i }}">&#9733;</span>
                            </label>
                        @endfor
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ulasan (opsional)</label>
                    <textarea name="comment" rows="5" class="form-control" placeholder="Ceritakan pengalamanmu menggunakan jasa vendor ini...">{{ old('comment') }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Kirim Ulasan</button>
                    <a href="{{ route('customer.bookings.show', $booking) }}" class="btn btn-outline-gold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('#starPicker .star-icon').forEach(icon => {
        icon.addEventListener('click', () => {
            const value = icon.dataset.value;
            document.querySelector('#starPicker input[value="' + value + '"]').checked = true;
            document.querySelectorAll('#starPicker .star-icon').forEach(s => {
                s.innerHTML = parseInt(s.dataset.value) <= value ? '&#9733;' : '&#9734;';
            });
        });
    });
</script>
@endpush
