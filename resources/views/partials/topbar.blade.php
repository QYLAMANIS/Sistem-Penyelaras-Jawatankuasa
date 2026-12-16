<div class="topbar">
    <div class="topbar-left">
        <button class="menu-toggle" id="menuToggle" title="Toggle Sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">
            <h1 id="pageHeading">@yield('heading', 'Papan Pemuka')</h1>
            <span class="page-subtitle">FSKTM - Sistem Penyelaras Jawatankuasa</span>
        </div>
    </div>
    
    <div class="topbar-right">
        <!-- Light/Dark Toggle Component -->
        @include('components.theme-toggle')
        
        <!-- Notification Bell -->
        <button class="icon-btn" title="Notifikasi">
            <i class="fas fa-bell"></i>
            <span class="badge-dot">3</span>
        </button>
        
        <div class="user-profile">
            <div class="avatar">
                <span>{{ Auth::user() ? substr(Auth::user()->name, 0, 2) : 'AD' }}</span>
            </div>
            <div class="user-info">
                <span class="user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                <span class="user-role">{{ Auth::user()->role ?? 'Pentadbir' }}</span>
            </div>
            <button class="dropdown-toggle" onclick="toggleUserDropdown()">
                <i class="fas fa-chevron-down"></i>
            </button>
        </div>
    </div>
</div>

<!-- User Dropdown -->
<div class="user-dropdown" id="userDropdown">
    <a href="#" class="dropdown-item">
        <i class="fas fa-user"></i> Profil
    </a>
    <a href="#" class="dropdown-item">
        <i class="fas fa-cog"></i> Tetapan
    </a>
    <hr class="dropdown-divider">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="dropdown-item text-danger">
            <i class="fas fa-sign-out-alt"></i> Log Keluar
        </button>
    </form>
</div>

<style>
/* ============================================ */
/* TOPBAR STYLES */
/* ============================================ */
.topbar {
    background: #ffffff;
    padding: 12px 30px;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 21, 61, 0.08);
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
    border: 1px solid rgba(0, 21, 61, 0.06);
    transition: all 0.3s ease;
}

/* Left Section */
.topbar-left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.menu-toggle {
    background: none;
    border: none;
    font-size: 20px;
    color: #00153D;
    cursor: pointer;
    padding: 8px 10px;
    border-radius: 10px;
    transition: all 0.3s ease;
    display: none;
}

.menu-toggle:hover {
    background: #f0f4ff;
    color: #284ED7;
}

.page-title h1 {
    font-size: 20px;
    font-weight: 700;
    color: #00153D;
    margin: 0;
    line-height: 1.2;
}

.page-title .page-subtitle {
    font-size: 12px;
    color: #6c7a8a;
    font-weight: 400;
    display: block;
    margin-top: 2px;
}

/* Right Section */
.topbar-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Icon Buttons */
.icon-btn {
    position: relative;
    background: #f5f7fa;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    color: #4a5a6e;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-btn:hover {
    background: #e8edf5;
    color: #284ED7;
    transform: translateY(-2px);
}

.badge-dot {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 8px;
    height: 8px;
    background: #e74c3c;
    border-radius: 50%;
    border: 2px solid #ffffff;
}

/* User Profile */
.user-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 5px 12px 5px 8px;
    background: #f5f7fa;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.user-profile:hover {
    background: #eef2f7;
    border-color: #dce3ed;
}

.avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00153D, #284ED7);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    text-transform: uppercase;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.user-name {
    font-size: 14px;
    font-weight: 600;
    color: #00153D;
}

.user-role {
    font-size: 11px;
    color: #6c7a8a;
}

.dropdown-toggle {
    background: none;
    border: none;
    color: #8a9baa;
    font-size: 12px;
    cursor: pointer;
    padding: 4px;
    transition: all 0.3s ease;
}

.dropdown-toggle:hover {
    color: #284ED7;
}

/* User Dropdown */
.user-dropdown {
    position: fixed;
    top: 80px;
    right: 30px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
    min-width: 220px;
    padding: 8px 0;
    display: none;
    z-index: 1000;
    border: 1px solid rgba(0, 0, 0, 0.06);
    animation: slideDown 0.25s ease;
}

.user-dropdown.show {
    display: block;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px;
    color: #2c3e50;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
    background: none;
    border: none;
    width: 100%;
    cursor: pointer;
    font-family: inherit;
}

.dropdown-item:hover {
    background: #f0f4ff;
    color: #284ED7;
}

.dropdown-item i {
    width: 18px;
    font-size: 14px;
    color: #6c7a8a;
}

.dropdown-item:hover i {
    color: #284ED7;
}

.dropdown-item.text-danger {
    color: #e74c3c;
}

.dropdown-item.text-danger:hover {
    background: #fef0ef;
    color: #c0392b;
}

.dropdown-item.text-danger:hover i {
    color: #c0392b;
}

.dropdown-divider {
    margin: 6px 12px;
    border: none;
    border-top: 1px solid #e8edf5;
}

/* Animations */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 992px) {
    .topbar {
        padding: 12px 20px;
    }
    
    .menu-toggle {
        display: block;
    }
    
    .user-info {
        display: none;
    }
    
    .user-profile {
        padding: 4px;
        gap: 0;
    }
    
    .dropdown-toggle {
        display: none;
    }
    
    .page-title .page-subtitle {
        display: none;
    }
}

@media (max-width: 576px) {
    .topbar {
        padding: 10px 16px;
        border-radius: 12px;
    }
    
    .page-title h1 {
        font-size: 16px;
    }
    
    .icon-btn {
        width: 36px;
        height: 36px;
        font-size: 14px;
    }
    
    .avatar {
        width: 34px;
        height: 34px;
        font-size: 12px;
    }
    
    .user-dropdown {
        right: 16px;
        top: 72px;
        min-width: 190px;
    }
}

/* Dark Mode Support */
.dark .topbar {
    background: #1a2332;
    border-color: rgba(255, 255, 255, 0.06);
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.3);
}

.dark .page-title h1 {
    color: #e8edf5;
}

.dark .page-title .page-subtitle {
    color: #8a9baa;
}

.dark .icon-btn {
    background: #252f3f;
    color: #8a9baa;
}

.dark .icon-btn:hover {
    background: #2e3a4d;
    color: #4a8bf5;
}

.dark .user-profile {
    background: #252f3f;
}

.dark .user-profile:hover {
    background: #2e3a4d;
}

.dark .user-name {
    color: #e8edf5;
}

.dark .user-role {
    color: #8a9baa;
}

.dark .user-dropdown {
    background: #1a2332;
    border-color: rgba(255, 255, 255, 0.06);
}

.dark .dropdown-item {
    color: #c8d0dc;
}

.dark .dropdown-item:hover {
    background: #252f3f;
    color: #4a8bf5;
}

.dark .dropdown-item i {
    color: #8a9baa;
}

.dark .dropdown-divider {
    border-color: rgba(255, 255, 255, 0.06);
}
</style>

<script>
// Toggle user dropdown
function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userDropdown');
    const profile = document.querySelector('.user-profile');
    
    if (dropdown && !dropdown.contains(event.target) && !profile.contains(event.target)) {
        dropdown.classList.remove('show');
    }
});

// Toggle sidebar on mobile
document.getElementById('menuToggle')?.addEventListener('click', function() {
    document.getElementById('sidebar')?.classList.toggle('show');
});
</script>