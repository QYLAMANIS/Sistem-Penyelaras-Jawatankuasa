<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Penyelaras Jawatankuasa FSKTM UTHM')</title>
    
    <!-- Bootstrap 5 (Untuk komponen sedia ada) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #00a8ff;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --sidebar-bg: #1a1a2e;
            --sidebar-hover: #16213e;
            --card-bg: #ffffff;
            --text-primary: #2c3e50;
            --text-secondary: #7f8c8d;
            --border: #e0e0e0;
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
            background: #f5f7fa;
            overflow-x: hidden;
            color: var(--text-primary);
        }

        /* Sidebar Styles */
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
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .logo-area h2 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--secondary);
        }

        .logo-area p {
            font-size: 0.7rem;
            opacity: 0.8;
        }

        .nav-section {
            flex: 1;
            padding: 1rem 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            gap: 12px;
        }

        .nav-item i {
            width: 20px;
            font-size: 1.1rem;
        }

        .nav-item:hover {
            background: var(--sidebar-hover);
            padding-left: 2rem;
            color: white;
        }

        .nav-item.active {
            background: var(--secondary);
            color: white;
        }

        /* Submenu items */
        .submenu-item {
            padding-left: 3rem !important;
            font-size: 0.9rem;
        }
        
        .submenu-item i {
            width: 18px !important;
            font-size: 0.9rem !important;
        }
        
        .submenu-item.active {
            background: var(--secondary);
            color: white;
        }
        
        .submenu-item:hover {
            background: var(--sidebar-hover);
            padding-left: 3.5rem !important;
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 20px;
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            color: var(--primary);
        }

        .page-title i {
            color: var(--secondary);
            margin-right: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid var(--border);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-title {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .stat-title i {
            color: var(--secondary);
            margin-right: 5px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }

        .stat-sub {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        /* Workload Card */
        .workload-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
            margin-bottom: 1.5rem;
        }

        .workload-card h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .workload-card h3 i {
            color: var(--secondary);
            margin-right: 8px;
        }

        .workload-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--border);
        }

        .workload-item:last-child {
            border-bottom: none;
        }

        /* Badge Status */
        .badge-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-normal {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        /* Tables */
        .data-table {
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .data-table thead {
            background: var(--primary);
            color: white;
        }

        .data-table th,
        .data-table td {
            padding: 12px 15px;
            text-align: left;
        }

        .data-table tbody tr:hover {
            background: #f8f9fa;
        }

        /* Buttons */
        .btn-custom {
            padding: 8px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary-custom {
            background: var(--secondary);
            color: white;
        }

        .btn-primary-custom:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar.show {
                transform: translateX(0);
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 5px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            min-width: 150px;
            display: none;
            z-index: 1000;
        }

        .dropdown-menu.show {
            display: block;
        }
        
        .main-content {
            animation: fadeIn 0.5s ease-out;
        }

        /* Rotate arrow for submenu */
        .fa-chevron-down.rotated {
            transform: rotate(180deg);
        }
        /* Fix for submenu items hover */
.submenu-item {
    padding-left: 3rem !important;
    font-size: 0.9rem;
    border-left: 3px solid transparent;
}

.submenu-item i {
    width: 18px !important;
    font-size: 0.9rem !important;
}

.submenu-item.active {
    background: var(--secondary);
    color: white;
    border-left-color: var(--secondary) !important;
}

.submenu-item:hover {
    background: var(--sidebar-hover);
    padding-left: 3.5rem !important;
    color: white;
}

/* Fix for nav-item with dropdown */
.nav-item > div {
    width: 100%;
}

/* Active state for parent menu */
.nav-item-parent-active {
    background: var(--secondary) !important;
    color: white !important;
}

    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/Logo-Rasmi.png') }}" alt="Logo UTHM" style="max-width: 180px; display: block; margin: 0 auto;">
        <div style="margin-top: 20px; color: white; text-align: center;">
            <h5 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 0; letter-spacing: 0.5px;">
                SISTEM PENYELARAS JAWATANKUASA
            </h5>
            <p style="font-size: 0.75rem; opacity: 0.8; margin-top: 5px; margin-bottom: 0;">
                FSKTM, Universiti Tun Hussein Onn Malaysia
            </p>
        </div>
    </div>
    
        <!-- ===== MENU UTAMA ===== -->
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> <span>Papan Pemuka</span>
        </a>
        
        <a href="{{ route('faculties.index') }}" class="nav-item {{ request()->routeIs('faculties.*') ? 'active' : '' }}">
            <i class="fas fa-building"></i> <span>Fakulti</span>
        </a>
        
        <a href="{{ route('departments.index') }}" class="nav-item {{ request()->routeIs('departments.*') ? 'active' : '' }}">
            <i class="fas fa-layer-group"></i> <span>Jabatan</span>
        </a>
        
        <a href="{{ route('staff.index') }}" class="nav-item {{ request()->routeIs('staff.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> <span>Staff</span>
        </a>

        <!-- ===== PENGURUSAN JAWATANKUASA (DROPDOWN/SUB-MENU) ===== -->
        <div class="nav-item" style="cursor: pointer; flex-direction: column; align-items: stretch; padding: 0;">
            <!-- Parent Menu -->
            <div onclick="toggleSubmenu(event, 'jawatankuasaSubmenu')" 
                 style="display: flex; align-items: center; padding: 0.75rem 1.5rem; gap: 12px; 
                        color: rgba(255,255,255,0.8);
                        transition: all 0.3s ease; border-radius: 0;">
                <i class="fas fa-users-cog" style="width: 20px;"></i>
                <span style="flex: 1;">Pengurusan Jawatankuasa</span>
                <i class="fas fa-chevron-down" id="jawatankuasaArrow" 
                   style="font-size: 0.8rem; transition: transform 0.3s; 
                          {{ request()->routeIs('jawatankuasas.*') || request()->routeIs('jenis-jawatan.*') ? 'transform: rotate(180deg);' : '' }}">
                </i>
            </div>
            
            <!-- Submenu Items -->
            <div id="jawatankuasaSubmenu" 
                 style="padding-left: 0; overflow: hidden; transition: all 0.3s ease;
                        {{ request()->routeIs('jawatankuasas.*') || request()->routeIs('jenis-jawatan.*') ? 'display: block;' : 'display: none;' }}">
                
                <a href="{{ route('jawatankuasas.index') }}" 
                   class="nav-item submenu-item {{ request()->routeIs('jawatankuasas.index') ? 'active' : '' }}" 
                   style="padding-left: 3rem !important; font-size: 0.9rem; border-left: 3px solid transparent;
                          {{ request()->routeIs('jawatankuasas.index') ? 'border-left-color: #3498db;' : '' }}">
                    <i class="fas fa-list" style="width: 18px !important; font-size: 0.9rem !important;"></i> 
                    <span>Senarai Peranan Jawatankuasa</span>
                </a>
                
                <a href="{{ route('jenis-jawatan.index') }}" 
                   class="nav-item submenu-item {{ request()->routeIs('jenis-jawatan.index') ? 'active' : '' }}" 
                   style="padding-left: 3rem !important; font-size: 0.9rem; border-left: 3px solid transparent;
                          {{ request()->routeIs('jenis-jawatan.index') ? 'border-left-color: #3498db;' : '' }}">
                    <i class="fas fa-tasks" style="width: 18px !important; font-size: 0.9rem !important;"></i> 
                    <span>Peranan Jawatan</span>
                </a>
            </div>
        </div>

        <!-- ===== PENYELARASAN ===== -->
        <a href="{{ route('penyelarasan') }}" class="nav-item {{ request()->routeIs('penyelarasan') ? 'active' : '' }}">
            <i class="fas fa-handshake"></i> <span>Penyelarasan Jawatan</span>
        </a>

        <!-- ===== MESYUARAT (DROPDOWN/SUB-MENU) ===== -->
        <div class="nav-item" style="cursor: pointer; flex-direction: column; align-items: stretch; padding: 0;">
            <div onclick="toggleSubmenu(event, 'agendaSubmenu')" 
                 style="display: flex; align-items: center; padding: 0.75rem 1.5rem; gap: 12px; 
                        color: rgba(255,255,255,0.8);
                        transition: all 0.3s ease; border-radius: 0;">
                <i class="fas fa-calendar-check" style="width: 20px;"></i>
                <span style="flex: 1;">Mesyuarat</span>
                <i class="fas fa-chevron-down" id="agendaArrow" 
                   style="font-size: 0.8rem; transition: transform 0.3s; 
                          {{ request()->routeIs('agendas.*') ? 'transform: rotate(180deg);' : '' }}">
                </i>
            </div>
            
            <div id="agendaSubmenu" 
                 style="padding-left: 0; overflow: hidden; transition: all 0.3s ease;
                        {{ request()->routeIs('agendas.*') ? 'display: block;' : 'display: none;' }}">
                <a href="{{ route('agendas.index') }}" 
                   class="nav-item submenu-item {{ request()->routeIs('agendas.index') ? 'active' : '' }}"
                   style="padding-left: 3rem !important; font-size: 0.9rem; border-left: 3px solid transparent;
                          {{ request()->routeIs('agendas.index') ? 'border-left-color: #3498db;' : '' }}">
                    <i class="fas fa-list" style="width: 18px !important; font-size: 0.9rem !important;"></i> 
                    <span>Senarai Mesyuarat</span>
                </a>
            </div>
        </div>

        <!-- ===== SURAT PELANTIKAN (DROPDOWN/SUB-MENU) ===== -->
        <div class="nav-item" style="cursor: pointer; flex-direction: column; align-items: stretch; padding: 0;">
            <div onclick="toggleSubmenu(event, 'suratPelantikanSubmenu')" 
                 style="display: flex; align-items: center; padding: 0.75rem 1.5rem; gap: 12px; 
                        color: rgba(255,255,255,0.8);
                        transition: all 0.3s ease; border-radius: 0;">
                <i class="fas fa-file-signature" style="width: 20px;"></i>
                <span style="flex: 1;">Surat Pelantikan</span>
                <i class="fas fa-chevron-down" id="suratPelantikanArrow" 
                   style="font-size: 0.8rem; transition: transform 0.3s; 
                          {{ request()->routeIs('surat-pelantikan.*') || request()->routeIs('jawatankuasas.surat-bulk') ? 'transform: rotate(180deg);' : '' }}">
                </i>
            </div>
            
            <div id="suratPelantikanSubmenu" 
                 style="padding-left: 0; overflow: hidden; transition: all 0.3s ease;
                        {{ request()->routeIs('surat-pelantikan.*') || request()->routeIs('jawatankuasas.surat-bulk') ? 'display: block;' : 'display: none;' }}">
                <a href="{{ route('surat-pelantikan.index') }}" 
                   class="nav-item submenu-item {{ request()->routeIs('surat-pelantikan.index') ? 'active' : '' }}"
                   style="padding-left: 3rem !important; font-size: 0.9rem; border-left: 3px solid transparent;
                          {{ request()->routeIs('surat-pelantikan.index') ? 'border-left-color: #3498db;' : '' }}">
                    <i class="fas fa-list" style="width: 18px !important; font-size: 0.9rem !important;"></i> 
                    <span>Senarai Surat Pelantikan</span>
                </a>
                <a href="{{ route('jawatankuasas.surat-bulk') }}" 
                   class="nav-item submenu-item {{ request()->routeIs('jawatankuasas.surat-bulk') ? 'active' : '' }}"
                   style="padding-left: 3rem !important; font-size: 0.9rem; border-left: 3px solid transparent;
                          {{ request()->routeIs('jawatankuasas.surat-bulk') ? 'border-left-color: #3498db;' : '' }}">
                    <i class="fas fa-users" style="width: 18px !important; font-size: 0.9rem !important;"></i> 
                    <span>Surat Pelantikan (Semua Ahli)</span>
                </a>
                <a href="{{ route('surat-pelantikan.tindakan-pantas') }}" 
                   class="nav-item submenu-item {{ request()->routeIs('surat-pelantikan.tindakan-pantas') ? 'active' : '' }}"
                   style="padding-left: 3rem !important; font-size: 0.9rem; border-left: 3px solid transparent;
                          {{ request()->routeIs('surat-pelantikan.tindakan-pantas') ? 'border-left-color: #3498db;' : '' }}">
                    <i class="fas fa-bolt" style="width: 18px !important; font-size: 0.9rem !important;"></i> 
                    <span>Tindakan Pantas</span>
                </a>
            </div>
        </div>

    <div style="padding: 1rem; border-top: 1px solid rgba(255,255,255,0.1); margin-top: auto; text-align: center; font-size: 0.7rem;">
        <i class="fas fa-shield-alt"></i> FSKTM UTHM<br>
        <small>© {{ date('Y') }} Sistem Penyelaras</small>
    </div>
</aside>

      

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div>
                <button id="sidebarToggle" class="btn btn-link" style="font-size: 1.5rem; color: var(--primary); display: none;">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="page-title">
                    <i class="fas fa-@yield('icon', 'home')"></i> 
                    @yield('heading', 'Dashboard')
                </h4>
            </div>
            
            <!-- User Info -->
            <div class="user-info" style="position: relative;">
                <div class="user-avatar">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <div>
                    <strong>{{ Auth::user()->name ?? 'User' }}</strong><br>
                    <small>{{ ucfirst(Auth::user()->role ?? 'user') }}</small>
                </div>
                <div class="dropdown" style="position: relative;">
                    <button onclick="toggleDropdown()" style="background: none; border: none; cursor: pointer;">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="dropdownMenu" class="dropdown-menu" style="position: absolute; right: 0; top: 100%; margin-top: 5px;">
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item" style="color: var(--danger);">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('show');
            });
        }

        // Show/hide sidebar toggle on mobile
        function checkWidth() {
            if (window.innerWidth <= 768) {
                if (sidebarToggle) {
                    sidebarToggle.style.display = 'block';
                }
            } else {
                if (sidebarToggle) {
                    sidebarToggle.style.display = 'none';
                }
                document.getElementById('sidebar').classList.remove('show');
            }
        }
        
        window.addEventListener('load', checkWidth);
        window.addEventListener('resize', checkWidth);

        // Toggle dropdown
        function toggleDropdown() {
            let menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.dropdown button') && !event.target.matches('.fa-chevron-down')) {
                let dropdowns = document.getElementsByClassName('dropdown-menu');
                for (let i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) {
                        dropdowns[i].classList.remove('show');
                    }
                }
            }
        }

        // Toggle submenu
        function toggleSubmenu(event, submenuId) {
            event.preventDefault();
            
            var submenu = document.getElementById(submenuId);
            var arrow = event.currentTarget.querySelector('.fa-chevron-down');
            
            if (submenu.style.display === 'none' || submenu.style.display === '') {
                submenu.style.display = 'block';
                if (arrow) {
                    arrow.classList.add('rotated');
                }
            } else {
                submenu.style.display = 'none';
                if (arrow) {
                    arrow.classList.remove('rotated');
                }
            }
        }

        // Auto open submenu if active
