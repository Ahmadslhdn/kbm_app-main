<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Monitoring KBM SMK Negeri Kasomalang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            
            --primary-color: #2E5CFF;
            --primary-gradient: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);

            --secondary-color: #F8FAFC;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --bg-body: #F1F5F9;

            
            --icon-yellow: #FACC15;
            --icon-green: #10B981;
            --icon-purple: #8B5CF6;
            --icon-orange: #F97316;
            --icon-red: #EF4444;

           
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            padding-top: 80px;
        }

        
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1100;
            background: var(--primary-gradient);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-bottom: none;
            min-height: 80px;
            padding: 0.9rem 1.5rem;
        }


        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        
        .sidebar {
            background: var(--primary-gradient);
            color: white;
            min-height: 100vh;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            overflow-y: auto;
            max-height: 100vh;
        }

        @media (min-width: 768px) {
            .sidebar {
                position: fixed;
                top: 80px;
                left: 0;
                width: 220px;
                height: calc(100vh - 80px);
                z-index: 1050;
            }

            .content {
                margin-left: 220px;
            }
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 14px 20px;
            display: block;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgba(255,255,255,0.15);
            border-left-color: white;
            color: white;
        }

        .sidebar .nav-header {
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            margin-top: 20px;
            letter-spacing: 1px;
        }

        .sidebar .nav-header:first-child {
            margin-top: 0;
        }

        .sidebar-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar-logo {
            width: 130px;
            height: 130px;
            border-radius: 8px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar-title {
            font-weight: 700;
            font-size: 1rem;
            text-align: center;
            margin: 0;
        }

        .sidebar-greeting {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
            text-align: center;
            margin-top: 6px;
        }

        .content {
            padding: 30px;
        }

       
        .card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 24px;
            overflow: hidden;
        }

        
        .stat-card {
            text-align: center;
            padding: 24px;
            border-radius: 16px;
            color: #fff !important;
            border: none !important;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card small,
        .stat-card .text-muted {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .stat-card .fas,
        .stat-card .fa,
        .stat-card i,
        .stat-card p,
        .stat-card h3 {
            color: #fff !important;
        }

        .stat-card.guru {
            background-color: #3B82F6 !important;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4) !important;
        }
        .stat-card.guru:hover {
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.6) !important;
        }

        .stat-card.hadir {
            background-color: #10B981 !important;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4) !important;
        }
        .stat-card.hadir:hover {
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.6) !important;
        }

        .stat-card.terlambat {
            background-color: #F97316 !important;
            box-shadow: 0 8px 25px rgba(249, 115, 22, 0.4) !important;
        }
        .stat-card.terlambat:hover {
            box-shadow: 0 12px 30px rgba(249, 115, 22, 0.6) !important;
        }

        .stat-card.tidak-hadir {
            background-color: #EF4444 !important;
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4) !important;
        }
        .stat-card.tidak-hadir:hover {
            box-shadow: 0 12px 30px rgba(239, 68, 68, 0.6) !important;
        }

        .stat-card h3 {
            font-weight: 800;
            font-size: 2.2rem;
            margin: 12px 0;
        }

        .stat-card p {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .card-header {
            background-color: white;
            color: var(--text-main);
            border-bottom: 1px solid #E2E8F0;
            padding: 20px 24px;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            transition: transform 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #1D4ED8;
            border-color: #1D4ED8;
            transform: translateY(-1px);
        }

        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 500;
        }

        .table {
            color: var(--text-main);
        }

        .table-hover tbody tr:hover {
            background-color: #F8FAFC;
        }

        .alert {
            border: none;
            border-radius: 12px;
        }

        .footer {
            background-color: transparent;
            color: var(--text-muted);
            padding: 20px;
            text-align: center;
            margin-top: 30px;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                min-height: auto;
                width: 100%;
                padding-bottom: 12px;
            }

            .content {
                padding: 15px;
                min-width: 0;
            }

            .container-fluid {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
        }

    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="fas fa-chart-line"></i> SIM-KBM SMKN Kasomalang
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> {{ Auth::user()->name ?? 'User' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="/profile">Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @if(Auth::check() && Auth::user()->role === 'admin')
                <!-- Sidebar Admin -->
                <div class="col-md-2 p-0" style="background-color: var(--primary-color);">
                    <div class="sidebar p-0" style="background-color: transparent;">
                        <div class="sidebar-header">
                            <div class="sidebar-logo">
                                <img src="/image/logonekas.png" alt="Logo Sekolah">
                            </div>
                            <h5 class="sidebar-title">ADMIN</h5>
                            <p class="sidebar-greeting">Selamat datang</p>
                        </div>

                        <a href="/admin/dashboard" class="{{ (request()->is('admin/dashboard*') || request()->is('admin/monitoring*') || request()->is('admin/laporan*')) ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt me-2"></i> DASHBOARD
                        </a>

                        <a href="/admin/jadwal" class="{{ request()->is('admin/jadwal*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-alt"></i> Kelola Jadwal
                        </a>
                        <a href="/admin/master-kbm" class="{{ request()->is('admin/master-kbm*') ? 'active' : '' }}">
                            <i class="fas fa-book-open"></i> Master KBM
                        </a>

                        <a data-bs-toggle="collapse" href="#dataMasterMenu" role="button"
                           aria-expanded="{{ request()->is('admin/guru*') || request()->is('admin/kelas*') || request()->is('admin/siswa*') || request()->is('admin/mapel*') ? 'true' : 'false' }}"
                           aria-controls="dataMasterMenu"
                           class="{{ request()->is('admin/guru*') || request()->is('admin/kelas*') || request()->is('admin/siswa*') || request()->is('admin/mapel*') ? 'active' : '' }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-key me-2"></i> DATA MASTER</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </a>

                        <div class="collapse {{ request()->is('admin/guru*') || request()->is('admin/kelas*') || request()->is('admin/siswa*') || request()->is('admin/mapel*') ? 'show' : '' }}" id="dataMasterMenu">
                            <div class="ps-4">
                                <a href="/admin/guru" class="d-block py-2 text-decoration-none text-light {{ request()->is('admin/guru*') ? 'active' : '' }}">
                                    > Guru
                                </a>
                                <a href="/admin/kelas" class="d-block py-2 text-decoration-none text-light {{ request()->is('admin/kelas*') ? 'active' : '' }}">
                                    > Kelas
                                </a>
                                <a href="/admin/siswa" class="d-block py-2 text-decoration-none text-light {{ request()->is('admin/siswa*') ? 'active' : '' }}">
                                    > Siswa
                                </a>
                                <a href="/admin/mapel" class="d-block py-2 text-decoration-none text-light {{ request()->is('admin/mapel*') ? 'active' : '' }}">
                                    > Mapel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Konten Admin -->
                <div class="col-md-10 content">
            @elseif(Auth::check() && Auth::user()->role === 'guru')
                <!-- Sidebar Guru -->
                <div class="col-md-2 p-0" style="background-color: var(--primary-color);">
                    <div class="sidebar p-0" style="background-color: transparent;">
                        <div class="sidebar-header">
                            <div class="sidebar-logo">
                                <img src="/image/logonekas.png" alt="Logo Sekolah">
                            </div>
                            <h5 class="sidebar-title">{{ Auth::user()->name }}</h5>
                            <p class="sidebar-greeting">Selamat datang</p>
                        </div>

                        <a href="/guru/absensi/create" class="{{ request()->is('guru/absensi*') ? 'active' : '' }}">
                            <i class="fas fa-qrcode me-2"></i> Scan Absensi
                        </a>

                        <a href="/guru/riwayat" class="{{ request()->is('guru/riwayat*') || request()->is('guru/jadwal*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-alt me-2"></i> Jadwal dan Riwayat
                        </a>

                        <a href="/guru/agenda" class="{{ request()->is('guru/agenda*') ? 'active' : '' }}">
                            <i class="fas fa-edit me-2"></i> Input Agenda KBM
                        </a>

                        <a href="/guru/rekap-siswa" class="{{ request()->is('guru/rekap-siswa*') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-check me-2"></i> Input Rekap Absensi Siswa
                        </a>
                    </div>
                </div>

                <!-- Konten Guru -->
                <div class="col-md-10 content">
            @else
                <!-- Konten default (tanpa sidebar) -->
                <div class="col-12 content">
            @endif

                <!-- Alert Messages -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-exclamation-circle"></i> Error!</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>


    <!-- Footer -->
    <div class="footer">
        <p class="mb-0">&copy; 2026 Sistem Monitoring KBM SMK Negeri Kasomalang. All rights reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
</body>
</html>
