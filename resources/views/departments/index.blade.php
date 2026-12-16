@extends('layouts.app')

@section('title', 'Jabatan - FSKTM UTHM')
@section('heading', 'Pengurusan Jabatan')
@section('icon', 'building')

@section('content')
@if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<!-- Header Section -->
<div class="workload-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3><i class="fas fa-list"></i> Senarai Jabatan</h3>
            <p class="text-muted">Urus jabatan, ketua jabatan dan ahli staff</p>
        </div>
        <div>
            <a href="{{ route('departments.create') }}" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                <i class="fas fa-plus"></i> Tambah Jabatan
            </a>
        </div>
    </div>
    
    <!-- Search Box -->
    <div style="margin-bottom: 20px;">
        <input type="text" id="searchInput" class="form-control" placeholder="Cari jabatan..." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    
    <!-- Departments Grid -->
    <div class="row" id="departmentsGrid">
        @foreach($departments as $dept)
        <div class="col-md-6 mb-4 department-card" data-name="{{ strtolower($dept->nama_department) }}" data-code="{{ strtolower($dept->kod_department ?? '') }}">
            <div class="workload-card" style="margin-bottom: 0; padding: 20px; background: white; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                
                <!-- Header with Department Name and Staff Count -->
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div style="flex: 1;">
                        <h4 style="color: #2c3e50; margin-bottom: 5px;">{{ $dept->nama_department }}</h4>
                      
                        <!-- Ketua Jabatan -->
                        <div style="margin-top: 10px;">
                            <div style="color: #7f8c8d; font-size: 0.75rem;">Ketua Jabatan</div>
                            <div style="font-weight: 600; font-size: 0.9rem;">
                                @php
                                    $ketuaName = null;
                                    if($dept->ketua_jabatan) {
                                        $ketua = App\Models\Staff::find($dept->ketua_jabatan);
                                        $ketuaName = $ketua ? $ketua->nama_staff : $dept->ketua_jabatan;
                                    }
                                @endphp
                                
                                @if($ketuaName)
                                    {{ $ketuaName }}
                                @else
                                    <span class="text-muted">Tiada ketua jabatan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Staff Count Badge -->
                    <div style="text-align: right;">
                        <div style="font-size: 2rem; font-weight: bold; color: #3498db;">{{ $dept->staff_count ?? 0 }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">ahli staff</div>
                    </div>
                </div>
                
              
                
                <!-- Action Buttons -->
                <div style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('staff.index', ['department_id' => $dept->id]) }}" 
                       class="btn btn-sm btn-primary" 
                       style="background: #3498db; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fas fa-users"></i> Lihat Staff
                    </a>
                    
                    <a href="{{ route('departments.edit', $dept->id) }}" 
                       class="btn btn-sm btn-warning" 
                       style="background: #f39c12; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    
                    <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Confirm delete jabatan ini? Semua staff dalam jabatan ini akan terjejas.')" 
                                style="background: #e74c3c; color: white; padding: 8px 18px; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchText = this.value.toLowerCase();
        let cards = document.querySelectorAll('.department-card');
        let visibleCount = 0;
        
        cards.forEach(card => {
            let name = card.getAttribute('data-name');
            let code = card.getAttribute('data-code');
            
            if (name.includes(searchText) || (code && code.includes(searchText))) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        let noResultsDiv = document.getElementById('noResultsMsg');
        if (visibleCount === 0 && cards.length > 0) {
            if (!noResultsDiv) {
                let msgDiv = document.createElement('div');
                msgDiv.id = 'noResultsMsg';
                msgDiv.className = 'col-12';
                msgDiv.innerHTML = `
                    <div style="text-align: center; padding: 60px; background: #f8f9fa; border-radius: 16px;">
                        <i class="fas fa-search" style="font-size: 48px; color: #bdc3c7;"></i>
                        <h4 style="margin-top: 15px;">Tiada jabatan ditemui</h4>
                        <p class="text-muted">Cubaan carian: "${searchText}"</p>
                        <button onclick="document.getElementById('searchInput').value=''; this.dispatchEvent(new Event('keyup'));" class="btn btn-primary">Reset Carian</button>
                    </div>
                `;
                document.getElementById('departmentsGrid').appendChild(msgDiv);
            }
        } else if (noResultsDiv) {
            noResultsDiv.remove();
        }
    });
</script>

<style>
    .btn-sm {
        transition: all 0.3s ease;
    }
    
    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .workload-card {
        transition: all 0.3s ease;
    }
    
    .workload-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    details summary {
        list-style: none;
    }
    
    details summary::-webkit-details-marker {
        display: none;
    }
    
    details summary::before {
        content: '▶ ';
        font-size: 0.7rem;
        color: #3498db;
    }
    
    details[open] summary::before {
        content: '▼ ';
    }
</style>
@endsection