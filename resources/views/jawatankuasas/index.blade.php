@extends('layouts.app')

@section('title', 'Jawatankuasa - FSKTM UTHM')
@section('heading', 'Pengurusan Jawatankuasa')
@section('icon', 'users')

@section('content')
@if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<!-- Main Container -->
<div class="workload-card" style="padding: 25px;">
    
<!-- BARIS 1: Filter + Search + Buttons -->
<div style="margin-bottom: 25px; display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">

    <!-- Search Box -->
    <div style="flex: 2; min-width: 200px;">
        <label style="font-size: 12px; color: #7f8c8d; margin-bottom: 5px; display: block;">
            <i class="fas fa-search"></i> Cari
        </label>
        <input type="text" id="searchInput" class="form-control" 
               placeholder="Nama atau kod..." 
               value="{{ $searchTerm }}"
               style="border-radius: 10px; padding: 8px 12px; width: 100%; font-size: 13px;">
    </div>

    <!-- Filter Jawatankuasa -->
    <div style="flex: 2; min-width: 200px;">
        <label style="font-size: 12px; color: #7f8c8d; margin-bottom: 5px; display: block;">
            <i class="fas fa-filter"></i> Saringan Jawatankuasa
        </label>
        <select id="groupFilter" class="form-control" style="border-radius: 10px; padding: 8px 12px; width: 100%; font-size: 13px;">
            <option value="">Semua Jawatankuasa</option>
            @foreach($uniqueGroups as $group)
                <option value="{{ $group->original }}" {{ ($groupFilter == $group->original) ? 'selected' : '' }}>
                    {{ $group->display }} ({{ $group->total }})
                </option>
            @endforeach
        </select>
    </div>
    
    <!-- Button Import Excel -->
    <div>
        <a href="{{ route('jawatankuasas.import.form') }}" class="btn btn-primary-custom" style="background: #3498db; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 13px;">
            <i class="fas fa-file-excel"></i> Import Excel
        </a>
    </div>
    
    <!-- Button Tambah Jawatankuasa -->
    <div>
        <a href="{{ route('jawatankuasas.create') }}" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 13px;">
            <i class="fas fa-plus"></i> Tambah
        </a>
    </div>
</div>

    <!-- Jawatankuasa Cards Grid -->
    <div class="row" id="jkGrid" style="margin: 0 -10px;">
        @forelse($jawatankuasas as $jk)
        <div class="col-md-4 col-lg-4 mb-4 jk-card">
            <div class="jk-card-inner" style="background: white; border-radius: 16px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s; height: 100%; border: 1px solid #eef2f6;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #9b59b6, #8e44ad); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div style="flex: 1;">
                        <h5 style="margin: 0; font-weight: 600; font-size: 0.95rem;">{{ $jk->nama_jawatankuasa }}</h5>
                        <small class="text-muted">{{ $jk->kod_jawatankuasa ?? '-' }}</small>
                    </div>
                </div>
                
                <div style="margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                        <i class="fas fa-tag" style="color: #3498db; width: 20px;"></i>
                        <span style="font-size: 0.85rem; color: #555;">{{ $jk->group ?? '-' }}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-user-friends" style="color: #27ae60; width: 20px;"></i>
                        <span style="font-size: 0.85rem; color: #555;">{{ $jk->staff_count ?? 0 }} staff</span>
                    </div>
                </div>
                
                <div style="margin-top: 15px; padding-top: 12px; border-top: 1px solid #ecf0f1; display: flex; gap: 8px; flex-wrap: wrap;">
                    <!-- Penyelarasan -->
                    <a href="{{ route('jawatankuasas.assign', $jk->id) }}" class="btn-sm" style="background: #3498db; color: white; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-size: 0.75rem;">
                        <i class="fas fa-handshake"></i> Penyelarasan
                    </a>
                    
                    <a href="{{ route('jenis-jawatan.index', ['jawatankuasa' => $jk->id]) }}" class="btn-sm" style="background: #9b59b6; color: white; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-size: 0.75rem;">
    <i class="fas fa-tasks"></i> Peranan Jawatan
