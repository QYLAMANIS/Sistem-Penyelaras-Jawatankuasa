@extends('layouts.staff')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        background: #fff;
        overflow: hidden;
    }
    .profile-header-bg {
        background: linear-gradient(135deg, #00153D 0%, #284ED7 100%);
        height: 120px;
    }
    .profile-avatar-container {
        margin-top: -60px;
        text-align: center;
        margin-bottom: 20px;
    }
    .profile-avatar-main {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #ffffff;
        color: #00153D;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: bold;
        margin: 0 auto;
        border: 5px solid #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .info-label {
        font-size: 0.8rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .info-value {
        font-size: 1rem;
        color: #2d3436;
        font-weight: 500;
        margin-bottom: 20px;
    }
    .section-title {
        border-left: 4px solid #284ED7;
        padding-left: 15px;
        margin-bottom: 25px;
        font-weight: 700;
        color: #00153D;
    }
    .badge-role {
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: 500;
        background: rgba(40, 78, 215, 0.1);
        color: #284ED7;
    }
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="profile-card mb-4">
                <!-- Header Background -->
                <div class="profile-header-bg"></div>
                
                <!-- Avatar Section -->
                <div class="profile-avatar-container">
                    <div class="profile-avatar-main">
                        {{ substr($staff->nama_staff ?? $user->name, 0, 1) }}
                    </div>
                    <h3 class="mt-3 mb-1 fw-bold">{{ $staff->nama_staff ?? $user->name }}</h3>
                    <span class="badge-role">{{ $user->role }}</span>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="row">
                        <!-- Seksyen Maklumat Peribadi -->
                        <div class="col-md-6 border-end">
                            <h5 class="section-title"><i class="fas fa-user-circle me-2"></i> Maklumat Peribadi</h5>
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="info-label">Nama Penuh</div>
                                    <div class="info-value">{{ $staff->nama_staff ?? $user->name }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="info-label">Alamat Emel</div>
                                    <div class="info-value">{{ $user->email }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="info-label">ID Staff</div>
                                    <div class="info-value text-primary fw-bold">{{ $staff->staff_id ?? '-' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Seksyen Maklumat Kerjaya -->
                        <div class="col-md-6 ps-md-5">
                            <h5 class="section-title"><i class="fas fa-briefcase me-2"></i> Maklumat Kerjaya</h5>
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="info-label">Jawatan</div>
                                    <div class="info-value">{{ $staff->jawatan ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="info-label">Jabatan / Fakulti</div>
                                    <div class="info-value">{{ $staff->department->nama_department ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="info-label">Status Akaun</div>
                                    <div class="info-value">
                                        <span class="text-success"><i class="fas fa-check-circle"></i> Aktif</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Card (Opsional) -->
                <div class="card-footer bg-light border-0 p-3 text-center">
                    <small class="text-muted">Maklumat ini diselaraskan dengan pangkalan data FSKTM, UTHM.</small>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection