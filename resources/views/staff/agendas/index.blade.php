@extends('layouts.staff')

@section('title', 'Senarai Agenda - Staff')
@section('heading', 'Senarai Agenda')
@section('icon', 'calendar-check')

@section('content')
<div class="container-fluid">
    @if(isset($message))
        <div class="alert alert-warning" style="background: #fff3cd; color: #856404; padding: 20px; border-radius: 8px;">
            <i class="fas fa-info-circle"></i> {{ $message }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header Section -->
    <div class="workload-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h3><i class="fas fa-calendar-check"></i> Senarai Agenda</h3>
                <p class="text-muted">Agenda mesyuarat untuk jawatankuasa anda</p>
            </div>
        </div>
        
        <!-- Table Section -->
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
                            <small style="color: #7f8c8d; font-size: 0.8rem;">Ruj: {{ $agenda->reference_no }}</small>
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
                            @endphp
                            <span style="background: {{ $badgeBg }}; color: {{ $badgeColor }}; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">
                                {{ $status == 'draft' ? 'Akan Datang' : ucfirst($status) }}
                            </span>
                        </td>
                        <td style="padding: 12px 15px; text-align: center;">
<a href="{{ route('staff.agendas.print', $agenda->id) }}" 
   target="_blank"
   class="btn btn-sm btn-success" 
   style="background: #27ae60; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 0.8rem; border: none;">
    <i class="fas fa-file-pdf"></i> PDF
</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 60px 15px; color: #7f8c8d;">
                            <i class="fas fa-calendar-times" style="font-size: 48px; display: block; margin-bottom: 15px; color: #bdc3c7;"></i>
                            Tiada agenda ditemui untuk jawatankuasa anda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <small class="text-muted">
                Memaparkan {{ $agendas->firstItem() ?? 0 }} hingga {{ $agendas->lastItem() ?? 0 }} daripada {{ $agendas->total() ?? 0 }} rekod
            </small>
            <div>
                {{ $agendas->links() }}
            </div>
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
    
    /* Pagination Style */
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
@endsection