</a>
                    
                    <!-- Edit -->
                    <a href="{{ route('jawatankuasas.edit', $jk->id) }}" class="btn-sm" style="background: #f39c12; color: white; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-size: 0.75rem;">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    
                    <!-- Hapus -->
                    <form action="{{ route('jawatankuasas.destroy', $jk->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Confirm delete?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm" style="background: #e74c3c; color: white; padding: 5px 10px; border-radius: 6px; border: none; cursor: pointer; font-size: 0.75rem;">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 16px;">
                <i class="fas fa-inbox" style="font-size: 48px; color: #bdc3c7; margin-bottom: 15px;"></i>
                <h4 style="color: #7f8c8d;">Tiada jawatankuasa ditemui</h4>
                <p class="text-muted">Cuba tukar filter atau tambah jawatankuasa baru</p>
                <a href="{{ route('jawatankuasas.create') }}" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; display: inline-block; margin-top: 10px;">
                    <i class="fas fa-plus"></i> Tambah Jawatankuasa
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($jawatankuasas->hasPages())
    <div style="margin-top: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="color: #7f8c8d; font-size: 0.85rem;">
                <i class="fas fa-list"></i> Showing 
                <strong style="color: #3498db;">{{ $jawatankuasas->firstItem() }}</strong> 
                to 
                <strong style="color: #3498db;">{{ $jawatankuasas->lastItem() }}</strong> 
                of 
                <strong style="color: #2c3e50;">{{ $jawatankuasas->total() }}</strong> 
                results
            </div>
            
            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                @if($jawatankuasas->onFirstPage())
                    <span style="padding: 6px 12px; background: #ecf0f1; border-radius: 6px; color: #bdc3c7;">Previous</span>
                @else
                    <a href="{{ $jawatankuasas->previousPageUrl() }}" style="padding: 6px 12px; background: #3498db; border-radius: 6px; color: white; text-decoration: none;">Previous</a>
                @endif
                
                @foreach($jawatankuasas->getUrlRange(1, $jawatankuasas->lastPage()) as $page => $url)
                    @if($page == $jawatankuasas->currentPage())
                        <span style="padding: 6px 12px; background: linear-gradient(135deg, #3498db, #2c3e50); border-radius: 6px; color: white;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding: 6px 12px; background: #ecf0f1; border-radius: 6px; color: #2c3e50; text-decoration: none;">{{ $page }}</a>
                    @endif
                @endforeach
                
                @if($jawatankuasas->hasMorePages())
                    <a href="{{ $jawatankuasas->nextPageUrl() }}" style="padding: 6px 12px; background: #3498db; border-radius: 6px; color: white; text-decoration: none;">Next</a>
                @else
                    <span style="padding: 6px 12px; background: #ecf0f1; border-radius: 6px; color: #bdc3c7;">Next</span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div> <!-- Closing main workload-card -->

<style>
    .jk-card-inner:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    
    .btn-sm {
        transition: all 0.3s;
    }
    
    .btn-sm:hover {
        transform: translateY(-1px);
        opacity: 0.9;
    }
    
    #searchInput:focus, #groupFilter:focus {
        outline: none;
        border-color: #9b59b6;
        box-shadow: 0 0 0 2px rgba(155,89,182,0.1);
    }
    
    .badge {
        display: inline-block;
        font-size: 0.75rem;
        color: white;
    }
    
    .row {
        display: flex;
        flex-wrap: wrap;
    }
    
    .col-md-6 {
        width: 50%;
    }
    
    .col-lg-3 {
        width: 25%;
    }
    
    .mb-4 {
        margin-bottom: 20px;
    }
    
    @media (max-width: 992px) {
        .col-lg-3 {
            width: 33.33%;
        }
    }
    
    @media (max-width: 768px) {
        .col-md-6, .col-lg-3 {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const groupFilter = document.getElementById('groupFilter');
    const searchInput = document.getElementById('searchInput');
    let searchTimeout;
    
    function applyFilters() {
        const group = groupFilter?.value || '';
        const search = searchInput?.value || '';
        let url = '{{ route("jawatankuasas.index") }}?';
        let params = [];
        
        if (group) params.push('group=' + encodeURIComponent(group));
        if (search) params.push('search=' + encodeURIComponent(search));
        
        if (params.length > 0) {
            window.location.href = url + params.join('&');
        } else {
            window.location.href = '{{ route("jawatankuasas.index") }}';
        }
    }
    
    if (groupFilter) {
        groupFilter.addEventListener('change', applyFilters);
    }
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(applyFilters, 500);
        });
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(searchTimeout);
                applyFilters();
            }
        });
    }
});
</script>
@endsection