@extends('layouts.app')

@section('title', 'Senarai Mesyuarat')

@section('content')
<div class="container-fluid py-4">
    
    <!-- Breadcrumbs - Sangat Penting untuk Format Universiti -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Utama</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pengurusan Mesyuarat</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fas fa-university me-2 text-primary"></i> Senarai Mesyuarat
            </h3>
            <p class="text-muted small">Paparan semua rekod mesyuarat rasmi universiti.</p>
        </div>
        <a href="{{ route('mesyuarat.create') }}" class="btn btn-uni shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> Daftar Mesyuarat Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search/Filter Card (Optional - University format usually has this) -->
    <div class="card card-university mb-4">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="text-muted"><i class="fas fa-info-circle me-1"></i> Klik butang ikon pada lajur tindakan untuk menguruskan rekod.</span>
                </div>
                <div class="col-md-4 text-end">
                    <!-- Anda boleh letak search bar ringkas di sini -->
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">BIL</th>
                            <th>MAKLUMAT MESYUARAT</th>
                            <th>KATEGORI</th>
                            <th>TARIKH & MASA</th>
                            <th>LOKASI</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-center">DOKUMEN</th>
                            <th class="text-end pe-4">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mesyuarats as $mesyuarat)
                        <tr>
                            <td class="ps-4 text-muted fw-bold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $mesyuarat->tajuk }}</div>
                                <small class="text-muted">ID: MES-{{ str_pad($mesyuarat->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border border-primary-subtle rounded-pill">
                                    {{ $mesyuarat->jenis_label }}
                                </span>
                            </td>
                            <td>
                                <div class="small fw-bold"><i class="far fa-calendar-alt me-1"></i> {{ $mesyuarat->tarikh->format('d/m/Y') }}</div>
                                <div class="small text-muted"><i class="far fa-clock me-1"></i> {{ $mesyuarat->masa->format('h:i A') }}</div>
                            </td>
                            <td>
                                <div class="small"><i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $mesyuarat->tempat }}</div>
                            </td>
                            <td class="text-center">
                                @php
                                    $statusClass = '';
                                    if($mesyuarat->status == 'selesai') $statusClass = 'status-selesai';
                                    elseif($mesyuarat->status == 'ditunda') $statusClass = 'status-tunda';
                                    else $statusClass = 'status-baru';
                                @endphp
                                <span class="badge-pill-custom {{ $statusClass }}">
                                    {{ strtoupper($mesyuarat->status_label) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($mesyuarat->path_surat)
                                    <a href="{{ asset('storage/' . $mesyuarat->path_surat) }}" target="_blank" class="text-success h5" title="Muat Turun Surat">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                @else
                                    <span class="text-muted small italic">Tiada</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('mesyuarat.show', $mesyuarat) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('mesyuarat.edit', $mesyuarat) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('mesyuarat.generate-surat', $mesyuarat) }}" class="btn btn-sm btn-outline-info" title="Jana Surat">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('{{ $mesyuarat->id }}')" title="Padam">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $mesyuarat->id }}" action="{{ route('mesyuarat.destroy', $mesyuarat) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                                <p class="mb-0">Tiada rekod mesyuarat ditemui dalam pangkalan data.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($mesyuarats->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $mesyuarats->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Adakah anda pasti untuk memadam rekod mesyuarat ini?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection