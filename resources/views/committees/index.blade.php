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

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-title"><i class="fas fa-users"></i> Jumlah Jawatankuasa</div>
        <div class="stat-number">{{ $totalJK }}</div>
        <div class="stat-sub">Keseluruhan</div>
        <div style="margin-top: 10px; background: #ecf0f1; border-radius: 10px; overflow: hidden;">
            <div style="background: linear-gradient(90deg, #667eea, #764ba2); width: 100%; height: 4px;"></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-title"><i class="fas fa-check-circle"></i> Aktif</div>
        <div class="stat-number">{{ $activeJK }}</div>
        <div class="stat-sub">Sedang Beroperasi</div>
        <div style="margin-top: 10px; background: #ecf0f1; border-radius: 10px; overflow: hidden;">
            <div style="background: #27ae60; width: {{ ($activeJK / max(1, $totalJK)) * 100 }}%; height: 4px;"></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-title"><i class="fas fa-user-friends"></i> Jumlah Ahli</div>
        <div class="stat-number">{{ $totalMembers }}</div>
        <div class="stat-sub">Staff Terlibat</div>
        <div style="margin-top: 10px; background: #ecf0f1; border-radius: 10px; overflow: hidden;">
            <div style="background: #3498db; width: 100%; height: 4px;"></div>
        </div>
    </div>
</div>

