<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Auliia Decoration — Wedding Decoration Dream')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --wd-white: #ffffff;
            --wd-cream: #fff8f0;
            --wd-pink: #f8d7da;
            --wd-pink-deep: #e8a5ad;
            --wd-gold: #c9a227;
            --wd-gold-soft: #e6c65c;
            --wd-dark: #3d2b2e;
            --wd-muted: #8a7476;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--wd-cream);
            color: var(--wd-dark);
        }
        h1, h2, h3, h4, .font-serif {
            font-family: 'Cormorant Garamond', serif;
        }
        .navbar-wd {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--wd-pink);
        }
        .navbar-wd .navbar-brand {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--wd-dark);
            letter-spacing: 1px;
            display: flex;
            align-items: center;
        }
        .navbar-wd .navbar-brand img { height: 54px; }
        .navbar-wd .brand-gold { color: var(--wd-gold); }
        .nav-link-wd {
            color: var(--wd-dark) !important;
            font-weight: 500;
            font-size: 0.95rem;
            margin: 0 0.35rem;
        }
        .nav-link-wd:hover { color: var(--wd-gold) !important; }
        .btn-gold {
            background: linear-gradient(135deg, var(--wd-gold), var(--wd-gold-soft));
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.6rem 1.6rem;
            box-shadow: 0 6px 18px rgba(201, 162, 39, 0.3);
        }
        .btn-gold:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 10px 22px rgba(201, 162, 39, 0.4); }
        .btn-pink {
            background: var(--wd-pink-deep);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.6rem 1.6rem;
        }
        .btn-pink:hover { background: #d98994; color: #fff; }
        .btn-outline-gold {
            border: 2px solid var(--wd-gold);
            color: var(--wd-gold);
            font-weight: 600;
            border-radius: 50px;
            padding: 0.55rem 1.5rem;
            background: transparent;
        }
        .btn-outline-gold:hover { background: var(--wd-gold); color: #fff; }
        .card-wd {
            background: var(--wd-white);
            border: 1px solid #f3e3e5;
            border-radius: 18px;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease;
            height: 100%;
        }
        .card-wd:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(61, 43, 46, 0.12); }
        .card-wd img { object-fit: cover; width: 100%; height: 220px; }
        .badge-theme {
            background: var(--wd-pink);
            color: #a14f5c;
            font-weight: 600;
            font-size: 0.75rem;
            border-radius: 50px;
            padding: 0.35rem 0.8rem;
        }
        .badge-gold {
            background: linear-gradient(135deg, var(--wd-gold), var(--wd-gold-soft));
            color: #fff;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.35rem 0.8rem;
        }
        .section-title { position: relative; margin-bottom: 2rem; }
        .section-title::after {
            content: '';
            display: block;
            width: 70px; height: 4px;
            background: linear-gradient(90deg, var(--wd-gold), var(--wd-pink-deep));
            border-radius: 4px; margin-top: 0.5rem;
        }
        .hero-wd {
            background:
                linear-gradient(90deg, rgba(255,248,240,0.94) 0%, rgba(255,248,240,0.84) 40%, rgba(255,248,240,0.35) 62%, rgba(255,248,240,0) 82%),
                url('/images/hero-beranda.jpg') center 40%/cover no-repeat;
            border-radius: 0 0 40px 40px;
            min-height: 640px;
            display: flex;
            align-items: center;
        }
        @media (max-width: 991.98px) {
            .hero-wd {
                min-height: auto;
                background:
                    linear-gradient(180deg, rgba(255,248,240,0.96) 0%, rgba(255,248,240,0.92) 55%, rgba(255,248,240,0.6) 100%),
                    url('/images/hero-beranda.jpg') center/cover no-repeat;
            }
        }
        .price-wd { color: var(--wd-gold); font-weight: 700; font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; }
        .footer-wd { background: var(--wd-dark); color: #f5e9ea; }
        .footer-wd a { color: var(--wd-pink); text-decoration: none; }
        .footer-wd a:hover { color: var(--wd-gold-soft); }
        .stars { color: var(--wd-gold); letter-spacing: 2px; }
        .stat-card {
            background: var(--wd-white);
            border-radius: 18px;
            border: 1px solid #f3e3e5;
            padding: 1.25rem;
            height: 100%;
        }
        .stat-card .stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--wd-gold);
        }
        .alert-wd-success { background: var(--wd-pink); border: none; color: #7d3542; }
        .table-wd thead { background: var(--wd-cream); color: var(--wd-dark); }
        .link-gold { color: var(--wd-gold); font-weight: 600; text-decoration: none; }
        .link-gold:hover { color: #a8841c; }
        .theme-dot { width: 26px; height: 26px; border-radius: 50%; display: inline-block; border: 2px solid #fff; box-shadow: 0 0 0 1px #ddd; cursor: pointer; }
        .theme-dot.active { box-shadow: 0 0 0 3px var(--wd-gold); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-wd sticky-top py-2">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="brand-gold">Auliia</span>&nbsp;Decoration
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link nav-link-wd" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link nav-link-wd" href="{{ route('decorations.index') }}">Katalog Dekorasi</a></li>
                <li class="nav-item"><a class="nav-link nav-link-wd" href="{{ route('packages.index') }}">Paket & Harga</a></li>
                @auth
                    @if (auth()->user()->isCustomer())
                        <li class="nav-item"><a class="nav-link nav-link-wd" href="{{ route('customer.designs.create') }}">Virtual Design</a></li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-link-wd dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if (auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                            @elseif (auth()->user()->isVendor())
                                <li><a class="dropdown-item" href="{{ route('vendor.dashboard') }}">Dashboard Vendor</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">Dashboard Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.designs.index') }}">Desain Saya</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link nav-link-wd" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-gold btn-sm" href="{{ route('register') }}">Daftar Sekarang</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-wd-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer-wd mt-5 py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="font-serif fw-bold mb-3" style="font-size: 1.9rem; letter-spacing: 1px;">
                    <span style="color: var(--wd-gold-soft);">Auliia</span> Decoration
                </div>
                <p class="small">Platform digital pemesanan jasa dekorasi pernikahan yang menghubungkan calon pengantin dengan vendor dekorasi terpercaya.</p>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">Navigasi</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('decorations.index') }}">Katalog Dekorasi</a></li>
                    <li class="mb-2"><a href="{{ route('packages.index') }}">Paket & Harga</a></li>
                    <li class="mb-2"><a href="{{ route('register') }}">Daftar</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">Kontak</h5>
                <p class="small mb-1">Magelang, Jawa Tengah</p>
                <p class="small mb-1">halo@auliia.id</p>
                <p class="small">+62 812-3456-7890</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="small text-center mb-0">&copy; {{ date('Y') }} Auliia Decoration. Semua hak cipta dilindungi.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
