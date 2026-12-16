@extends('layouts.app')

@section('title', 'Penyelarasan Jawatan - FSKTM UTHM')
@section('heading', 'Penyelarasan Jawatan: ' . $jawatankuasa->nama_jawatankuasa)
@section('icon', 'handshake')

@section('content')
<style>
    /* CSS Grid Layout */
    .assign-layout {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 25px;
        align-items: start;
    }
    
    .assign-form-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        position: sticky;
        top: 20px;
    }
    
    .assign-table-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        overflow-x: auto;
    }
    
    .assign-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        min-width: 850px;
    }
    
    .assign-table th, .assign-table td {
        padding: 10px 6px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        vertical-align: middle;
    }
    
    .assign-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #1e3a5f;
        white-space: nowrap;
    }
    
    .assign-table tr:hover {
        background: #f8fafc;
    }
    
    .role-badge {
        background: #e8f4fd;
        color: #3498db;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        display: inline-block;
    }
    
    .weight-badge {
        background: #f39c12;
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        display: inline-block;
    }
    
    .status-aktif {
        background: #d4edda;
        color: #155724;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        display: inline-block;
    }
    
    .status-tamat {
        background: #f8d7da;
        color: #721c24;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        display: inline-block;
    }
    
    .btn-sm {
        padding: 4px 8px;
        margin: 0 2px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 11px;
    }
    
    .btn-warning {
        background: #ffc107;
        color: #212529;
    }
    
    .btn-danger {
        background: #dc3545;
        color: white;
    }
    
    .btn-success {
        background: #28a745;
        color: white;
    }
    
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
    
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3498db;
    }
    
    .catatan-text {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 11px;
        color: #666;
    }
    
    /* Responsive */
    @media (max-width: 1200px) {
        .assign-layout {
            grid-template-columns: 1fr;
        }
        .assign-form-card {
            position: static;
        }
    }
</style>

<!-- TAMBAH INI SELEPAS CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

@if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('error') }}
    </div>
@endif

<div class="assign-layout">
    
    <!-- ========================================== -->
    <!-- LEFT: FORM ASSIGN STAFF -->
    <!-- ========================================== -->
    <div class="assign-form-card">
        <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.2rem;">
            <i class="fas fa-user-plus"></i> Assign Staff ke Jawatankuasa
        </h3>
        
        <form action="{{ route('jawatankuasas.assign.store', $jawatankuasa) }}" method="POST">
            @csrf
            
    <!-- Pilih Staff -->
<div style="margin-bottom: 1rem;">
    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Pilih Staff <span style="color: red;">*</span></label>
    <select name="staff_id" class="form-control" required>
        <option value="">-- Pilih Staff --</option>
        @foreach($availableStaff as $staff)
            <option value="{{ $staff->id }}" 
                {{ $staff->is_assigned ? 'style="background: #fff3cd;"' : '' }}>
                {{ $staff->nama_staff }} - {{ $staff->staff_id }}
                @if($staff->is_assigned)
                    (Sudah Ada: {{ $staff->current_roles }})
                @endif
            </option>
        @endforeach
    </select>
    @if(isset($staff) && $staff->is_assigned ?? false)
        <small style="color: #856404;">
            <i class="fas fa-info-circle"></i> Staff ini sudah ada peranan dalam jawatankuasa ini. 
            Anda boleh tambah peranan baru.
        </small>
    @endif
</div>
            
            <!-- Peranan dalam Jawatankuasa - GUNA JENIS JAWATAN -->
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Peranan dalam Jawatankuasa <span style="color: red;">*</span></label>
               <select name="peranan_dalam_jk" id="peranan_dalam_jk" class="form-control" required>
    <option value="">-- Pilih Peranan --</option>
    @foreach($perananOptions as $peranan)
        <option value="{{ $peranan->nama_peranan }}" data-weight="{{ $peranan->default_pemberat }}">
            {{ $peranan->nama_peranan }}
        </option>
    @endforeach
