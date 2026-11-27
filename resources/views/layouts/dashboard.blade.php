<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Auliia Decoration</title>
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
            --wd-sidebar: #3d2b2e;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--wd-cream); color: var(--wd-dark); }
        h1, h2, h3, h4, .font-serif { font-family: 'Cormorant Garamond', serif; }
        .sidebar {
            background: var(--wd-sidebar);
            min-height: 100vh;
            width: 260px;
            position: fixed;
            top: 0; left: 0;
            padding: 1.5rem 1rem;
            overflow-y: auto;
            z-index: 1030;
        }
        .sidebar .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: #fff;
            display: block;
            text-decoration: none;
            margin-bottom: 1.8rem;
            padding-left: 0.75rem;
        }
        .sidebar .brand span { color: var(--wd-gold-soft); }
        .sidebar .nav-section {
            color: #b7a0a3;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 1.2rem 0 0.5rem;
            padding-left: 0.75rem;
        }
        .sidebar a.side-link { display: flex;
            align-items: center;
            gap: 0.6rem;
            color: #f0e4e5;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            padding: 0.6rem 0.75rem;
            border-radius: 10px;
            margin-bottom: 0.2rem;
            transition: background .2s;
        }
        .sidebar a.side-link:hover { background: rgba(255,255,255,0.08); color: #fff; } .sidebar a.side-link.active { background: linear-gradient(135deg, var(--wd-gold), var(--wd-gold-soft));
            color: #fff;
            box-shadow: 0 6px 16px rgba(201,162,39,0.35);
        }
        .main-area { margin-left: 260px; padding: 1.75rem; }
        .topbar {
            background: var(--wd-white);
            border-radius: 16px;
            border: 1px solid #f3e3e5;
            padding: 0.9rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .btn-gold {
            background: linear-gradient(135deg, var(--wd-gold), var(--wd-gold-soft));
            color: #fff; border: none; font-weight: 600;
            border-radius: 50px; padding: 0.5rem 1.3rem;
        }
        .btn-gold:hover { color: #fff; }
        .btn-pink { background: var(--wd-pink-deep); color: #fff; border: none; font-weight: 600; border-radius: 50px; padding: 0.5rem 1.3rem; }
        .btn-pink:hover { background: #d98994; color: #fff; }
        .panel {
            background: var(--wd-white);
            border-radius: 18px;
            border: 1px solid #f3e3e5;
            padding: 1.5rem;
            height: 100%;
        }
        .stat-card {
            background: var(--wd-white);
            border-radius: 18px;
            border: 1px solid #f3e3e5;
            padding: 1.25rem;
            height: 100%;
        }
        .stat-card .stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.1rem;
            font-weight: 700;
            color: var(--wd-gold);
        }
        .table thead { background: var(--wd-cream); }
        .badge-theme { background: var(--wd-pink); color: #a14f5c; font-weight: 600; border-radius: 50px; }
        .badge-gold { background: linear-gradient(135deg, var(--wd-gold), var(--wd-gold-soft)); color: #fff; font-weight: 600; border-radius: 50px; }
        .alert-wd { background: var(--wd-pink); border: none; color: #7d3542; }
        .stars { color: var(--wd-gold); letter-spacing: 2px; }
        .card-wd { background: #fff; border: 1px solid #f3e3e5; border-radius: 16px; overflow: hidden; }
        @media (max-width: 991.98px) {
            .sidebar { width: 100%; min-height: auto; position: static; padding: 1rem; }
            .main-area { margin-left: 0; padding: 1rem; }
        }
    </style>
</head>
<body>
<div class="sidebar">
    <a class="brand" href="{{ route('home') }}"><span>Auliia</span> Decoration</a>
    <div class="nav-section">Menu</div>
    @yield('sidebar')
    <div class="nav-section">Akun</div>
    <a class="side-link" href="{{ route('home') }}">Lihat Website</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="side-link w-100 text-start border-0 bg-transparent" style="color:#f0e4e5;" type="submit">Logout</button>
    </form>
</div>

<div class="main-area">
    <div class="topbar">
        <div>
            <h4 class="mb-0">@yield('page_title', 'Dashboard')</h4>
            <small class="text-muted">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }})</small>
        </div>
        @yield('topbar_actions')
    </div>

    @if (session('success'))
        <div class="alert alert-wd alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
