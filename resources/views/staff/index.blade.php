@extends('layouts.app')

@section('title', 'Senarai Staff - FSKTM UTHM')
@section('heading', 'Pengurusan Staff')
@section('icon', 'users')

@section('content')
@php use Illuminate\Support\Facades\DB; @endphp
@if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<!-- Staff Grid View - Card Style -->
<div class="workload-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
        <div>
            <h3 style="margin: 0;"><i class="fas fa-users"></i> Senarai Staff</h3>
            <p class="text-muted" style="margin: 5px 0 0 0;">Urus maklumat staff dan penempatan jawatan</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('staff.import') }}" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none;">
                <i class="fas fa-file-excel"></i> Import Excel
            </a>
            <a href="{{ route('staff.create') }}" class="btn btn-primary-custom" style="background: #3498db; color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none;">
                <i class="fas fa-plus"></i> Tambah Staff
            </a>
        </div>
    </div>

    <!-- Filter Badge for Department -->
    @if(request()->input('department_id') && isset($departmentName))
    <div style="background: #e8f4fd; border-left: 4px solid #3498db; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <i class="" style="color: #3498db;"></i>
            <span style="font-weight: 500;"></span>
            <strong style="color: #2c3e50; margin-left: 8px;">{{ $departmentName }}</strong>
            <span class="badge" style="background: #3498db; color: white; padding: 2px 8px; border-radius: 20px; margin-left: 8px;">{{ $staff->total() }} staff</span>
        </div>
        <a href="{{ route('staff.index') }}" style="background: none; border: none; color: #e74c3c; cursor: pointer; text-decoration: none;">
            <i class="fas fa-times-circle"></i> Clear filter
        </a>
    </div>
    @endif

    <!-- Search Bar -->
    <div style="margin-bottom: 25px;">
        <form method="GET" action="{{ route('staff.index') }}" id="searchForm">
            <div style="position: relative;">
                <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #95a5a6;"></i>
                <input type="text" name="search" id="searchStaff" class="form-control" 
                       placeholder="Cari staff by nama, staff ID atau email..." 
                       value="{{ request()->input('search') }}"
                       style="padding: 12px 15px 12px 45px; border-radius: 12px; border: 1px solid #e0e0e0; width: 100%;">
                @if(request()->input('search') || request()->input('department_id'))
                <a href="{{ route('staff.index') }}" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #e74c3c; text-decoration: none;">
                    <i class="fas fa-times-circle"></i>
                </a>
                @endif
            </div>
            @if(request()->input('department_id'))
            <input type="hidden" name="department_id" value="{{ request()->input('department_id') }}">
            @endif
        </form>
    </div>

    <!-- Search Result Info -->
    @if(request()->input('search'))
    <div style="background: #e8f4fd; border-left: 4px solid #3498db; padding: 10px 15px; border-radius: 10px; margin-bottom: 20px;">
        <i class="fas fa-search"></i> 
         <strong>"{{ request()->input('search') }}"</strong>
        <span class="badge" style="background: #3498db; color: white; margin-left: 10px;">{{ $staff->total() }} dijumpai</span>
    </div>
    @endif

    <!-- Staff Cards Grid -->
    <div class="row" id="staffGrid">
        @forelse($staff as $s)
@php
    $totalWeight = DB::table('jawatankuasa_staff')->where('staff_id', $s->id)->sum('pemberat');
    $maxWeight = 100;  // MAX 100
    $isOverweight = $totalWeight > $maxWeight;
    $weightPercent = min(($totalWeight / $maxWeight) * 100, 100);
    
    // Color categories based on percentage of max weight
    $percentage = ($totalWeight / $maxWeight) * 100;
    
    if ($isOverweight) {
        $weightColor = '#e74c3c';  // Merah - Overload
        $textColor = '#e74c3c';
        $statusLabel = 'OVERLOAD!';
    } elseif ($percentage >= 80) {
        $weightColor = '#e67e22';  // Oren gelap - Critical
        $textColor = '#e67e22';
        $statusLabel = 'Kritikal';
    } elseif ($percentage >= 60) {
        $weightColor = '#f39c12';  // Oren - High
        $textColor = '#f39c12';
        $statusLabel = 'Tinggi';
    } elseif ($percentage >= 40) {
        $weightColor = '#27ae60';  // Hijau - Medium
        $textColor = '#27ae60';
        $statusLabel = 'Sederhana';
    } elseif ($percentage >= 1) {
        $weightColor = '#2ecc71';  // Hijau muda - Low
        $textColor = '#2ecc71';
        $statusLabel = 'Rendah';
    } else {
        $weightColor = '#95a5a6';  // Kelabu - No load
        $textColor = '#95a5a6';
        $statusLabel = 'Tiada Beban';
    }
@endphp
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4 staff-col">
            <div class="staff-card-inner" style="background: white; border-radius: 16px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: all 0.3s; height: 100%; display: flex; flex-direction: column;">
                
                @if($isOverweight)
                <div style="background: #e74c3c; color: white; padding: 4px 10px; border-radius: 20px; font-size: 11px; margin-bottom: 10px; display: inline-block; align-self: flex-start;">
                    <i class="fas fa-exclamation-triangle"></i> OVERLOAD! Melebihi Had ({{ $maxWeight }})
                </div>
                @endif
                
                <!-- Avatar & Name - FULL NAME tanpa potong -->
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="width: 60px; height: 60px; background: {{ $isOverweight ? 'linear-gradient(135deg, #e74c3c, #c0392b)' : 'linear-gradient(135deg, #3498db, #2c3e50)' }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: bold;">
                        {{ strtoupper(substr($s->nama_staff, 0, 1)) }}
                    </div>
                    <div style="flex: 1;">
                        <!-- Nama penuh tanpa limit -->
                        <h5 style="margin: 0; font-weight: 600; font-size: 1rem; word-wrap: break-word;">{{ $s->nama_staff }}</h5>
                        <small class="text-muted">{{ $s->staff_id }}</small>
                    </div>
                </div>

                <!-- Jumlah Pemberat -->
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <small>Jumlah Beban</small>
                        <small>
                            <strong style="color: {{ $textColor }}; {{ $isOverweight ? 'font-weight: bold;' : '' }}">
                                {{ $totalWeight }} 
                            </strong>
                            <strong>/ {{ $maxWeight }}</strong>
                            @if($isOverweight)
                                <span style="color: #e74c3c; margin-left: 5px;">
                                    <i class="fas fa-exclamation-circle"></i> (+{{ $totalWeight - $maxWeight }})
                                </span>
                            @endif
                        </small>
                    </div>
                    <div style="background: #ecf0f1; border-radius: 10px; overflow: hidden;">
                        <div style="background: {{ $weightColor }}; width: {{ min($weightPercent, 100) }}%; height: 8px; transition: width 0.3s;"></div>
                    </div>
                    @if($isOverweight)
                    <div style="margin-top: 5px;">
                        <small style="color: #e74c3c; font-size: 10px;">
                            <i class="fas fa-exclamation-triangle"></i> Beban kerja melebihi had {{ $maxWeight }}!
                        </small>
                    </div>
                    @endif
                </div>
                
                <!-- Details - FULL tanpa potong, dengan word-wrap -->
                <div style="margin-bottom: 15px; flex: 1;">
                    <!-- Email - full tanpa potong -->
                    <div style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 10px;">
                        <i class="fas fa-envelope" style="color: #3498db; width: 18px; font-size: 0.8rem; margin-top: 2px;"></i>
                        <span style="font-size: 0.8rem; word-wrap: break-word; word-break: break-all; flex: 1;">{{ $s->email }}</span>
                    </div>
                    
                    <!-- Jawatan - full tanpa potong -->
                    <div style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 10px;">
                        <i class="fas fa-briefcase" style="color: #f39c12; width: 18px; font-size: 0.8rem; margin-top: 2px;"></i>
                        <span style="font-size: 0.8rem; word-wrap: break-word; flex: 1;">{{ $s->jawatan }}</span>
                    </div>
                    
                    <!-- Department - full tanpa potong -->
                    <div style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 10px;">
                        <i class="fas fa-building" style="color: #27ae60; width: 18px; font-size: 0.8rem; margin-top: 2px;"></i>
                        <span style="font-size: 0.8rem; word-wrap: break-word; flex: 1;">{{ $s->department->nama_department ?? '-' }}</span>
                    </div>
                    
                    <!-- No Telefon -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-phone" style="color: #9b59b6; width: 18px; font-size: 0.8rem;"></i>
                        <span style="font-size: 0.8rem;">{{ $s->no_telefon ?? '-' }}</span>
                    </div>
                </div>
                
                <!-- Actions -->
