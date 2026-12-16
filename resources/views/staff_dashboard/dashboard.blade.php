@extends('layouts.staff')

@section('title', 'Staff Dashboard')

@section('content')
<div class="container-fluid py-2">
    
    <!-- Banner Ucapan -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #00153D 0%, #284ED7 100%); color: white;">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-9">
                            <h3 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-university me-1"></i> 
                                {{ $staff->department->nama_department ?? 'Fakulti Sains Komputer & Teknologi Maklumat' }}
                            </p>
                        </div>
                        <div class="col-md-3 text-end d-none d-md-block">
                            <button class="btn btn-light btn-sm fw-bold px-3" style="border-radius: 8px; color: #00153D;">
                                <i class="fas fa-calendar-alt me-1"></i> Sesi 2024/2025
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkas -->
    <div class="row g-3 mb-4">
        <!-- Kotak 1 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="p-3 rounded-circle me-3" style="background: rgba(40, 78, 215, 0.1); color: #284ED7; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-layer-group fa-lg"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Jumlah Jawatankuasa</small>
                        <h3 class="fw-bold mb-0 text-dark">{{ $jawatankuasas->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kotak 2 (Beban Kerja) -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center p-4">
                    @php
                        $count = $jawatankuasas->count();
                        $color = $count > 5 ? '#dc3545' : ($count > 3 ? '#f59e0b' : '#10b981');
                        $bg = $count > 5 ? '#fef2f2' : ($count > 3 ? '#fffbeb' : '#f0fdf4');
                        $status = $count > 5 ? 'Tinggi' : ($count > 3 ? 'Sederhana' : 'Normal');
                    @endphp
                    <div class="p-3 rounded-circle me-3" style="background: {{ $bg }}; color: {{ $color }}; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-gauge-high fa-lg"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Status Beban Kerja</small>
                        <h4 class="fw-bold mb-0" style="color: {{ $color }};">{{ $status }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kotak 3 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="p-3 rounded-circle me-3" style="background: #f1f5f9; color: #00153D; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-chart-pie fa-lg"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Jumlah Pemberat</small>
                        <h3 class="fw-bold mb-0 text-dark">{{ $jawatankuasas->sum(fn($jk) => $jk->pivot->pemberat ?? $jk->pemberat) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Senarai Jawatankuasa -->
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.1rem;">
                        <i class="fas fa-list-ul me-2 text-primary"></i> Penglibatan Jawatankuasa Terkini
                    </h5>
                    <a href="{{ route('staff.jawatankuasa') }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill fw-bold" style="font-size: 0.75rem;">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background-color: #f8fafc; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">
                                <tr>
                                    <th class="text-center px-4 py-3" style="width: 60px;">Bil</th> <!-- TAMBAH BIL -->
                                    <th class="px-4 py-3">Nama Jawatankuasa</th>
                                    <th class="text-center py-3">Peranan</th>
                                    <th class="text-center py-3">Pemberat</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.9rem;">
                                @forelse(($jawatankuasas ?? collect())->take(5) as $index => $jk)
                                <tr>
                                    <td class="text-center px-4 fw-bold text-muted">{{ $index + 1 }}</td> <!-- TUNJUK NOMBOR -->
                                    <td class="px-4">
                                        <div class="fw-bold text-dark">{{ $jk->nama_jawatankuasa ?? 'N/A' }}</div>
                                        <small class="text-muted">FSKTM, UTHM</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge px-3 py-2 rounded-pill fw-500" style="background: rgba(40, 78, 215, 0.08); color: #284ED7; font-size: 0.75rem;">
                                            {{ $jk->pivot->peranan_dalam_jk ?? 'Ahli' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-bold text-dark">{{ $jk->pivot->pemberat ?? $jk->pemberat ?? '0' }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <img src="https://illustrations.popsy.co/blue/no-data-found.svg" alt="No data" style="width: 120px; opacity: 0.5;">
                                        <p class="mt-3 mb-0">Tiada rekod jawatankuasa untuk sesi ini.</p>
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
    .card { transition: all 0.3s ease; }
    .card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    body { color: #334155; }
</style>
@endsection