</select>
                <!-- Tambah peranan lain -->
                <div style="margin-top: 8px;">
                    <small>
                        <i class="fas fa-plus-circle" style="color: #27ae60; cursor: pointer;" onclick="showCustomRole()"></i>
                        <a href="#" onclick="showCustomRole(); return false;" style="color: #3498db;">Tambah peranan lain</a>
                    </small>
                </div>
                
                <div id="customRoleDiv" style="display: none; margin-top: 10px;">
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="custom_role" class="form-control" placeholder="Taip peranan lain..." style="flex: 1;">
                        <button type="button" class="btn-sm btn-success" onclick="addCustomRole()">Tambah</button>
                        <button type="button" class="btn-sm btn-secondary" onclick="hideCustomRole()">Batal</button>
                    </div>
                </div>
            </div>
            
            <!-- Pemberat (Auto) -->
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Pemberat (Auto)</label>
                <input type="text" id="pemberat_display" class="form-control" placeholder="Pilih peranan dulu..." disabled readonly style="background:#f8fafc;">
                <input type="hidden" name="pemberat" id="pemberat_hidden" value="">
                <small style="color: #666;">Skala beban tugas jawatan ini (Akan diisi auto).</small>
            </div>

            <!-- Tempoh Perlantikan dengan Native Date Picker -->
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Tempoh Perlantikan <span style="color: red;">*</span></label>
                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <input type="date" name="tarikh_mula" class="form-control" required value="2025-01-28">
                        <small style="color: #666;">Tarikh Mula</small>
                    </div>
                    <div style="flex: 1;">
                        <input type="date" name="tarikh_tamat" class="form-control" value="2026-12-31">
                        <small style="color: #666;">Tarikh Tamat (optional)</small>
                    </div>
                </div>
            </div>
            
            <!-- Catatan -->
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Catatan</label>
                <textarea name="catatan" rows="3" class="form-control" placeholder="Sebarang catatan..."></textarea>
            </div>
            
            <button type="submit" style="background: #27ae60; color: white; padding: 10px 20px; border-radius: 8px; width: 100%; border: none; cursor: pointer; font-size: 14px; font-weight: 600;">
                <i class="fas fa-user-check"></i> Assign Staff
            </button>
        </form>
    </div>
    
    <!-- ========================================== -->
    <!-- RIGHT: TABLE ASSIGNED STAFF -->
    <!-- ========================================== -->
    <div class="assign-table-card">
        <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.2rem;">
            <i class="fas fa-users"></i> Staff yang Telah Diassign
        </h3>
        
        @if($assignedStaffWithPivot->count() > 0)
            <table class="assign-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">No.</th>
                        <th style="width: 200px;">Nama</th>
                        <th style="width: 130px;">Peranan</th>
                        <th style="width: 60px;">Beban</th>
                        <th style="width: 140px;">Tempoh Perlantikan</th>
                        <th style="width: 160px;">Catatan</th>
                        <th style="width: 70px;">Status</th>
                        <th style="width: 80px;">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignedStaffWithPivot as $index => $staff)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $staff->nama_staff }}</td>
                        <td>
                            <span class="role-badge">{{ $staff->pivot->peranan_dalam_jk ?? '-' }}</span>
                        </td>
                        <td style="text-align: center;">
                            <span class="weight-badge">{{ $staff->pivot->pemberat ?? 1 }}</span>
                        </td>
                        <td>
                            @php
                                $tempoh = '';
                                if($staff->pivot->tarikh_mula) {
                                    $mula = date('d-M-y', strtotime($staff->pivot->tarikh_mula));
                                    $tamat = $staff->pivot->tarikh_tamat ? date('d-M-y', strtotime($staff->pivot->tarikh_tamat)) : '';
                                    $tempoh = $mula . ($tamat ? ' → ' . $tamat : '');
                                }
                            @endphp
                            {{ $tempoh ?: '-' }}
                        </td>
                        <td class="catatan-text" title="{{ $staff->pivot->catatan ?? '' }}">
                            {{ $staff->pivot->catatan ?? '' }}
                        </td>
                        <td>
                            @if($staff->pivot->status == 'aktif')
                                <span class="status-aktif">Aktif</span>
                            @else
                                <span class="status-tamat">Tamat</span>
                            @endif
                        </td>
                        <td style="white-space: nowrap;">
                            <button class="btn-sm btn-warning" 
                                onclick="editAssignment(
                                    '{{ $jawatankuasa->id }}',
                                    '{{ $staff->id }}',
                                    '{{ addslashes($staff->pivot->peranan_dalam_jk) }}',
                                    '{{ $staff->pivot->pemberat ?? 1 }}',
                                    '{{ $staff->pivot->tarikh_mula }}',
                                    '{{ $staff->pivot->tarikh_tamat }}',
                                    '{{ $staff->pivot->status }}',
                                    '{{ addslashes($staff->pivot->catatan) }}'
                                )">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('jawatankuasas.assign.remove', [$jawatankuasa, $staff]) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Confirm remove?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center; padding: 30px;">Tiada staff diassign ke jawatankuasa ini.</p>
        @endif
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL EDIT (dengan Catatan) -->
<!-- ========================================== -->
<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="max-width: 500px; margin: 100px auto; background: white; border-radius: 10px; padding: 20px;">
        <h3 style="margin-top: 0;">Edit Assignment</h3>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Peranan</label>
                <select name="peranan_dalam_jk" id="edit_peranan_dalam_jk" class="form-control" required>
                    <option value="">-- Pilih Peranan --</option>
                    @foreach($perananOptions as $peranan)
                        <option value="{{ $peranan->nama_peranan }}" data-weight="{{ $peranan->default_pemberat }}">
                            {{ $peranan->nama_peranan }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Pemberat (Auto)</label>
                <input type="text" id="edit_pemberat_display" class="form-control" placeholder="Pilih peranan dulu..." disabled readonly style="background:#f8fafc;">
                <input type="hidden" name="pemberat" id="edit_pemberat_hidden" value="">
                <small style="color: #666;">Skala beban tugas jawatan ini (Akan diisi auto).</small>
            </div>
            
            <!-- Tempoh Perlantikan -->
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Tempoh Perlantikan</label>
                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <input type="date" name="tarikh_mula" id="edit_tarikh_mula" class="form-control" required>
                        <small style="color: #666;">Tarikh Mula</small>
                    </div>
                    <div style="flex: 1;">
                        <input type="date" name="tarikh_tamat" id="edit_tarikh_tamat" class="form-control">
                        <small style="color: #666;">Tarikh Tamat (optional)</small>
                    </div>
                </div>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Catatan</label>
                <textarea name="catatan" id="edit_catatan" rows="3" class="form-control" placeholder="Sebarang catatan..."></textarea>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Status</label>
                <select name="status" id="edit_status" class="form-control">
                    <option value="aktif">Aktif</option>
                    <option value="tamat">Tamat</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" style="background: #3498db; color: white; padding: 8px 20px; border: none; border-radius: 6px; cursor: pointer;">Update</button>
                <button type="button" style="background: #95a5a6; color: white; padding: 8px 20px; border: none; border-radius: 6px; cursor: pointer;" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    /* ================= MAIN FORM AUTO-FILL ================= */
    var roleSelect = document.getElementById('peranan_dalam_jk');
    var display = document.getElementById('pemberat_display');
    var hidden = document.getElementById('pemberat_hidden');

    roleSelect.addEventListener('change', function() {
        var selected = this.options[this.selectedIndex];
        var weight = selected.getAttribute('data-weight');
        
        if (weight) {
            display.value = 'Beban: ' + weight;
            hidden.value = weight;
        } else {
            display.value = '';
            hidden.value = '';
        }
    });

    /* ================= EDIT MODAL AUTO-FILL ================= */
    var editRoleSelect = document.getElementById('edit_peranan_dalam_jk');
    var editDisplay = document.getElementById('edit_pemberat_display');
    var editHidden = document.getElementById('edit_pemberat_hidden');

    editRoleSelect.addEventListener('change', function() {
        var selected = this.options[this.selectedIndex];
        var weight = selected.getAttribute('data-weight');
        if (weight) {
            editDisplay.value = 'Beban: ' + weight;
            editHidden.value = weight;
        } else {
            editDisplay.value = '';
            editHidden.value = '';
        }
    });
});

