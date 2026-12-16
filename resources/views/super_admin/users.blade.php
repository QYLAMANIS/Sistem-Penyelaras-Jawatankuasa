@extends('layouts.super_admin')

@section('title', 'Urus Pengguna')
@section('heading', 'Urus Pengguna')
@section('icon', 'users-cog')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Card Utama -->
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    
                    <!-- Header Dalam Card -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="mb-0" style="font-weight: 700; color: #00153D;">
                                <i class="fas fa-list-ul me-2 text-primary"></i> Senarai Pengguna
                            </h5>
                            <p class="text-muted small mb-0">Urus maklumat dan peranan pengguna sistem</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('super.users.import') }}" class="btn btn-outline-success btn-sm px-3" style="border-radius: 8px;">
                                <i class="fas fa-file-excel me-1"></i> Import Excel
                            </a>
                            <a href="{{ route('super.users.create') }}" class="btn btn-primary btn-sm px-3" style="background: #284ED7; border: none; border-radius: 8px; box-shadow: 0 4px 10px rgba(40, 78, 215, 0.2);">
                                <i class="fas fa-plus me-1"></i> Tambah Pengguna
                            </a>
                        </div>
                    </div>

                    <!-- Mesej Kejayaan / Error -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px; background-color: #d1e7dd; color: #0f5132;">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 10px; background-color: #f8d7da; color: #842029;">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    <!-- 🔥 TAMBAH: Bulk Delete Form -->
                    <form id="bulkDeleteForm" action="{{ route('super.users.bulk.destroy') }}" method="POST" onsubmit="return confirm('Anda pasti nak padam semua pengguna yang dipilih?')">
                        @csrf
                        @method('DELETE')

                        <!-- Hidden input untuk simpan IDs -->
                        <input type="hidden" name="user_ids" id="selectedUserIds" value="">

                        <!-- Table Section -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" style="border-color: #f0f0f0;">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <!-- 🔥 TAMBAH: Checkbox untuk select all -->
                                        <th class="py-3 px-3 text-center" style="width: 40px;">
                                            <input type="checkbox" id="selectAll" onclick="toggleAllCheckbox()" style="width: 16px; height: 16px; cursor: pointer;">
                                        </th>
                                        <th class="py-3 px-3 text-muted" style="font-size: 0.8rem; font-weight: 700; width: 80px;">NO</th>
                                        <th class="py-3 text-muted" style="font-size: 0.8rem; font-weight: 700;">MAKLUMAT PENGGUNA</th>
                                        <th class="py-3 text-muted" style="font-size: 0.8rem; font-weight: 700;">PERANAN (ROLE)</th>
                                        <th class="py-3 text-muted" style="font-size: 0.8rem; font-weight: 700;">TARIKH DAFTAR</th>
                                        <th class="py-3 text-center text-muted" style="font-size: 0.8rem; font-weight: 700; width: 180px;">TINDAKAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <!-- 🔥 TAMBAH: Checkbox untuk setiap user -->
                                        <td class="px-3 text-center">
                                            @if($user->id != Auth::id()) {{-- Jangan benarkan delete diri sendiri --}}
                                                <input type="checkbox" class="user-checkbox" value="{{ $user->id }}" onclick="updateSelectedCount()" style="width: 16px; height: 16px; cursor: pointer;">
                                            @else
                                                <span class="text-muted" title="Anda tidak boleh padam diri sendiri">
                                                    <i class="fas fa-lock"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-3 fw-bold text-secondary">
    {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3" style="width: 35px; height: 35px; background: #eef2ff; color: #284ED7; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.8rem;">
                                                    {{ substr($user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div style="font-weight: 600; color: #333;">{{ $user->name }}</div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($user->role == 'super_admin')
                                                <span class="badge" style="background: #fee2e2; color: #dc2626; font-size: 0.7rem; padding: 5px 10px; border-radius: 6px;">SUPER ADMIN</span>
                                            @elseif($user->role == 'admin')
                                                <span class="badge" style="background: #fef3c7; color: #d97706; font-size: 0.7rem; padding: 5px 10px; border-radius: 6px;">ADMIN</span>
                                            @else
                                                <span class="badge" style="background: #e0f2fe; color: #0284c7; font-size: 0.7rem; padding: 5px 10px; border-radius: 6px;">STAFF</span>
                                            @endif
                                        </td>
                                        <td class="text-muted" style="font-size: 0.85rem;">
                                            <i class="far fa-calendar-alt me-1"></i> {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="{{ route('super.users.edit', $user->id) }}" class="btn btn-sm" style="background: #fff9db; color: #fab005; border: 1px solid #ffe066; border-radius: 6px;" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                @if($user->id != Auth::id())
                                                <form action="{{ route('super.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Padam user ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm" style="background: #fff5f5; color: #fa5252; border: 1px solid #ffc9c9; border-radius: 6px;" title="Padam">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- 🔥 TAMBAH: Bulk Delete Button -->
                        <div class="row mt-3">
                            <div class="col-12 d-flex justify-content-between align-items-center">
                                <div>
                                    <span id="selectedCount" style="color: #6c757d; font-size: 0.9rem;">
                                        <i class="fas fa-check-circle text-primary"></i> 
                                        <span id="countText">0</span> pengguna dipilih
                                    </span>
                                </div>
                                <div>
                                    <button type="submit" id="bulkDeleteBtn" class="btn btn-danger btn-sm px-4" style="border-radius: 8px; display: none;">
                                        <i class="fas fa-trash-alt me-1"></i> Padam Dipilih (<span id="bulkCount">0</span>)
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Pagination -->
                    @if($users->hasPages())
                    <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                            <div style="color: #7f8c8d; font-size: 0.85rem;">
                                <i class="fas fa-list"></i> Showing 
                                <strong style="color: #3498db;">{{ $users->firstItem() }}</strong> to 
                                <strong style="color: #3498db;">{{ $users->lastItem() }}</strong> of 
                                <strong style="color: #2c3e50;">{{ $users->total() }}</strong> results
                            </div>
                            
                            <div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center;">
                                {{-- Previous Button --}}
                                @if($users->onFirstPage())
                                    <span style="padding: 8px 14px; background: #ecf0f1; border-radius: 10px; color: #bdc3c7; cursor: not-allowed;">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                @else
                                    <a href="{{ $users->previousPageUrl() }}" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #3498db; text-decoration: none; transition: all 0.3s;">
                                        <i class="fas fa-chevron-left"></i> Prev
                                    </a>
                                @endif
                                
                                {{-- Page Numbers --}}
                                @php
                                    $currentPage = $users->currentPage();
                                    $lastPage = $users->lastPage();
                                    $start = max(1, $currentPage - 2);
                                    $end = min($lastPage, $currentPage + 2);
                                    
                                    if($start > 1) {
                                        echo '<a href="'.$users->url(1).'" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #2c3e50; text-decoration: none;">1</a>';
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
                                        <a href="{{ $users->url($i) }}" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #2c3e50; text-decoration: none; transition: all 0.3s;">
                                            {{ $i }}
                                        </a>
                                    @endif
                                @endfor
                                
                                @php
                                    if($end < $lastPage) {
                                        if($end < $lastPage - 1) {
                                            echo '<span style="padding: 8px 14px; color: #95a5a6;">...</span>';
                                        }
                                        echo '<a href="'.$users->url($lastPage).'" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #2c3e50; text-decoration: none;">'.$lastPage.'</a>';
                                    }
                                @endphp
                                
                                {{-- Next Button --}}
                                @if($users->hasMorePages())
                                    <a href="{{ $users->nextPageUrl() }}" style="padding: 8px 14px; background: white; border: 1px solid #dee2e6; border-radius: 10px; color: #3498db; text-decoration: none; transition: all 0.3s;">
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
            </div>
            
        </div>
    </div>
</div>

<script>
// 🔥 Toggle all checkboxes
function toggleAllCheckbox() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = selectAll.checked;
    });
    updateSelectedCount();
}

// 🔥 Update selected count and show/hide delete button
function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
    const count = checkboxes.length;
    
    // Update count display
    document.getElementById('countText').textContent = count;
    document.getElementById('bulkCount').textContent = count;
    
    // Show/hide delete button
    const deleteBtn = document.getElementById('bulkDeleteBtn');
    if (count > 0) {
        deleteBtn.style.display = 'inline-block';
    } else {
        deleteBtn.style.display = 'none';
    }
    
    // Update hidden input with selected IDs
    const selectedIds = [];
    checkboxes.forEach(cb => {
        selectedIds.push(cb.value);
    });
    document.getElementById('selectedUserIds').value = selectedIds.join(',');
}

// 🔥 Auto-submit form when delete button clicked
document.getElementById('bulkDeleteBtn').addEventListener('click', function(e) {
    const selectedIds = document.getElementById('selectedUserIds').value;
    if (!selectedIds) {
        e.preventDefault();
        alert('Sila pilih sekurang-kurangnya 1 pengguna untuk dipadam.');
        return false;
    }
});

// 🔥 Update select all checkbox state
document.querySelectorAll('.user-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const allCheckboxes = document.querySelectorAll('.user-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
        const selectAll = document.getElementById('selectAll');
        selectAll.checked = allCheckboxes.length === checkedCheckboxes.length;
    });
});
</script>

<style>
    /* Hover effect for checkboxes */
    .user-checkbox:hover {
        transform: scale(1.1);
        cursor: pointer;
    }
    #selectAll:hover {
        transform: scale(1.1);
        cursor: pointer;
    }
    /* Animation for delete button */
    #bulkDeleteBtn {
        transition: all 0.3s ease;
    }
    #bulkDeleteBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }
</style>
@endsection