<!-- Jawatankuasa Cards Grid -->
<div class="workload-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
        <div>
            <h3 style="margin: 0;"><i class="fas fa-list"></i> Senarai Jawatankuasa</h3>
            <p class="text-muted" style="margin: 5px 0 0 0;">Urus jawatankuasa dan keahlian staff</p>
        </div>
        <div>
            <a href="{{ route('committees.create') }}" class="btn btn-primary-custom" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; transition: all 0.3s;">
                <i class="fas fa-plus"></i> Tambah Jawatankuasa
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div style="margin-bottom: 25px; position: relative;">
        <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #95a5a6;"></i>
        <input type="text" id="searchCommittee" class="form-control" placeholder="Cari jawatankuasa..." 
               style="padding: 12px 15px 12px 45px; border-radius: 12px; border: 1px solid #e0e0e0; width: 100%;">
    </div>

    <!-- Committee Cards Grid -->
    <div class="row" id="committeeGrid">
        @foreach($committees as $c)
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4 committee-col" 
             data-name="{{ strtolower($c->nama_jawatankuasa) }}" 
             data-kod="{{ strtolower($c->kod_jawatankuasa ?? '') }}">
            <div class="committee-card">
                <div class="committee-card-inner" style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: all 0.3s; height: 100%;">
                    
                    <!-- Header -->
                    <div style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 15px 20px; color: white;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <span style="font-size: 0.7rem; opacity: 0.9;">{{ $c->kod_jawatankuasa }}</span>
                                <h5 style="margin: 5px 0 0 0; font-size: 0.95rem;">{{ \Str::limit($c->nama_jawatankuasa, 35) }}</h5>
                            </div>
                            <div>
                                @if($c->status == 'aktif')
                                    <span class="badge" style="background: rgba(255,255,255,0.2); color: white;">Aktif</span>
                                @else
                                    <span class="badge" style="background: rgba(0,0,0,0.3); color: white;">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Body -->
                    <div style="padding: 15px 20px;">
                        <!-- Category -->
                        <div style="margin-bottom: 12px;">
                            <span class="badge" style="background: #e8f4fd; color: #3498db; padding: 4px 12px; border-radius: 20px;">
                                <i class="fas fa-tag"></i> {{ $c->kategori ?? 'Umum' }}
                            </span>
                            @if($c->bidang)
                            <span class="badge" style="background: #fef3e2; color: #f39c12; padding: 4px 12px; border-radius: 20px; margin-left: 5px;">
                                <i class="fas fa-chart-line"></i> {{ $c->bidang }}
                            </span>
                            @endif
                        </div>
                        
                        <!-- Pemberat -->
                        @php
                            $pemberat = $c->pemberat ?? 0;
                            $pemberatText = match($pemberat) {
                                1 => 'Ringan',
                                2 => 'Sederhana Ringan',
                                3 => 'Sederhana Berat',
                                4 => 'Berat',
                                5 => 'Sangat Berat',
                                default => 'Tiada'
                            };
                            $pemberatColor = match($pemberat) {
                                5 => '#e74c3c',
                                4 => '#e67e22',
                                3 => '#f39c12',
                                2 => '#27ae60',
                                1 => '#2ecc71',
                                default => '#95a5a6'
                            };
                        @endphp
                        <div style="margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                <small><i class="fas fa-weight-hanging"></i> Pemberat</small>
                                <small><strong style="color: {{ $pemberatColor }};">{{ $pemberatText }}</strong></small>
                            </div>
                            <div style="background: #ecf0f1; border-radius: 10px; overflow: hidden;">
                                <div style="background: {{ $pemberatColor }}; width: {{ ($pemberat / 5) * 100 }}%; height: 6px;"></div>
                            </div>
                        </div>
                        
                        <!-- Staff Count -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-top: 1px solid #ecf0f1; border-bottom: 1px solid #ecf0f1; margin-bottom: 15px;">
                            <div>
                                <i class="fas fa-users" style="color: #9b59b6;"></i>
                                <span style="margin-left: 5px;">Jumlah Ahli</span>
                            </div>
                            <div>
                                <strong style="font-size: 1.2rem; color: #9b59b6;">{{ $c->staff_count ?? 0 }}</strong>
                                <span class="text-muted"> staff</span>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('committees.edit', $c->id) }}" class="btn btn-sm btn-warning" style="background: #f39c12; color: white; padding: 6px 12px; border-radius: 8px; text-decoration: none; flex: 1; text-align: center; transition: all 0.3s;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('committees.destroy', $c->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" style="background: #e74c3c; color: white; padding: 6px 12px; border-radius: 8px; border: none; width: 100%; transition: all 0.3s;" onclick="return confirm('Confirm delete?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- No Results Message -->
    <div id="noResultsMsg" style="display: none; text-align: center; padding: 50px;">
        <i class="fas fa-search" style="font-size: 50px; color: #bdc3c7;"></i>
        <p style="margin-top: 15px; color: #7f8c8d;">Tiada jawatankuasa ditemui</p>
    </div>

    <!-- Pagination - FIXED: Use $committees instead of $staff -->
    <div style="margin-top: 30px;">
        @if ($committees->hasPages())
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div style="color: #7f8c8d; font-size: 0.85rem;">
                    <i class="fas fa-list"></i> Showing 
                    <strong style="color: #3498db;">{{ $committees->firstItem() }}</strong> to 
                    <strong style="color: #3498db;">{{ $committees->lastItem() }}</strong> of 
                    <strong>{{ $committees->total() }}</strong> results
                </div>
                
                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                    {{-- Previous --}}
                    @if ($committees->onFirstPage())
                        <span style="padding: 6px 12px; background: #ecf0f1; border-radius: 6px; color: #bdc3c7;"><i class="fas fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $committees->previousPageUrl() }}" style="padding: 6px 12px; background: #3498db; border-radius: 6px; color: white; text-decoration: none;"><i class="fas fa-chevron-left"></i></a>
                    @endif
                    
                    {{-- Pages --}}
                    @php
                        $currentPage = $committees->currentPage();
                        $lastPage = $committees->lastPage();
                        $start = max(1, $currentPage - 2);
                        $end = min($lastPage, $currentPage + 2);
                    @endphp
                    
                    @for($i = $start; $i <= $end; $i++)
                        @if($i == $currentPage)
                            <span style="padding: 6px 12px; background: linear-gradient(135deg, #3498db, #2c3e50); border-radius: 6px; color: white; font-weight: bold;">{{ $i }}</span>
                        @else
                            <a href="{{ $committees->url($i) }}" style="padding: 6px 12px; background: #ecf0f1; border-radius: 6px; color: #2c3e50; text-decoration: none;">{{ $i }}</a>
                        @endif
                    @endfor
                    
                    {{-- Next --}}
                    @if ($committees->hasMorePages())
                        <a href="{{ $committees->nextPageUrl() }}" style="padding: 6px 12px; background: #3498db; border-radius: 6px; color: white; text-decoration: none;"><i class="fas fa-chevron-right"></i></a>
                    @else
                        <span style="padding: 6px 12px; background: #ecf0f1; border-radius: 6px; color: #bdc3c7;"><i class="fas fa-chevron-right"></i></span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('searchCommittee').addEventListener('keyup', function() {
        let searchTerm = this.value.toLowerCase().trim();
        let columns = document.querySelectorAll('.committee-col');
        let visibleCount = 0;
        
        columns.forEach(col => {
            let name = col.getAttribute('data-name');
            let kod = col.getAttribute('data-kod');
            
            let match = searchTerm === '' || 
                       (name && name.includes(searchTerm)) || 
                       (kod && kod.includes(searchTerm));
            
            if (match) {
                col.style.display = '';
                visibleCount++;
            } else {
                col.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        let noResultsMsg = document.getElementById('noResultsMsg');
        if (visibleCount === 0 && searchTerm !== '') {
            noResultsMsg.style.display = 'block';
        } else {
            noResultsMsg.style.display = 'none';
        }
    });
</script>

<style>
    .committee-card-inner:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }
    
    .btn-sm {
        transition: all 0.3s;
    }
    
    .btn-sm:hover {
        transform: translateY(-2px);
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 20px;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #9b59b6;
        box-shadow: 0 0 0 3px rgba(155,89,182,0.1);
    }
</style>
@endsection