function editAssignment(jkId, staffId, peranan, pemberat, tarikhMula, tarikhTamat, status, catatan) {
    document.getElementById('edit_peranan_dalam_jk').value = peranan;
    var event = new Event('change', { bubbles: true });
    document.getElementById('edit_peranan_dalam_jk').dispatchEvent(event);
    document.getElementById('edit_pemberat_hidden').value = pemberat;
    document.getElementById('edit_pemberat_display').value = 'Beban: ' + pemberat;
    document.getElementById('edit_tarikh_mula').value = tarikhMula || '';
    document.getElementById('edit_tarikh_tamat').value = tarikhTamat || '';
    document.getElementById('edit_catatan').value = catatan || '';
    document.getElementById('edit_status').value = status;
    document.getElementById('editForm').action = '/jawatankuasas/' + jkId + '/assign-update/' + staffId;
    document.getElementById('editModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

window.editAssignment = editAssignment;
window.closeModal = closeModal;

function showCustomRole() {
    document.getElementById('customRoleDiv').style.display = 'block';
}

function hideCustomRole() {
    document.getElementById('customRoleDiv').style.display = 'none';
    document.getElementById('custom_role').value = '';
}

function addCustomRole() {
    var customRole = document.getElementById('custom_role').value.trim();
    if (customRole === '') {
        alert('Sila taip peranan yang ingin ditambah');
        return;
    }
    
    fetch('{{ route("jawatankuasas.add-peranan") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ nama_peranan: customRole })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            var select = document.getElementById('peranan_dalam_jk');
            var option = document.createElement('option');
            option.value = data.nama_peranan;
            option.text = data.nama_peranan;
            option.setAttribute('data-weight', data.default_pemberat || 1);
            option.selected = true;
            select.appendChild(option);
            
            var event = new Event('change', { bubbles: true });
            select.dispatchEvent(event);
            
            hideCustomRole();
            alert('Peranan "' + data.nama_peranan + '" berjaya ditambah!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal menambah peranan. Sila cuba lagi.');
    });
}
</script>

@endsection