<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Staff Dashboard - FSKTM UTHM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            /* Tema Warna */
            --sidebar-bg: #00153D;      /* Biru Gelap Navy */
            --primary-blue: #284ED7;    /* Biru Terang Active */
            --body-bg: #f4f7fe;
            --text-light: #ffffff;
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
            cursor: pointer;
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
            box-shadow: 0 4px 10px rgba(40, 78, 215, 0.3);
        }

        .submenu-item {
            padding-left: 3.5rem !important;
            font-size: 0.85rem !important;
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
        }

        .submenu-item i {
            width: 18px !important;
            font-size: 0.9rem !important;
        }

        .submenu-item.active {
            background: var(--primary-blue);
            color: white;
            margin: 0 10px;
            border-radius: 8px;
        }

        .submenu-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Top Navbar */
        .top-navbar {
            background: #ffffff;
            padding: 0.8rem 1.5rem;
            color: #00153D;
            margin: 20px 25px 25px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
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

        .sidebar-footer {
            padding: 2rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* Rotate arrow for submenu */
        .fa-chevron-down.rotated {
            transform: rotate(180deg);
            transition: transform 0.3s;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .top-navbar { margin: 15px; }
            .sidebar.show { transform: translateX(0); }
        }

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
    <!-- Sidebar Staff -->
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
            <!-- Dashboard -->
            <a href="{{ route('staff.dashboard') }}" class="nav-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>

            <!-- Profil -->
            <a href="{{ route('staff.profile') }}" class="nav-item {{ request()->routeIs('staff.profile') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> <span>Profil</span>
            </a>

            <!-- JAWATANKUASA (dengan submenu) -->
            <a href="#" class="nav-item {{ request()->routeIs('staff.jawatankuasa.*') ? 'active' : '' }}" onclick="toggleSubmenu(event, 'jawatankuasaSub')">
                <i class="fas fa-users-cog"></i> <span>Jawatankuasa</span>
                <i class="fas fa-chevron-down" style="margin-left: auto; transition: transform 0.3s;" id="jawatankuasaArrow"></i>
            </a>
            <div id="jawatankuasaSub" style="padding-left: 0; display: none; overflow: hidden; transition: all 0.3s ease;">
                <a href="{{ route('staff.jawatankuasa') }}" class="nav-item submenu-item {{ request()->routeIs('staff.jawatankuasa') ? 'active' : '' }}">
                    <i class="fas fa-list"></i> <span>Senarai Jawatankuasa</span>
                </a>
               
            </div

            <!-- AGENDA (dengan submenu) - BARU -->
            <a href="#" class="nav-item {{ request()->routeIs('staff.agendas.*') ? 'active' : '' }}" onclick="toggleSubmenu(event, 'staffAgendaSub')">
                <i class="fas fa-calendar-check"></i> <span>Agenda</span>
                <i class="fas fa-chevron-down" style="margin-left: auto; transition: transform 0.3s;" id="staffAgendaArrow"></i>
            </a>
            <div id="staffAgendaSub" style="padding-left: 0; display: none; overflow: hidden; transition: all 0.3s ease;">
                <a href="{{ route('staff.agendas.index') }}" class="nav-item submenu-item {{ request()->routeIs('staff.agendas.index') ? 'active' : '' }}">
                    <i class="fas fa-list"></i> <span>Senarai Agenda</span>
                </a>
            </div>
        </div>

        <div class="sidebar-footer">
            <p style="font-size: 0.65rem; color: rgba(255,255,255,0.4);">
                <i class="fas fa-shield-alt"></i> FSKTM, UTHM. <br>
                © {{ date('Y') }} Hak Cipta Terpelihara.
            </p>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="top-navbar">
            <div class="page-title-area">
                <div class="page-icon">
                    <i class="fas fa-@yield('icon', 'th-large')"></i>
                </div>
                <h4>@yield('heading', 'Papan Pemuka')</h4>
            </div>
            
            <div class="user-info-container">
                <div class="d-none d-md-block" style="text-align: right; line-height: 1.2;">
                    <span style="font-size: 0.85rem; font-weight: 700; color: #00153D;">{{ Auth::user()->name ?? 'Staff Name' }}</span><br>
                    <small style="font-size: 0.7rem; color: #6c757d;">{{ Auth::user()->role ?? 'Staff' }}</small>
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
    <script>
        // Toggle submenu function
        function toggleSubmenu(event, submenuId) {
            event.preventDefault();
            
            var submenu = document.getElementById(submenuId);
            var arrow = event.currentTarget.querySelector('.fa-chevron-down');
            
            if (submenu.style.display === 'none' || submenu.style.display === '') {
                submenu.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            } else {
                submenu.style.display = 'none';
                if (arrow) arrow.classList.remove('rotated');
            }
        }

        // Auto open submenu if any child is active
        document.addEventListener('DOMContentLoaded', function() {
            // Auto open Jawatankuasa submenu
            var jawatankuasaItems = document.querySelectorAll('#jawatankuasaSub .nav-item');
            var jawatankuasaActive = false;
            jawatankuasaItems.forEach(function(item) {
                if (item.classList.contains('active')) {
                    jawatankuasaActive = true;
                }
            });
            if (jawatankuasaActive) {
                var sub = document.getElementById('jawatankuasaSub');
                var arrow = document.getElementById('jawatankuasaArrow');
                if (sub) sub.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }

            // Auto open Mesyuarat submenu
            var mesyuaratItems = document.querySelectorAll('#staffMesyuaratSub .nav-item');
            var mesyuaratActive = false;
            mesyuaratItems.forEach(function(item) {
                if (item.classList.contains('active')) {
                    mesyuaratActive = true;
                }
            });
            if (mesyuaratActive) {
                var sub = document.getElementById('staffMesyuaratSub');
                var arrow = document.getElementById('staffMesyuaratArrow');
                if (sub) sub.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }

            // Auto open Agenda submenu
            var agendaItems = document.querySelectorAll('#staffAgendaSub .nav-item');
            var agendaActive = false;
            agendaItems.forEach(function(item) {
                if (item.classList.contains('active')) {
                    agendaActive = true;
                }
            });
            if (agendaActive) {
                var sub = document.getElementById('staffAgendaSub');
                var arrow = document.getElementById('staffAgendaArrow');
                if (sub) sub.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }
        });

        // Keep submenu open when clicking on submenu items
        document.addEventListener('click', function(e) {
            var target = e.target.closest('.nav-item');
            if (target && target.closest('#jawatankuasaSub')) {
                var sub = document.getElementById('jawatankuasaSub');
                var arrow = document.getElementById('jawatankuasaArrow');
                if (sub) sub.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }
            if (target && target.closest('#staffMesyuaratSub')) {
                var sub = document.getElementById('staffMesyuaratSub');
                var arrow = document.getElementById('staffMesyuaratArrow');
                if (sub) sub.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }
            if (target && target.closest('#staffAgendaSub')) {
                var sub = document.getElementById('staffAgendaSub');
                var arrow = document.getElementById('staffAgendaArrow');
                if (sub) sub.style.display = 'block';
                if (arrow) arrow.classList.add('rotated');
            }
        });
    </script>
</body>
</html>