// Auto open agenda submenu if active
document.addEventListener('DOMContentLoaded', function() {
    // ... existing code for mesyuarat and surat ...
    
    // Check if any agenda submenu item is active
    var agendaItems = document.querySelectorAll('#agendaSubmenu .nav-item');
    var agendaActive = false;
    agendaItems.forEach(function(item) {
        if (item.classList.contains('active')) {
            agendaActive = true;
        }
    });
    if (agendaActive) {
        var submenu = document.getElementById('agendaSubmenu');
        var arrow = document.getElementById('agendaArrow');
        if (submenu) submenu.style.display = 'block';
        if (arrow) arrow.classList.add('rotated');
    }
    
    // Keep agenda submenu open when clicking on submenu items
    document.addEventListener('click', function(e) {
        var target = e.target.closest('.nav-item');
        if (target && target.closest('#agendaSubmenu')) {
            var submenu = document.getElementById('agendaSubmenu');
            var arrow = document.getElementById('agendaArrow');
            if (submenu) submenu.style.display = 'block';
            if (arrow) arrow.classList.add('rotated');
        }
    });
});

        // Keep submenu open when clicking on submenu items
        document.addEventListener('click', function(e) {
            var target = e.target.closest('.nav-item');
            if (target && target.closest('#mesyuaratSubmenu')) {
                var submenu = document.getElementById('mesyuaratSubmenu');
                var arrow = document.getElementById('mesyuaratArrow');
                if (submenu) submenu.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }
            if (target && target.closest('#suratSubmenu')) {
                var submenu = document.getElementById('suratSubmenu');
                var arrow = document.getElementById('suratArrow');
                if (submenu) submenu.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }
        });
    </script>
</body>
</html>