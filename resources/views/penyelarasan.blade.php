@extends('layouts.app')

@section('title', 'Penyelarasan Jawatan - FSKTM UTHM')
@section('heading', 'Penyelarasan Jawatan')
@section('icon', 'handshake')

@section('content')
@php use Illuminate\Support\Facades\DB; @endphp
<div class="row">
    <div class="col-md-12">
        <div class="workload-card">
            <p class="text-muted">Lihat beban tugas dan jawatan staff (Paparan sahaja)</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Panel - Staff List -->
    <div class="col-md-5">
        <div class="workload-card">
            <div style="margin-bottom: 15px;">
                <input type="text" id="searchStaff" class="form-control" placeholder="Cari staff..." 
                       style="padding: 10px; border-radius: 10px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <select id="departmentFilter" class="form-control" style="border-radius: 10px;">
                    <option value="">Semua Jabatan</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->nama_department }}</option>
                    @endforeach
                </select>
            </div>

            <div id="staffList" style="max-height: 500px; overflow-y: auto;">
                @foreach($staff as $s)
                @php
                    $total = DB::table('jawatankuasa_staff')->where('staff_id', $s->id)->where('status', 'aktif')->sum('pemberat');
                    $maxWeight = 100;
                    $percentage = ($total / $maxWeight) * 100;
                    
                    if ($total >= 80) {
                        $color = '#e74c3c';
                    } elseif ($total >= 60) {
                        $color = '#e67e22';
                    } elseif ($total >= 40) {
                        $color = '#f39c12';
                    } elseif ($total >= 20) {
                        $color = '#27ae60';
                    } elseif ($total >= 1) {
                        $color = '#2ecc71';
                    } else {
                        $color = '#95a5a6';
                    }
                @endphp
                <div class="staff-item" data-id="{{ $s->id }}" data-name="{{ strtolower($s->nama_staff) }}" data-dept="{{ $s->department_id }}"
                     style="padding: 12px; margin-bottom: 8px; background: #f8f9fa; border-radius: 10px; cursor: pointer;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-weight: bold;">{{ $s->nama_staff }}</div>
                            <div style="font-size: 0.8rem; color: #7f8c8d;">{{ $s->staff_id }}</div>
                        </div>
                        <div>
                            <span class="badge" style="background: {{ $color }};">{{ $total }}/{{ $maxWeight }}</span>
                        </div>
                    </div>
                    <div style="margin-top: 8px;">
                        <div style="background: #ecf0f1; border-radius: 5px; overflow: hidden;">
                            <div style="background: {{ $color }}; width: {{ min($percentage, 100) }}%; height: 5px;"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Right Panel -->
    <div class="col-md-7">
        <div id="staffDetail" class="workload-card" style="min-height: 500px;">
            <div id="emptyState" style="text-align: center; padding: 50px;">
                <i class="fas fa-hand-pointer" style="font-size: 50px; color: #bdc3c7;"></i>
                <p style="margin-top: 15px; color: #7f8c8d;">Pilih staff di sebelah kiri untuk lihat jawatan</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const maxWeight = 100;
    
    window.loadStaffDetail = function(staffId) {
        document.getElementById('staffDetail').innerHTML = '<div style="text-align: center; padding: 50px;"><i class="fas fa-spinner fa-spin" style="font-size: 50px; color: #27ae60;"></i><p style="margin-top: 15px;">Memuatkan data...</p></div>';
        
        fetch(`/staff/${staffId}/jawatankuasa`)
            .then(response => response.json())
            .then(data => {
                displayStaffDetail(data);
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('staffDetail').innerHTML = '<div style="text-align: center; padding: 50px; color: red;"><i class="fas fa-exclamation-triangle" style="font-size: 50px;"></i><p style="margin-top: 15px;">Error loading data.</p></div>';
            });
    };
    
    function displayStaffDetail(staff) {
        // Kira total pemberat dari senarai jawatankuasa AKTIF sahaja (pertahanan client-side)
        let totalWeight = 0;
        if (staff.jawatankuasas && staff.jawatankuasas.length > 0) {
            const aktifJks = staff.jawatankuasas.filter(jk => {
                return !jk.status && !jk.assignment_status
                    ? true
                    : (jk.assignment_status === 'aktif' || jk.status === 'aktif');
            });
            
            totalWeight = aktifJks.reduce((sum, jk) => {
                return sum + (parseInt(jk.pemberat) || 0);
            }, 0);
        }
        
        let remaining = maxWeight - totalWeight;
        let percentage = (totalWeight / maxWeight) * 100;
        
        let statusText = '';
        let statusColor = '';
        if (totalWeight >= 80) {
            statusText = 'Overload (Kritikal)';
            statusColor = '#e74c3c';
        } else if (totalWeight >= 60) {
            statusText = 'Berisiko (Tinggi)';
            statusColor = '#e67e22';
        } else if (totalWeight >= 40) {
            statusText = 'Sederhana';
            statusColor = '#f39c12';
        } else if (totalWeight >= 1) {
            statusText = 'Ringan';
            statusColor = '#27ae60';
        } else {
            statusText = 'Tiada Beban';
            statusColor = '#95a5a6';
        }
        
        let html = `
            <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #ecf0f1;">
                <h4 style="margin: 0;">${escapeHtml(staff.nama)}</h4>
                <div class="text-muted">${escapeHtml(staff.staff_id)} - ${escapeHtml(staff.department || '-')}</div>
            </div>
            
            <div style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span>Penggunaan Pemberat</span>
                    <span><strong style="color: ${statusColor};">${totalWeight}</strong> / ${maxWeight}</span>
                </div>
                <div style="background: #ecf0f1; border-radius: 10px; overflow: hidden;">
                    <div style="background: ${statusColor}; width: ${Math.min(percentage, 100)}%; height: 25px;"></div>
                </div>
                <div class="small text-muted mt-2">Kapasiti baki: ${remaining} unit pemberat</div>
                ${totalWeight > maxWeight ? `<div style="color: #e74c3c; margin-top: 5px;"><i class="fas fa-exclamation-triangle"></i> OVERLOAD! Melebihi had ${maxWeight} sebanyak ${totalWeight - maxWeight} unit</div>` : ''}
            </div>
            
            <div style="margin-bottom: 30px;">
                <h5>JAWATAN SEMASA (${staff.jawatankuasas ? staff.jawatankuasas.length : 0})</h5>
                <div id="currentList">
        `;
        
        if (staff.jawatankuasas && staff.jawatankuasas.length > 0) {
            staff.jawatankuasas.forEach(jk => {
                html += `
                    <div style="background: #f8f9fa; padding: 12px; border-radius: 10px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="flex: 1;">
                            <div><strong>${escapeHtml(jk.nama_jawatankuasa)}</strong></div>
                            <div style="font-size: 0.8rem; color: #7f8c8d;">
                                Peranan: ${escapeHtml(jk.peranan_dalam_jk || 'Ahli')} | Pemberat: ${jk.pemberat != null ? jk.pemberat : 1} unit
                            </div>
                        </div>
                    </div>
                `;
            });
        } else {
            html += `<div class="text-muted">Tiada jawatan ditetapkan</div>`;
        }
        
        html += `
                </div>
            </div>
        `;
        
        document.getElementById('staffDetail').innerHTML = html;
        
        // Highlight selected staff
        document.querySelectorAll('.staff-item').forEach(item => {
            item.style.background = '#f8f9fa';
        });
        const selectedItem = document.querySelector(`.staff-item[data-id="${staff.id}"]`);
        if (selectedItem) {
            selectedItem.style.background = '#e8f4fd';
        }
    }
    
    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
    
    // Staff list click handlers
    document.querySelectorAll('.staff-item').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.stopPropagation();
            const staffId = this.getAttribute('data-id');
            if (staffId) {
                window.loadStaffDetail(staffId);
            }
        });
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchStaff');
    const deptFilter = document.getElementById('departmentFilter');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            const dept = deptFilter ? deptFilter.value : '';
            
            document.querySelectorAll('.staff-item').forEach(function(item) {
                const name = item.getAttribute('data-name') || '';
                const staffDept = item.getAttribute('data-dept');
                const match = name.includes(term) && (!dept || staffDept == dept);
                item.style.display = match ? 'block' : 'none';
            });
        });
    }
    
    if (deptFilter) {
        deptFilter.addEventListener('change', function() {
            if (searchInput) {
                searchInput.dispatchEvent(new Event('keyup'));
            }
        });
    }
});
</script>
@endsection