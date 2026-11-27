@extends('layouts.dashboard')

@section('title', 'Konsultasi')
@section('page_title', 'Konsultasi Pelanggan')

@section('sidebar')
    <a class="side-link" href="{{ route('vendor.dashboard') }}">Beranda Dashboard</a>
    <div class="nav-section">Katalog</div>
    <a class="side-link" href="{{ route('vendor.decorations.index') }}">Dekorasi Saya</a>
    <a class="side-link" href="{{ route('vendor.packages.index') }}">Paket & Harga</a>
    <div class="nav-section">Operasional</div>
    <a class="side-link" href="{{ route('vendor.bookings.index') }}">Pesanan Masuk</a>
    <a class="side-link active" href="{{ route('vendor.consultations.index') }}">Konsultasi</a>
    <div class="nav-section">Akun</div>
    <a class="side-link" href="{{ route('vendor.profile') }}">Profil Bisnis</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        @forelse ($consultations as $consultation)
            <div class="panel mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <strong>{{ $consultation->user->name ?? 'Pelanggan' }}</strong>
                        <span class="badge {{ ['unread' => 'bg-warning text-dark', 'read' => 'bg-secondary', 'replied' => 'bg-success'][$consultation->status] ?? 'bg-secondary' }} ms-2">
                            {{ $consultation->status }}
                        </span>
                        <br>
                        <small class="text-muted">{{ $consultation->user->email ?? '-' }} &middot; {{ $consultation->created_at->format('d M Y H:i') }}</small>
                    </div>
                </div>
                <h6 class="mb-1">{{ $consultation->subject }}</h6>
                <p class="small text-muted mb-3">{{ $consultation->message }}</p>

                <div class="d-flex gap-2 flex-wrap">
                    @if ($consultation->status === 'unread')
                        <form method="POST" action="{{ route('vendor.consultations.read', $consultation) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-gold">Tandai Sudah Dibaca</button>
                        </form>
                    @endif
                    <button class="btn btn-sm btn-pink" data-bs-toggle="collapse" data-bs-target="#reply{{ $consultation->id }}">Balas</button>
                </div>
                <div class="collapse mt-3" id="reply{{ $consultation->id }}">
                    <form method="POST" action="{{ route('vendor.consultations.reply', $consultation) }}">
                        @csrf
                        <textarea name="reply" rows="3" class="form-control mb-2" required placeholder="Tulis balasan untuk pelanggan..."></textarea>
                        <button class="btn btn-sm btn-gold">Kirim Balasan</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="panel text-center py-5">
                <h4>Belum ada konsultasi</h4>
                <p class="text-muted">Pelanggan akan mengirim konsultasi dari halaman toko Anda.</p>
            </div>
        @endforelse
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <h5 class="mb-3">Tentang Konsultasi</h5>
            <p class="small text-muted">
                Customer mengirim konsultasi lewat halaman toko Anda (menu "Konsultasi Vendor").
                Balas pesan mereka agar cepat mendapat kepercayaan untuk memesan.
            </p>
            <a href="{{ route('vendor.show', auth()->user()->vendor) }}" class="btn btn-outline-gold w-100 btn-sm">Lihat Halaman Toko</a>
        </div>
    </div>
</div>
@endsection
