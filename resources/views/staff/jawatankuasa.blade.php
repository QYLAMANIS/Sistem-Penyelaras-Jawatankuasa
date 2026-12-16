@extends('layouts.staff')

@section('title', 'Jawatankuasa Saya')

@section('content')
<style>
    /* Card Styling yang lebih nipis & kemas */
    .main-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        background: #fff;
    }

    /* Header Table */
    .table thead th {
        background-color: #f8f9fa;
        color: #00153D;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        border-bottom: 2px solid #edf2f7;
        padding: 12px 15px;
    }

    /* Body Table */
    .table tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #edf2f7;
        font-size: 0.9rem;
    }

    /* Badge Peranan yang lebih 'sleek' */
    .role-badge {
        font-size: 0.75rem;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: 600;
        display: inline-block;
    }
    .role-pengerusi { background: #fee2e2; color: #dc2626; }
    .role-setiausaha { background: #fef3c7; color: #d97706; }
    .role-ahli { background: #e0e7ff; color: #4338ca; }

    /* Info Badge Pemberat */
    .weight-info {
        font-weight: 700;
        color: #00153D;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 5px;
    }

    /* Mini Stats di atas */
    .mini-stat-box {
        background: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .mini-stat-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #00153D;
        color: white;
        font-size: 0.9rem;
    }

    /* Status Surat Badge */
    .status-surat {
        font-size: 0.65rem;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: 600;
        display: inline-block;
    }
    .status-draf { background: #fef3c7; color: #d97706; }
    .status-diterbitkan { background: #dbeafe; color: #1d4ed8; }
    .status-ditandatangani { background: #d1fae5; color: #059669; }

    /* Modal Content Styling */
    .modal-surat-content {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
    }
    .modal-surat-content .surat-header {
        border-bottom: 2px solid #00153D;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    .modal-surat-content .surat-body {
        font-size: 14px;
        line-height: 1.8;
    }
    .modal-surat-content .surat-body table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
    }
    .modal-surat-content .surat-body table td {
        padding: 5px 10px;
        border: 1px solid #ddd;
    }
</style>

<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #00153D;">Jawatankuasa Saya</h4>
            <p class="text-muted small mb-0">Senarai penglibatan aktif bagi sesi semasa.</p>
        </div>
        
        <!-- Mini Stats Row -->
        <div class="d-flex gap-3">
            <div class="mini-stat-box">
                <div class="mini-stat-icon"><i class="fas fa-layer-group"></i></div>
                <div>
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Jumlah JK</small>
                    <span class="fw-bold">{{ $jawatankuasas->count() }}</span>
                </div>
            </div>
            <div class="mini-stat-box">
                <div class="mini-stat-icon" style="background: #284ED7;"><i class="fas fa-chart-line"></i></div>
                <div>
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Total Pemberat</small>
                    <span class="fw-bold">{{ $jawatankuasas->sum(fn($jk) => $jk->pivot->pemberat ?? $jk->pemberat) }}</span>
                </div>
            </div>
            <div class="mini-stat-box">
                <div class="mini-stat-icon" style="background: #059669;"><i class="fas fa-file-signature"></i></div>
                <div>
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Surat Pelantikan</small>
                    <span class="fw-bold">{{ isset($suratPelantikan) ? $suratPelantikan->count() : 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" width="60">Bil</th>
                            <th>Nama Jawatankuasa</th>
                            <th class="text-center">Peranan</th>
                            <th class="text-center">Pemberat</th>
                            <th class="text-center">Status Surat</th>
                            <th class="text-end pe-4">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jawatankuasas as $index => $jk)
                      @php
    $surat = isset($suratPelantikan) ? $suratPelantikan->firstWhere('jawatankuasa_id', $jk->id) : null;
    // 🔥 Jika surat wujud tapi status draf, anggap tiada surat
    if ($surat && $surat->status === 'draf') {
        $surat = null;
    }
@endphp
                        <tr>
                            <td class="text-center text-muted fw-500">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold" style="color: #334155;">{{ $jk->nama_jawatankuasa }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Fakulti Sains Komputer & Teknologi Maklumat</div>
                            </td>
                            <td class="text-center">
                                @php
                                    $peranan = $jk->pivot->peranan_dalam_jk ?? 'Ahli';
                                    $class = '';
                                    if(str_contains(strtolower($peranan), 'pengerusi')) $class = 'role-pengerusi';
                                    elseif(str_contains(strtolower($peranan), 'setiausaha')) $class = 'role-setiausaha';
                                    else $class = 'role-ahli';
                                @endphp
                                <span class="role-badge {{ $class }}">
                                    {{ $peranan }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="weight-info">
                                    {{ $jk->pivot->pemberat ?? $jk->pemberat }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($surat)
                                    @php
                                        $statusClass = 'status-' . ($surat->status ?? 'draf');
                                    @endphp
                                    <span class="status-surat {{ $statusClass }}">
                                        <i class="fas fa-circle" style="font-size: 0.4rem; vertical-align: middle;"></i>
                                        {{ ucfirst($surat->status ?? 'Draf') }}
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size: 0.75rem;">
                                        <i class="fas fa-minus"></i> Tiada
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($surat)
                                    <div class="btn-group" role="group">
                                       
                                        <button type="button" class="btn btn-sm btn-outline-success" onclick="printSurat({{ $surat->id }})" style="font-size: 0.75rem; border-radius: 0 6px 6px 0;">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-muted" style="font-size: 0.75rem;">
                                        <i class="fas fa-file me-1"></i> Tiada surat
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="opacity-50">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>Tiada data jawatankuasa untuk anda buat masa ini.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- MODAL VIEW SURAT -->
<!-- ============================================ -->
<div class="modal fade" id="viewSuratModal" tabindex="-1" aria-labelledby="viewSuratModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a5276 0%, #2e86c1 100%); color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title fw-bold" id="viewSuratModalLabel">
                    <i class="fas fa-file-signature me-2"></i> Surat Pelantikan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewSuratModalBody" style="padding: 25px; background: #f8f9fa; max-height: 70vh; overflow-y: auto;">
                <div id="suratLoading" style="text-align: center; padding: 40px;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 40px; color: #1a5276;"></i>
                    <p class="mt-3 text-muted">Memuatkan surat...</p>
                </div>
                <div id="suratContent" style="display: none;"></div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e9ecef;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
                <button type="button" class="btn btn-success" onclick="printSuratFromModal()">
                    <i class="fas fa-print me-1"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- JAVASCRIPT -->
<!-- ============================================ -->
<script>
let currentSuratId = null;

// ========== VIEW SURAT DALAM MODAL ==========
function viewSuratModal(id) {
    currentSuratId = id;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('viewSuratModal'));
    modal.show();
    
    // Show loading
    document.getElementById('suratLoading').style.display = 'block';
    document.getElementById('suratContent').style.display = 'none';
    document.getElementById('suratContent').innerHTML = '';
    
    // Fetch surat content via AJAX
    fetch(`/staff/pelantikan/${id}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html'
        }
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('suratLoading').style.display = 'none';
        document.getElementById('suratContent').style.display = 'block';
        document.getElementById('suratContent').innerHTML = html;
    })
    .catch(error => {
        document.getElementById('suratLoading').style.display = 'none';
        document.getElementById('suratContent').style.display = 'block';
        document.getElementById('suratContent').innerHTML = `
            <div class="text-center text-danger py-4">
                <i class="fas fa-exclamation-circle" style="font-size: 40px;"></i>
                <p class="mt-3">Ralat memuatkan surat. Sila cuba lagi.</p>
                <button class="btn btn-outline-primary btn-sm" onclick="viewSuratModal(${id})">
                    <i class="fas fa-sync me-1"></i> Cuba Semula
                </button>
            </div>
        `;
    });
}

// ========== CETAK SURAT DARI MODAL ==========
function printSuratFromModal() {
    if (currentSuratId) {
        printSurat(currentSuratId);
    }
}

// ========== PRINT SURAT (Tanpa buka tab baru) ==========
function printSurat(id) {
    var iframe = document.createElement('iframe');
    iframe.style.display = 'none';
    iframe.src = `/surat-pelantikan/${id}/print`;
    document.body.appendChild(iframe);
    
    iframe.onload = function() {
        iframe.contentWindow.print();
        setTimeout(function() {
            document.body.removeChild(iframe);
        }, 1000);
    };
}

// ========== ALTERNATIVE: Print terus dari modal content ==========
function printSuratContent() {
    const content = document.getElementById('suratContent');
    if (content) {
        const printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Cetak Surat</title>');
        printWindow.document.write('<link rel="stylesheet" href="{{ asset("css/app.css") }}">');
        printWindow.document.write('</head><body>');
        printWindow.document.write(content.innerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }
}
</script>

@endsection