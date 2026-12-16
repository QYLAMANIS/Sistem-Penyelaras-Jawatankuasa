@extends('layouts.app')

@section('title', 'Senarai Agenda - FSKTM UTHM')
@section('heading', 'Pengurusan Agenda')
@section('icon', 'calendar-check')

@section('content')
@if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<!-- Bahagian Tajuk -->
<div class="workload-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3><i class="fas fa-calendar-check"></i> Senarai Agenda</h3>
            <p class="text-muted">Urus agenda mesyuarat FSKTM</p>
        </div>
        <div>
            <a href="{{ route('agendas.create') }}" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                <i class="fas fa-plus"></i> Agenda Baharu
            </a>
        </div>
    </div>
    
    <!-- Bahagian Penapis -->
    <div style="margin-bottom: 20px;">
        <form action="{{ route('agendas.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari tajuk agenda..." value="{{ request('search') }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" style="border-radius: 8px;">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $status)
                        @php
                            $statusLabel = [
                                'draft' => 'Draf',
                                'published' => 'Diterbitkan',
                                'archived' => 'Diarkibkan',
                            ][$status] ?? ucfirst($status);
                        @endphp
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $statusLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="jawatankuasa" class="form-select" style="border-radius: 8px;">
                    <option value="">Semua Jawatankuasa</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="year" class="form-select" style="border-radius: 8px;">
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year', date('Y')) == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 8px; background: #003366;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>
    
    <!-- Bahagian Jadual -->
    <div style="overflow-x: auto;">
        <table class="table table-hover" style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden;">
            <thead style="background: #f8f9fa; border-bottom: 2px solid #003366;">
                <tr>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50; min-width: 120px;">Bil. Mesyuarat / Sesi</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50;">TAJUK AGENDA</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50;">JAWATANKUASA</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50;">TARIKH</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50;">MASA</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50;">TEMPAT</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50;">STATUS</th>
                    <th style="padding: 12px 15px; text-align: center; font-weight: 600; color: #2c3e50;">TINDAKAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agendas as $agenda)
                <tr style="border-bottom: 1px solid #f0f0f0;">
                    <td style="padding: 12px 15px; color: #2c3e50; font-weight: 600;">
                        {{ $agenda->sequence_number }} / {{ $agenda->year }}
                    </td>
                    <td style="padding: 12px 15px;">
                        <div style="font-weight: 600; color: #2c3e50;">{{ $agenda->title }}</div>
                        
                    </td>
                    <td style="padding: 12px 15px;">{{ $agenda->jawatankuasa }}</td>
                    <td style="padding: 12px 15px;">
                        <i class="far fa-calendar-alt" style="color: #003366; margin-right: 5px;"></i>
                        {{ \Carbon\Carbon::parse($agenda->meeting_date)->format('d/m/Y') }}
                    </td>
                    <td style="padding: 12px 15px;">
                        <i class="far fa-clock" style="color: #003366; margin-right: 5px;"></i>
                        {{ \Carbon\Carbon::parse($agenda->meeting_time)->format('h:i A') }}
                    </td>
                    <td style="padding: 12px 15px;">
                        <i class="fas fa-map-marker-alt" style="color: #003366; margin-right: 5px;"></i>
                        {{ Str::limit($agenda->venue, 20) }}
                    </td>
                    <td style="padding: 12px 15px;">
                        @php
                            $status = strtolower($agenda->status);
                            $badgeColor = '#f39c12';
                            $badgeBg = '#fff3cd';
                            if($status == 'selesai') {
                                $badgeColor = '#155724';
                                $badgeBg = '#d4edda';
                            } elseif($status == 'dibatalkan') {
                                $badgeColor = '#721c24';
                                $badgeBg = '#f8d7da';
                            } elseif($status == 'sedang berlangsung') {
                                $badgeColor = '#0c5460';
                                $badgeBg = '#d1ecf1';
                            }
                            // Terjemahan status untuk paparan
                            $statusDisplay = [
                                'draft' => 'Draf',
                                'published' => 'Diterbitkan',
                                'archived' => 'Diarkibkan',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                                'sedang berlangsung' => 'Sedang Berlangsung',
                            ][$status] ?? ucfirst($status);
                        @endphp
                        <span style="background: {{ $badgeBg }}; color: {{ $badgeColor }}; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">
                            {{ $statusDisplay }}
                        </span>
                    </td>
                    <td style="padding: 12px 15px; text-align: center;">
                        <div style="display: flex; justify-content: center; gap: 6px; flex-wrap: wrap;">
                            <a href="{{ route('agendas.show', $agenda) }}" 
                               class="btn btn-sm btn-primary" 
                               style="background: #3498db; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 0.8rem; border: none;">
                                <i class="fas fa-eye"></i> 
                            </a>
                            
                            <a href="{{ route('agendas.edit', $agenda) }}" 
                               class="btn btn-sm btn-warning" 
                               style="background: #f39c12; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 0.8rem; border: none;">
                                <i class="fas fa-edit"></i> 
                            </a>
                            
                           <button onclick="cetakAgenda('{{ route('agendas.print', $agenda) }}')" 
        class="btn btn-sm btn-success" 
        style="background: #27ae60; color: white; padding: 6px 12px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-size: 0.8rem;">
    <i class="fas fa-print"></i> 
</button>
                            
                            <form action="{{ route('agendas.destroy', $agenda) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Anda pasti mahu hapuskan agenda ini?')" 
                                        style="background: #e74c3c; color: white; padding: 6px 12px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-size: 0.8rem;">
                                    <i class="fas fa-trash"></i> 
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 60px 15px; color: #7f8c8d;">
                        <i class="fas fa-calendar-times" style="font-size: 48px; display: block; margin-bottom: 15px; color: #bdc3c7;"></i>
                        Tiada agenda ditemui
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Bahagian Penomboran -->
    <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <small class="text-muted">
            Memaparkan {{ $agendas->firstItem() }} hingga {{ $agendas->lastItem() }} daripada {{ $agendas->total() }} rekod
        </small>
        <div>
            {{ $agendas->links() }}
        </div>
    </div>
</div>

<style>
    .workload-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .workload-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .btn-sm {
        transition: all 0.3s ease;
    }
    
    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    .table tbody tr:hover {
        background-color: #f8faff !important;
    }
    
    .form-control, .form-select {
        border: 1px solid #ddd;
        padding: 10px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #003366;
        box-shadow: 0 0 0 0.2rem rgba(0, 51, 102, 0.1);
    }
    
    /* Gaya Penomboran */
    .pagination {
        margin: 0;
        gap: 5px;
    }
    .page-link {
        border: none;
        color: #6c757d;
        border-radius: 6px !important;
        font-size: 0.85rem;
        padding: 6px 12px;
    }
    .page-item.active .page-link {
        background-color: #003366;
        color: white;
    }
    .page-link:hover {
        background-color: #eef2ff;
        color: #003366;
    }
</style>

<script>
function cetakAgenda(url) {
    var iframe = document.createElement('iframe');
    iframe.style.display = 'none';
    iframe.src = url;
    document.body.appendChild(iframe);

    iframe.onload = function() {
        try {
            iframe.contentWindow.print();
        } catch(e) {
            // Alternatif: buka tetingkap baharu jika iframe tidak menyokong cetakan
            var win = window.open(url, '_blank');
            win.onload = function() {
                win.print();
            };
        }
        // Padam iframe selepas cetakan
        setTimeout(function() {
            iframe.parentNode.removeChild(iframe);
        }, 5000);
    };
}
</script>

@endsection