<div style="display: flex; gap: 8px; margin-top: auto; justify-content: center; align-items: center;">
    <a href="{{ route('staff.edit', $s->id) }}" class="btn btn-sm btn-warning" style="background: #f39c12; color: white; padding: 8px 12px; border-radius: 8px; text-decoration: none; flex: 1; text-align: center; font-size: 0.8rem; display: flex; justify-content: center; align-items: center; gap: 5px;">
        <i class="fas fa-edit"></i> Edit
    </a>
    <form action="{{ route('staff.destroy', $s->id) }}" method="POST" style="flex: 1; display: flex; justify-content: center;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" style="background: #e74c3c; color: white; padding: 8px 12px; border-radius: 8px; border: none; width: 100%; cursor: pointer; font-size: 0.8rem; display: flex; justify-content: center; align-items: center; gap: 5px;" onclick="return confirm('Confirm delete?')">
            <i class="fas fa-trash"></i> Hapus
        </button>
    </form>
</div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div style="text-align: center; padding: 60px; background: #f8f9fa; border-radius: 16px;">
                <i class="fas fa-user-slash" style="font-size: 48px; color: #bdc3c7;"></i>
                <h4 style="margin-top: 15px;">Tiada staff dijumpai</h4>
                @if(request()->input('search'))
                    <p class="text-muted">Tiada staff dengan nama "{{ request()->input('search') }}"</p>
                @elseif(request()->input('department_id'))
                    <p class="text-muted">Tiada staff dalam jabatan ini</p>
                @else
                    <p class="text-muted">Belum ada staff direkodkan</p>
                @endif
                <a href="{{ route('staff.create') }}" class="btn btn-primary" style="margin-top: 10px; background: #27ae60;">
                    <i class="fas fa-plus"></i> Tambah Staff
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($staff->hasPages())
    <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 16px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="color: #7f8c8d; font-size: 0.85rem;">
                <i class="fas fa-list"></i> Showing 
                <strong style="color: #3498db;">{{ $staff->firstItem() }}</strong> to 
                <strong style="color: #3498db;">{{ $staff->lastItem() }}</strong> of 
                <strong style="color: #2c3e50;">{{ $staff->total() }}</strong> results
            </div>
            
            <div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center;">
                {{-- Previous Button --}}
                @if($staff->onFirstPage())
                    <span style="padding: 8px 14px; background: #ecf0f1; border-radius: 10px; color: #bdc3c7; cursor: not-allowed;">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $staff->previousPageUrl() }}" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #3498db; text-decoration: none; transition: all 0.3s;">
                        <i class="fas fa-chevron-left"></i> Prev
                    </a>
                @endif
                
                {{-- Page Numbers --}}
                @php
                    $currentPage = $staff->currentPage();
                    $lastPage = $staff->lastPage();
                    $start = max(1, $currentPage - 2);
                    $end = min($lastPage, $currentPage + 2);
                    
                    if($start > 1) {
                        echo '<a href="'.$staff->url(1).'" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #2c3e50; text-decoration: none;">1</a>';
                        if($start > 2) {
                            echo '<span style="padding: 8px 14px; color: #95a5a6;">...</span>';
                        }
                    }
                @endphp
                
                @for($i = $start; $i <= $end; $i++)
                    @if($i == $currentPage)
                        <span style="padding: 8px 16px; background: linear-gradient(135deg, #3498db, #2c3e50); border-radius: 10px; color: white; font-weight: bold;">
                            {{ $i }}
                        </span>
                    @else
                        <a href="{{ $staff->url($i) }}" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #2c3e50; text-decoration: none; transition: all 0.3s;">
                            {{ $i }}
                        </a>
                    @endif
                @endfor
                
                @php
                    if($end < $lastPage) {
                        if($end < $lastPage - 1) {
                            echo '<span style="padding: 8px 14px; color: #95a5a6;">...</span>';
                        }
                        echo '<a href="'.$staff->url($lastPage).'" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #2c3e50; text-decoration: none;">'.$lastPage.'</a>';
                    }
                @endphp
                
                {{-- Next Button --}}
                @if($staff->hasMorePages())
                    <a href="{{ $staff->nextPageUrl() }}" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #3498db; text-decoration: none; transition: all 0.3s;">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <span style="padding: 8px 14px; background: #ecf0f1; border-radius: 10px; color: #bdc3c7; cursor: not-allowed;">
                        Next <i class="fas fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .staff-card-inner:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .btn-sm {
        transition: all 0.3s ease;
    }
    
    .btn-sm:hover {
        transform: translateY(-2px);
    }
    
    /* Untuk memastikan teks panjang tidak terpotong */
    .staff-card-inner {
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
</style>

<script>
    // Auto-submit form when typing (with debounce)
    let searchTimeout;
    const searchInput = document.getElementById('searchStaff');
    const searchForm = document.getElementById('searchForm');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                searchForm.submit();
            }, 500);
        });
    }
</script>
@endsection