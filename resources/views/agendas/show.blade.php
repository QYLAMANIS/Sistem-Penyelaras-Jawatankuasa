@extends('layouts.app')

@section('title', 'Butiran Agenda - FSKTM UTHM')
@section('heading', 'Butiran Agenda')
@section('icon', 'calendar-check')

@section('content')
@if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<!-- Header Section -->
<div class="workload-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div>
            <h3 style="color: #003366;"><i class="fas fa-calendar-check" style="color: #003366;"></i> Butiran Agenda</h3>
            <p class="text-muted" style="color: #6c757d;">Maklumat lengkap agenda mesyuarat</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
             <div>
            <a href="{{ route('agendas.index') }}" class="btn btn-secondary" style="background: #6c757d; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="row">
        <!-- Left Column - Info -->
        <div class="col-md-4">
            <div style="background: #f8faff; padding: 20px; border-radius: 12px; border: 1px solid #e8edf5;">
                <!-- Reference No -->
                <div style="text-align: center; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 2px solid #e8edf5;">
                    <div style="font-size: 0.75rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">No. Rujukan</div>
                    <h4 style="color: #003366; font-weight: 700; margin-top: 5px;">{{ $agenda->reference_no ?? 'N/A' }}</h4>
                    
                    @if(($agenda->status ?? 'draft') == 'sah')
                        <span style="background: #d4edda; color: #155724; padding: 4px 16px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                            <i class="fas fa-check-circle"></i> TELAH DISAHKAN
                        </span>
                    @else
                        <span style="background: #fff3cd; color: #856404; padding: 4px 16px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                            <i class="fas fa-clock"></i> DALAM SEMAKAN
                        </span>
                    @endif
                </div>
                
                <!-- Info Items -->
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.7rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Jawatankuasa</div>
                    <div style="font-weight: 600; color: #2c3e50;">{{ $agenda->jawatankuasa ?? 'Umum' }}</div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.7rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Tarikh</div>
                    <div style="font-weight: 600; color: #2c3e50;">
                        <i class="far fa-calendar-alt" style="color: #003366; margin-right: 8px;"></i>
                        {{ isset($agenda->meeting_date) ? \Carbon\Carbon::parse($agenda->meeting_date)->format('d/m/Y') : '-' }}
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.7rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Masa</div>
                    <div style="font-weight: 600; color: #2c3e50;">
                        <i class="far fa-clock" style="color: #003366; margin-right: 8px;"></i>
                        {{ isset($agenda->meeting_time) ? \Carbon\Carbon::parse($agenda->meeting_time)->format('h:i A') : '-' }}
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.7rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Lokasi</div>
                    <div style="font-weight: 600; color: #2c3e50;">
                        <i class="fas fa-map-marker-alt" style="color: #003366; margin-right: 8px;"></i>
                        {{ $agenda->venue ?? 'Bilik Mesyuarat Utama' }}
                    </div>
                </div>
                
                <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e8edf5;">
                    <div style="font-size: 0.7rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Nota / Deskripsi</div>
                    <div style="color: #2c3e50; font-size: 0.9rem; margin-top: 5px;">
                        {{ $agenda->description ?? 'Tiada deskripsi tambahan.' }}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Agenda Items -->
        <div class="col-md-8">
            <div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e8edf5; min-height: 400px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e8edf5;">
                    <h5 style="font-weight: 700; color: #003366; margin: 0;">
                        <i class="fas fa-list" style="margin-right: 10px; color: #003366;"></i> Perkara Agenda
                    </h5>
                    <span style="font-size: 0.8rem; color: #7f8c8d; background: #f0f4ff; padding: 4px 12px; border-radius: 12px;">
                        Tahun {{ $agenda->year ?? date('Y') }}
                    </span>
                </div>
                
                @php
                    $itemsArray = is_array($agenda->items) ? $agenda->items : [];
                @endphp
                
                @forelse($itemsArray as $key => $item)
                <div style="background: #fafcff; padding: 15px 20px; border-radius: 10px; margin-bottom: 12px; border-left: 4px solid #003366; border: 1px solid #e8edf5; transition: all 0.3s ease;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                                <span style="background: #003366; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700;">
                                    {{ is_array($item) ? ($item['item_number'] ?? $key + 1) : $item->item_number }}
                                </span>
                                <h6 style="font-weight: 600; color: #2c3e50; margin: 0;">
                                    {{ is_array($item) ? ($item['title'] ?? 'Tiada Tajuk') : $item->title }}
                                </h6>
                            </div>
                            
                        </div>
                       
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 60px 20px; color: #7f8c8d;">
                    <i class="fas fa-inbox" style="font-size: 48px; display: block; margin-bottom: 15px; color: #d1d9e6;"></i>
                    <h5 style="color: #2c3e50;">Tiada Perkara Agenda</h5>
                    <p style="font-size: 0.9rem;">Belum ada item agenda ditambah untuk mesyuarat ini.</p>
                </div>
                @endforelse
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
        border: 1px solid #e8edf5;
        transition: all 0.3s ease;
    }
    
    .workload-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .btn-secondary {
        transition: all 0.3s ease;
        background: #6c757d;
        color: white;
        border: none;
    }
    
    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .btn-warning {
        transition: all 0.3s ease;
        background: #f39c12;
        color: white;
        border: none;
    }
    
    .btn-warning:hover {
        background: #d68910;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
    }
    
    .btn-success {
        transition: all 0.3s ease;
        background: #27ae60;
        color: white;
        border: none;
    }
    
    .btn-success:hover {
        background: #1e8449;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
    }
    
    /* Hover effect untuk agenda items */
    [style*="background: #fafcff; padding: 15px 20px; border-radius: 10px; margin-bottom: 12px; border-left: 4px solid #003366; border: 1px solid #e8edf5;"]:hover {
        background: #f0f7ff !important;
        transform: translateX(5px);
        border-left-color: #284ED7 !important;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .workload-card {
            padding: 15px;
        }
        .row {
            flex-direction: column;
        }
        .col-md-4, .col-md-8 {
            width: 100%;
        }
        .col-md-4 {
            margin-bottom: 20px;
        }
    }
    
    /* Print Style */
    @media print {
        .btn, .btn-secondary, .btn-warning, .btn-success {
            display: none !important;
        }
        .workload-card {
            box-shadow: none !important;
            border: 1px solid #000 !important;
        }
        body {
            background: white !important;
        }
    }
</style>
@endsection