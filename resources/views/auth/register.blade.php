@extends('layouts.app')

@section('title', 'Daftar — Auliia Decoration')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
<div class="card-wd p-4 p-md-5">
<div class="font-serif fw-bold text-center mb-3" style="font-size: 2.4rem; letter-spacing: 1px;">
                    <span style="color: var(--wd-gold);">Auliia</span> Decoration
                </div>
<h2 class="fw-bold text-center mb-1">Daftar Akun Baru</h2>
                <p class="text-muted text-center mb-4 small">Gabung bersama Auliia Decoration — Wedding Decoration Dream</p>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required placeholder="Contoh: Siti Aminah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="nama@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. HP (opsional)</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="0812xxxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Saya mendaftar sebagai</label>
                    <select name="role" class="form-select" required>
                        <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer — calon pengantin yang ingin memesan dekorasi</option>
                    </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ulangi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 mt-4">Daftar Sekarang</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Sudah punya akun? <a href="{{ route('login') }}" class="link-gold">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
