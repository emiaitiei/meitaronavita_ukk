<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Manajemen Perpustakaan</title>
    <link rel="shortcut icon" href="{{ asset('images/logo-smp.jpeg') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/logo-smp.jpeg') }}" type="image/x-icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --biru-utama: #1E40AF;
            --biru-terang: #3B82F6;
            --biru-muda: #DBEAFE;
            --biru-gelap: #1E3A8A;
            --putih: #FFFFFF;
            --putih-soft: #F8FAFC;
            --abu-gelap: #1E293B;
            --abu-medium: #64748B;
            --abu-muda: #F1F5F9;
            --shadow-soft: 0 4px 6px -1px rgba(30, 64, 175, 0.1), 0 2px 4px -1px rgba(30, 64, 175, 0.06);
            --shadow-medium: 0 10px 15px -3px rgba(30, 64, 175, 0.15), 0 4px 6px -2px rgba(30, 64, 175, 0.1);
            --shadow-strong: 0 25px 50px -12px rgba(30, 64, 175, 0.25);
        }

        body {
            background-color: var(--abu-muda);
            color: var(--abu-gelap);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR - Blue gradient */
        .navbar-custom {
            background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            box-shadow: var(--shadow-medium);
            padding: 0.8rem 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.5rem;
            color: #FFFFFF !important;
            text-decoration: none;
        }

        .navbar-brand:hover {
            color: var(--biru-muda) !important;
        }

        .navbar-brand img {
            height: 45px;
            width: auto;
            border-radius: 8px;
        }

        .nav-link-custom {
            color: #FFFFFF !important;
            margin-left: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
        }

        .nav-link-custom:hover {
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .btn-logout {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #FFFFFF;
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-logout:hover {
            background-color: rgba(255, 255, 255, 0.3);
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        /* SIDEBAR - White with blue accents */
        .sidebar {
            background: linear-gradient(180deg, var(--putih) 0%, var(--putih-soft) 100%);
            min-height: calc(100vh - 70px);
            padding: 1.5rem 0;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
        }

        .sidebar-brand {
            color: var(--biru-utama);
            font-size: 1.3rem;
            font-weight: 700;
            padding: 0 1.5rem 1.5rem;
            border-bottom: 2px solid var(--biru-muda);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-brand i {
            color: var(--biru-terang);
            font-size: 1.5rem;
        }

        .sidebar .nav-link {
            color: var(--abu-gelap) !important;
            padding: 0.8rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar .nav-link:hover {
            background-color: var(--biru-muda);
            border-left-color: var(--biru-terang);
            color: var(--biru-utama) !important;
            padding-left: 1.8rem;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(90deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            border-left-color: var(--biru-terang);
            color: #FFFFFF !important;
            font-weight: 600;
            box-shadow: var(--shadow-soft);
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            color: var(--biru-terang);
        }

        .sidebar .nav-link.active i {
            color: #FFFFFF;
        }

        .sidebar-section-title {
            color: var(--biru-terang);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 1.2rem 1.5rem 0.5rem;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            padding: 2rem;
            background-color: var(--abu-muda);
        }

        /* CARD - Modern white cards with blue top border */
        .card-custom {
            border: none;
            background: var(--putih);
            box-shadow: var(--shadow-soft);
            border-radius: 16px;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            overflow: hidden;
            position: relative;
        }

        .card-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--biru-utama), var(--biru-terang));
        }

        .card-custom:hover {
            box-shadow: var(--shadow-strong);
            transform: translateY(-8px);
        }

        .card-header-custom {
            background: transparent;
            color: var(--biru-gelap);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            border-bottom: 1px solid var(--abu-muda);
        }

        .card-body-custom {
            padding: 1.5rem;
        }

        /* BUTTON */
        .btn-biru {
            background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            border: none;
            color: #FFFFFF;
            border-radius: 10px;
            padding: 0.7rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
        }

        .btn-biru:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(30, 64, 175, 0.4);
            color: #FFFFFF;
            background: linear-gradient(135deg, var(--biru-terang) 0%, var(--biru-utama) 100%);
        }

        .btn-outline-biru {
            background: transparent;
            border: 2px solid var(--biru-utama);
            color: var(--biru-utama);
            border-radius: 10px;
            padding: 0.6rem 1.4rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-biru:hover {
            background: var(--biru-utama);
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            border-radius: 8px;
        }

        /* ALERT */
        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: var(--shadow-soft);
        }

        .alert-success-custom {
            background: linear-gradient(135deg, #DCFCE7 0%, #BBF7D0 100%);
            color: #166534;
            border-left: 4px solid #22C55E;
        }

        .alert-danger-custom {
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            color: #991B1B;
            border-left: 4px solid #EF4444;
        }

        .alert-warning-custom {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
            color: #92400E;
            border-left: 4px solid #F59E0B;
        }

        .alert-info-custom {
            background: linear-gradient(135deg, var(--biru-muda) 0%, #BFDBFE 100%);
            color: var(--biru-gelap);
            border-left: 4px solid var(--biru-terang);
        }

        /* TABLE */
        .table-custom {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-custom thead {
            background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            color: #FFFFFF;
            font-weight: 600;
        }

        .table-custom thead th:first-child {
            border-top-left-radius: 12px;
        }

        .table-custom thead th:last-child {
            border-top-right-radius: 12px;
        }

        .table-custom tbody tr {
            transition: all 0.2s ease;
        }

        .table-custom tbody tr:hover {
            background-color: var(--biru-muda);
        }

        .table-custom tbody tr:nth-child(even) {
            background-color: rgba(219, 234, 254, 0.3);
        }

        .table-custom th, .table-custom td {
            padding: 1rem;
            vertical-align: middle;
        }

        /* BADGES */
        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-block;
        }

        .badge-dipinjam {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
            color: #92400E;
        }

        .badge-dikembalikan {
            background: linear-gradient(135deg, #DCFCE7 0%, #BBF7D0 100%);
            color: #166534;
        }

        .badge-hilang {
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            color: #991B1B;
        }

        /* FORM */
        .form-control, .form-select {
            border: 2px solid var(--abu-muda);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--biru-utama);
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.15);
            outline: none;
        }

        .form-label {
            color: var(--abu-gelap);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .invalid-feedback {
            color: #EF4444;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        /* STAT BOX - Blue gradient cards */
        .stat-box {
            background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            color: #FFFFFF;
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: var(--shadow-medium);
            transition: all 0.3s ease;
            margin-bottom: 1rem;
            position: relative;
            overflow: hidden;
        }

        .stat-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
        }

        .stat-box:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: var(--shadow-strong);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 1rem;
            gap: 2px;
        }

        .page-link {
            color: var(--biru-utama);
            border: 1px solid var(--abu-muda);
            border-radius: 4px;
            margin: 0 2px;
            padding: 0.2rem 0.5rem;
            font-size: 0.75rem;
            min-width: 28px;
            transition: all 0.2s ease;
        }

        .page-link:hover {
            background: var(--biru-utama);
            border-color: var(--biru-utama);
            color: #FFFFFF;
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            border-color: var(--biru-utama);
            color: #FFFFFF;
        }
        
        .page-link svg {
            width: 10px !important;
            height: 10px !important;
        }

        /* FOOTER */
        .footer-custom {
            background: linear-gradient(135deg, var(--abu-gelap) 0%, #0F172A 100%);
            color: rgba(255, 255, 255, 0.7);
            padding: 1.5rem;
            text-align: center;
            margin-top: auto;
        }

        .footer-custom a {
            color: var(--biru-terang);
            text-decoration: none;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                padding: 1rem;
            }

            .stat-box {
                margin-bottom: 1rem;
            }

            .card-custom:hover {
                transform: none;
            }
        }

        /* ICONS */
        .icon-custom {
            color: var(--biru-terang);
            margin-right: 0.5rem;
        }

        .icon-white {
            color: #FFFFFF;
            margin-right: 0.5rem;
        }

        /* USER BADGE */
        .user-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <!-- Logo & Brand -->
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo-smp.jpeg') }}" alt="PinjaM Buku">
                <span>Pinjam Buku</span>
            </a>

            <!-- Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: 2px solid rgba(255,255,255,0.3);">
                <span class="navbar-toggler-icon" style="filter: brightness(0) invert(1);"></span>
            </button>

            <!-- Navbar Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @if (auth()->check())
                        <li class="nav-item">
                            <span class="nav-link-custom user-badge">
                                <i class="fas fa-user-circle"></i>
                                {{ auth()->user()->name }}
                                <span class="badge bg-warning text-dark ms-1" style="font-size: 0.7rem;">{{ auth()->user()->role }}</span>
                            </span>
                        </li>
                        <li class="nav-item ms-2">
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-logout">
                                    <i class="fas fa-sign-out-alt"></i> Keluar
                                </button>
                            </form>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div style="display: flex; flex: 1;">
        @if (auth()->check() && !in_array(request()->route()->getName() ?? '', ['masuk', 'daftar', 'proses-masuk', 'proses-daftar', 'utama']))
            <!-- SIDEBAR -->
            <div class="sidebar" style="width: 260px; flex-shrink: 0;">
                <div class="sidebar-brand">
                    <i class="fas fa-book-open"></i>
                    <span>Menu</span>
                </div>
                <div class="nav flex-column">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>

                    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'petugas' || auth()->user()->role === 'superadmin')
                        <!-- Buku Management -->
                        <div class="sidebar-section-title">Kelola Data</div>
                        <a href="{{ route('buku.daftar') }}" 
                            class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                            <i class="fas fa-book"></i>
                            <span>Manajemen Buku</span>
                        </a>

                        <a href="{{ route('kategori.daftar') }}" 
                            class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            <span>Kategori</span>
                        </a>

                        <!-- Transaksi Management -->
                        <div class="sidebar-section-title">Peminjaman</div>
                        <a href="{{ route('transaksi.daftar') }}" 
                            class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Transaksi</span>
                        </a>

                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin')
                            <!-- User Management (Admin Only) -->
                            <div class="sidebar-section-title">Administrasi</div>
                            <a href="{{ route('user.daftar') }}" 
                                class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                                <i class="fas fa-users"></i>
                                <span>Manajemen User</span>
                            </a>
                        @endif
                    @endif

                    @if (auth()->user()->role === 'superadmin')
                        <!-- Superadmin Menu -->
                        <div class="sidebar-section-title">Superadmin</div>
                        <a href="{{ route('log-aktivitas.daftar') }}" 
                           class="nav-link {{ request()->routeIs('log-aktivitas.*') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-list"></i>
                            <span>Log Aktivitas</span>
                        </a>
                        <a href="{{ route('trash.index') }}" 
                           class="nav-link {{ request()->routeIs('trash.*') ? 'active' : '' }}">
                            <i class="fas fa-trash-restore"></i>
                            <span>Sampah</span>
                        </a>
                    @endif

                    @if (auth()->user()->role === 'siswa')
                        <!-- Siswa Menu -->
                        <div class="sidebar-section-title">Perpustakaan</div>
                        <a href="{{ route('buku.katalog') }}" 
                            class="nav-link {{ request()->routeIs('buku.katalog') ? 'active' : '' }}">
                            <i class="fas fa-search"></i>
                            <span>Katalog Buku</span>
                        </a>

                        <a href="{{ route('riwayat-peminjaman') }}" 
                            class="nav-link {{ request()->routeIs('riwayat-peminjaman') ? 'active' : '' }}">
                            <i class="fas fa-history"></i>
                            <span>Riwayat Peminjaman</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- PAGE CONTENT -->
        <main class="main-content" style="flex: 1;">
            @if (auth()->check())
                <!-- ALERTS -->
                @if ($errors->any())
                    <div class="alert alert-danger-custom alert-custom alert-dismissible fade show">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <strong><i class="fas fa-exclamation-circle"></i> Terjadi Kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('sukses'))
                    <div class="alert alert-success-custom alert-custom alert-dismissible fade show">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <i class="fas fa-check-circle"></i> {{ session('sukses') }}
                    </div>
                @endif

                @if (session('gagal'))
                    <div class="alert alert-danger-custom alert-custom alert-dismissible fade show">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <i class="fas fa-times-circle"></i> {{ session('gagal') }}
                    </div>
                @endif

                @if (session('peringatan'))
                    <div class="alert alert-warning-custom alert-custom alert-dismissible fade show">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <i class="fas fa-exclamation-triangle"></i> {{ session('peringatan') }}
                    </div>
                @endif
            @endif

            @yield('content')
        </main>
    </div>

    <!-- FOOTER -->
    <footer class="footer-custom">
        <p class="mb-0">&copy; 2026 Sistem Manajemen Perpustakaan Sekolah. 
            Dibuat dengan <i class="fas fa-heart" style="color: var(--biru-terang);"></i> untuk pendidikan.
        </p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>
