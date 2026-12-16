@extends('layouts.app')

@section('title', 'Penyelarasan Jawatan - FSKTM UTHM')
@section('heading', 'Penyelarasan Jawatan')
@section('icon', 'handshake')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="workload-card">
            <p class="text-muted">Tetapkan dan urus jawatan staff berdasarkan had beban kerja</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Panel - Staff List -->
    <div class="col-md-5">
        <div class="workload-card">
            <div style="margin-bottom: 15px;">
                <div style="position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #95a5a6;"></i>
                    <input type="text" id="searchStaff" class="form-control" placeholder="Cari staff..." 
                           style="padding: 10px 10px 10px 35px; border-radius: 10px; border: 1px solid #ddd; width: 100%;">
                </div>
            </div>
            
            <div>
                <select id="departmentFilter" class="form-control" style="margin-bottom: 15px; border-radius: 10px;">
                    <option value="">Semua Jabatan</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->nama_department }}</option>
                    @endforeach
                </select>
            </div>
            
            <div style="max-height: 500px; overflow-y: auto;">
                @foreach($staff as $s)
        <div class="staff-item" data-staff-id="{{ $s->id }}" data-name="{{ strtolower($s->nama) }}" data-dept="{{ $s->department_id }}" 
     onclick="selectStaff({{ $s->id }})"
     style="padding: 12px; margin-bottom: 8px; background: #f8f9fa; border-radius: 10px; cursor: pointer; transition: all 0.3s;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-weight: bold;">{{ $s->nama }}</div>
                            <div style="font-size: 0.8rem; color: #7f8c8d;">{{ $s->staff_id }} - {{ $s->department->kod_department ?? '-' }}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 0.85rem;">
                                @php
                                    $totalWeight = $s->committees->sum('pemberat');
                                    $statusColor = $totalWeight >= 100 ? '#e74c3c' : ($totalWeight >= 80 ? '#f39c12' : '#27ae60');
                                @endphp
                                <span class="badge" style="background: {{ $statusColor }}; color: white;">{{ $totalWeight }}/100</span>
                            </div>
                        </div>
                    </div>
                    <div style="margin-top: 15px;">
                        <div style="background: #ecf0f1; border-radius: 10px; overflow: hidden;">
                            <div style="background: {{ $statusColor }}; width: {{ min($totalWeight, 100) }}%; height: 5px;"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Right Panel - Staff Details & Assignment -->
    <div class="col-md-7">
        <div id="staffDetailPanel" class="workload-card" style="min-height: 500px;">
            <div style="text-align: center; padding: 50px;">
                <i class="fas fa-hand-pointer" style="font-size: 50px; color: #bdc3c7;"></i>
                <p style="margin-top: 15px; color: #7f8c8d;">Pilih staff di sebelah kiri untuk urus jawatan</p>
            </div>
        </div>
    </div>
</div>

<script>
// Staff data
const staffData = @json($staff->load('committees'));
const committeesData = @json($availableCommittees);

// Select staff - MAKE SURE THIS IS DEFINED BEFORE BEING CALLED
window.assignCommittee = function(staffId) {
    const select = document.getElementById('newCommitteeSelect');
    const committeeId = select.value;
    if (!committeeId) {
        alert('Sila pilih jawatan');
        return;
    }
    
    // Change URL to use jawatankuasas instead of committees
    fetch(`/jawatankuasas/${committeeId}/assign-staff`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ staff_id: staffId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Berjaya!');
            window.selectStaff(staffId);
            setTimeout(() => location.reload(), 500);
        } else {
            alert(data.message || 'Error assigning committee');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: ' + error);
    });
};

window.removeCommittee = function(staffId, committeeId) {
    if (!confirm('Batalkan penempatan jawatan ini?')) return;
    
    // Change URL to use jawatankuasas instead of committees
    fetch(`/jawatankuasas/${committeeId}/remove-staff`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ staff_id: staffId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Berjaya dibuang!');
            window.selectStaff(staffId);
            setTimeout(() => location.reload(), 500);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: ' + error);
    });
};

window.removeCommittee = function(staffId, committeeId) {
    if (!confirm('Batalkan penempatan jawatan ini?')) return;
    
    fetch(`/committees/${committeeId}/remove-staff`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ staff_id: staffId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.selectStaff(staffId);
            setTimeout(() => location.reload(), 500);
        }
    });
};

// Search and filter
document.getElementById('searchStaff').addEventListener('keyup', filterStaff);
document.getElementById('departmentFilter').addEventListener('change', filterStaff);

function filterStaff() {
    const searchTerm = document.getElementById('searchStaff').value.toLowerCase();
    const deptId = document.getElementById('departmentFilter').value;
    
    document.querySelectorAll('.staff-item').forEach(item => {
        const name = item.getAttribute('data-name');
        const staffDept = item.getAttribute('data-dept');
        const matchesSearch = name.includes(searchTerm);
        const matchesDept = !deptId || staffDept == deptId;
        
        if (matchesSearch && matchesDept) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Add click event to staff items when page loads
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.staff-item').forEach(item => {
        item.addEventListener('click', function() {
            const staffId = this.getAttribute('data-staff-id');
            window.selectStaff(staffId);
        });
    });
});
</script>

<style>
    .staff-item:hover {
        background: #e8f4fd !important;
        transform: translateX(5px);
    }
    .btn-sm {
        padding: 5px 10px;
        font-size: 0.8rem;
    }
</style>
@endsection