<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin - FSKTM UTHM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            /* Warna mengikut tema gambar */
            --sidebar-bg: #00153D;      /* Biru Gelap (Navy) */
            --primary-blue: #284ED7;    /* Biru Terang (Active) */
            --body-bg: #f4f7fe;         /* Warna latar belakang dashboard */
            --text-light: #ffffff;
            --text-muted: #adb5bd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--body-bg);
            overflow-x: hidden;
        }

        /* Sidebar Style */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: var(--sidebar-bg);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: left;
        }

        .sidebar-header img {
            max-width: 180px;
            height: auto;
            margin-bottom: 15px;
        }

        .nav-section {
            flex: 1;
            padding: 0.5rem 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.85rem 1.5rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.2s ease;
            gap: 15px;
            font-size: 0.95rem;
            border-left: 4px solid transparent;
        }

        .nav-item i {
            width: 20px;
            font-size: 1.1rem;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .nav-item.active {
            background: var(--primary-blue);
            color: white;
            margin: 0 10px;
            border-radius: 8px;
        }

        /* --- TOP NAVBAR PUTIH & FLOATING (SAMA MACAM STAFF) --- */
        .top-navbar {
            background: #ffffff; /* PUTIH */
            padding: 0.8rem 1.5rem;
            color: #00153D;
            margin: 20px 25px 25px 25px; /* Floating */
            border-radius: 15px; /* Rounded corners */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); /* Shadow halus */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-icon {
            width: 38px;
            height: 38px;
            background: #f0f4ff;
            color: #284ED7;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 1rem;
        }

        .page-title-area h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
            color: #00153D;
            text-transform: none;
        }

        .user-info-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #284ED7;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border: none;
        }

        .logout-btn {
            color: #dc3545;
            background: transparent;
            border: none;
            padding: 5px;
            font-size: 1.1rem;
            transition: 0.3s;
        }

        .logout-btn:hover {
            opacity: 0.7;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 2rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .top-navbar { margin: 15px; }
        }

        /* Main Content adjustment */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
        }
        
        .content-padding {
            padding: 0 25px 25px 25px;
        }
    </style>
</head>
<body>
    <!-- Sidebar (Kekal Sama) -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('images/logo-uthm-web.png') }}" alt="Logo UTHM" style="max-width: 180px; display: block; margin: 0 auto;">
            <div style="margin-top: 20px; color: white; text-align: center;">
                <h5 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 0; letter-spacing: 0.5px;">
                    SISTEM PENYELARAS JAWATANKUASA
                </h5>
                <p style="font-size: 0.75rem; opacity: 0.8; margin-top: 5px; margin-bottom: 0;">
                    FSKTM, Universiti Tun Hussein Onn Malaysia
                </p>
            </div>
        </div>
        
        <div class="nav-section">
            <a href="{{ route('super.dashboard') }}" class="nav-item {{ request()->routeIs('super.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('super.users') }}" class="nav-item {{ request()->routeIs('super.users') ? 'active' : '' }}">
                <i class="fas fa-users"></i> <span>Urus Pengguna</span>
            </a>
            <a href="{{ route('super.users.create') }}" class="nav-item">
                <i class="fas fa-user-plus"></i> <span>Tambah Pengguna</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <p style="font-size: 0.65rem; color: rgba(255,255,255,0.5); margin-top: 10px;">
                © 2025 FSKTM, UTHM. <br>Hak Cipta Terpelihara.
            </p>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar PUTIH & FLOATING (SAMA MACAM STAFF) -->
        <nav class="top-navbar">
            <div class="page-title-area">
                <div class="page-icon">
                    <i class="fas fa-@yield('icon', 'th-large')"></i>
                </div>
                <h4>@yield('heading', 'Dashboard')</h4>
            </div>
            
            <div class="user-info-container">
                <div class="d-none d-md-block" style="text-align: right; line-height: 1.2;">
                    <span style="font-size: 0.85rem; font-weight: 700; color: #00153D;">{{ Auth::user()->name ?? 'Super Admin' }}</span><br>
                    <small style="font-size: 0.7rem; color: #6c757d;">Pentadbir Sistem</small>
                </div>
                <div class="user-avatar">
                    {{ substr(Auth::user()->name ?? 'S', 0, 1) }}
                </div>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </nav>

        <div class="content-padding">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>