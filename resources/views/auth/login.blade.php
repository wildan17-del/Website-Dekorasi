@extends('layouts.app')

@section('title', 'Masuk — Auliia Decoration')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card-wd p-4 p-md-5">
                <div class="font-serif fw-bold text-center mb-3" style="font-size: 2.4rem; letter-spacing: 1px;">
                    <span style="color: var(--wd-gold);">Auliia</span> Decoration
                </div>
                <h2 class="fw-bold text-center mb-1">Masuk</h2>
                <p class="text-muted text-center mb-4 small">Selamat datang kembali di Auliia Decoration</p>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="nama@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label small text-muted">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Masuk</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Belum punya akun? <a href="{{ route('register') }}" class="link-gold">Daftar sekarang</a>
                </p>
                <hr>
                <div class="small text-muted">
                    <strong>Akun demo:</strong><br>
                    Admin: admin@auliia.id / password<br>
                    Vendor: vendor@auliia.id / password<br>
                    Customer: customer@auliia.id / password
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
