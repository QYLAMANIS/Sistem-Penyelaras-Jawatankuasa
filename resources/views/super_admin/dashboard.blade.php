@extends('layouts.super_admin')

@section('title', 'Dashboard Super Admin')
@section('heading', 'Dashboard')
@section('icon', 'th-large')

@section('content')
<div class="container-fluid py-4">
    
    <!-- Bahagian Ucapan Selamat Datang -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px; background: linear-gradient(135deg, #00153D 0%, #284ED7 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="me-4 d-none d-md-block">
                        
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h2>
                        <p class="mb-0 opacity-75">Anda log masuk sebagai Pentadbir Sistem (Super Admin). Berikut adalah ringkasan sistem hari ini.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📊 REAL DATA - Kad Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary-subtle p-3 rounded-3 me-3">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1">JUMLAH PENGGUNA</h6>
                        <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-danger-subtle p-3 rounded-3 me-3">
                        <i class="fas fa-crown fa-2x text-danger"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1">SUPER ADMIN</h6>
                        <h3 class="fw-bold mb-0">{{ $totalSuperAdmins }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning-subtle p-3 rounded-3 me-3">
                        <i class="fas fa-user-shield fa-2x text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1">PENTADBIR (ADMIN)</h6>
                        <h3 class="fw-bold mb-0">{{ $totalAdmins }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-subtle p-3 rounded-3 me-3">
                        <i class="fas fa-user-check fa-2x text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1">PENGGUNA AKTIF</h6>
                        <h3 class="fw-bold mb-0">{{ $activeUsers }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Bahagian Quick Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0"><i class="fas fa-bolt me-2 text-warning"></i> Tindakan Segera</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('super.users.create') }}" class="btn btn-primary py-2 text-start" style="background: #284ED7; border-radius: 10px;">
                            <i class="fas fa-user-plus me-2"></i> Tambah Pengguna Baru
                        </a>
                        <a href="{{ route('super.users') }}" class="btn btn-outline-dark py-2 text-start" style="border-radius: 10px;">
                            <i class="fas fa-users-cog me-2"></i> Urus Senarai Pengguna
                        </a>
                        <a href="{{ route('super.users.import') }}" class="btn btn-outline-success py-2 text-start" style="border-radius: 10px;">
                            <i class="fas fa-file-excel me-2"></i> Import Pengguna
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 📋 REAL DATA - Pendaftaran Terkini -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-history me-2 text-primary"></i> Pendaftaran Terkini</h6>
                    <a href="{{ route('super.users') }}" class="btn btn-link btn-sm text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr style="font-size: 0.75rem;">
                                    <th class="border-0 px-4">PENGGUNA</th>
                                    <th class="border-0 text-center">ROLE</th>
                                    <th class="border-0 text-end px-4">TARIKH</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.85rem;">
                                @forelse($recentUsers as $user)
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-bold">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </td>
                                    <td class="text-center">
                                        @if($user->role == 'super_admin')
                                            <span class="badge bg-danger rounded-pill">Super Admin</span>
                                        @elseif($user->role == 'admin')
                                            <span class="badge bg-warning text-dark rounded-pill">Admin</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill">Staff</span>
                                        @endif
                                    </td>
                                    <td class="text-end px-4 text-muted">
                                        {{ $user->created_at ? $user->created_at->diffForHumans() : '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                                        Tiada pengguna berdaftar.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tambahan warna background lembut untuk stat cards */
    .bg-primary-subtle { background-color: #eef2ff !important; }
    .bg-warning-subtle { background-color: #fff9db !important; }
    .bg-success-subtle { background-color: #ebfbee !important; }
    .bg-danger-subtle { background-color: #fde8e8 !important; }
    .text-primary { color: #284ED7 !important; }
</style>
@endsection