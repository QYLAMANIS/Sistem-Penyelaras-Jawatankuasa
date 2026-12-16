@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('mesyuarat.index') }}">Senarai Mesyuarat</a></li>
            <li class="breadcrumb-item active" aria-current="page">Butiran Mesyuarat</li>
        </ol>
    </nav>

    <!-- Header & Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">
                <i class="fas fa-file-alt me-2 text-primary"></i> Butiran Mesyuarat
            </h3>
            <p class="text-muted">Maklumat terperinci mengenai mesyuarat yang telah didaftarkan.</p>
        </div>
        <div class="btn-group shadow-sm">
            <a href="{{ route('mesyuarat.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('mesyuarat.edit', $mesyuarat) }}" class="btn btn-warning text-white">
                <i class="fas fa-edit me-1"></i> Kemaskini
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Maklumat Kiri -->
        <div class="col-lg-5 col-md-12 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-top: 4px solid #003366 !important;">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="fas fa-info-circle me-2 text-info"></i>Maklumat Utama</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tbody>
                            <tr class="py-3">
                                <th class="ps-4 bg-light w-40">Tajuk Mesyuarat</th>
                                <td class="ps-4 fw-bold text-primary">{{ $mesyuarat->tajuk }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 bg-light">Kategori / Jenis</th>
                                <td class="ps-4">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-secondary px-3 py-2 rounded-pill">
                                        {{ $mesyuarat->jenis_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-4 bg-light">Tarikh</th>
                                <td class="ps-4"><i class="far fa-calendar-alt me-2 text-muted"></i>{{ $mesyuarat->tarikh->format('d/m/Y') }} ({{ $mesyuarat->tarikh->format('l') }})</td>
                            </tr>
                            <tr>
                                <th class="ps-4 bg-light">Masa</th>
                                <td class="ps-4"><i class="far fa-clock me-2 text-muted"></i>{{ $mesyuarat->masa->format('h:i A') }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 bg-light">Tempat / Lokasi</th>
                                <td class="ps-4"><i class="fas fa-map-marker-alt me-2 text-danger"></i>{{ $mesyuarat->tempat }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 bg-light">Status Semasa</th>
                                <td class="ps-4">
                                    @php
                                        $badgeClass = 'bg-secondary';
                                        if($mesyuarat->status == 'selesai') $badgeClass = 'bg-success';
                                        elseif($mesyuarat->status == 'ditunda') $badgeClass = 'bg-danger';
                                        elseif($mesyuarat->status == 'aktif') $badgeClass = 'bg-warning text-dark';
                                    @endphp
                                    <span class="badge {{ $badgeClass }} px-3 py-2">
                                        <i class="fas fa-circle me-1 small"></i> {{ strtoupper($mesyuarat->status_label) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-4 bg-light">Log Sistem</th>
                                <td class="ps-4 small text-muted">
                                    <div class="mb-1"><strong>Dicipta:</strong> {{ $mesyuarat->created_at->format('d/m/Y H:i') }}</div>
                                    <div><strong>Dikemaskini:</strong> {{ $mesyuarat->updated_at->format('d/m/Y H:i') }}</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-light border-0 py-3">
                    <div class="d-grid">
                        <a href="{{ route('mesyuarat.generate-surat', $mesyuarat) }}" class="btn btn-primary shadow-sm">
                            <i class="fas fa-file-pdf me-2"></i> Jana & Cetak Surat Jemputan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Kanan -->
        <div class="col-lg-7 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-eye me-2"></i> Preview Surat Jemputan
                    </h5>
                    @if($mesyuarat->path_surat)
                    <a href="{{ asset('storage/' . $mesyuarat->path_surat) }}" target="_blank" class="btn btn-sm btn-light">
                        <i class="fas fa-external-link-alt"></i> Paparan Penuh
                    </a>
                    @endif
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4 bg-secondary-subtle">
                    @if($mesyuarat->path_surat)
                        <div class="w-100 shadow-sm border bg-white" style="height: 600px;">
                            <iframe src="{{ asset('storage/' . $mesyuarat->path_surat) }}#toolbar=0" 
                                    style="width:100%; height:100%; border:none;"></iframe>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-pdf fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Surat belum dijana untuk mesyuarat ini.</h5>
                            <p class="small text-muted mb-4">Sila klik butang di bawah untuk menjana surat rasmi.</p>
                            <a href="{{ route('mesyuarat.generate-surat', $mesyuarat) }}" class="btn btn-primary">
                                <i class="fas fa-cog me-2"></i> Jana Surat Sekarang
                            </a>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white text-center py-3">
                    <small class="text-muted italic text-uppercase">Portal Pengurusan Mesyuarat Rasmi Universiti</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .w-40 { width: 40%; }
    .bg-light { background-color: #f8f9fa !important; }
    .table th { font-weight: 600; color: #444; font-size: 0.9rem; }
    .table td { font-size: 0.95rem; }
    .card { border-radius: 10px; }
    .breadcrumb-item a { color: #003366; text-decoration: none; font-weight: 500; }
</style>
@endsection