@extends('layouts.app')

@section('title', 'Jenis Jawatan - FSKTM UTHM')
@section('heading', isset($filteredJawatankuasa) && $filteredJawatankuasa ? 'Peranan Jawatan: ' . $filteredJawatankuasa->nama_jawatankuasa : 'Pengurusan Jenis Jawatan')
@section('icon', 'tags')

@section('content')
<style>
    .card-custom {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .badge-jk {
        background: #e8f4fd;
        color: #3498db;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        display: inline-block;
        margin: 2px 4px 2px 0;
    }

    .checkbox-group {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 12px;
        max-height: 200px;
        overflow-y: auto;
    }

    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
        cursor: pointer;
        transition: 0.2s;
    }

    .checkbox-group label:hover {
        background: #f8f9fa;
        padding-left: 8px;
        border-radius: 6px;
    }

    .checkbox-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #3498db;
    }

    .btn-sm {
        padding: 6px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-edit {
        background: #ffc107;
        color: #212529;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-primary {
        background: #3498db;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-success {
        background: #27ae60;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-secondary {
        background: #95a5a6;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #ddd;
        border-radius: 10px;
        font-size: 14px;
    }

    .form-control:focus {
        outline: none;
        border-color: #3498db;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
    }

    .modal-content {
        max-width: 600px;
        margin: 60px auto;
        background: white;
        border-radius: 16px;
        padding: 30px;
    }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom th {
        background: #f8fafc;
        padding: 12px 10px;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
    }

    .table-custom td {
        padding: 12px 10px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .table-custom tr:hover {
        background: #f8fafc;
    }

    @media (max-width: 768px) {
        .table-custom {
            font-size: 13px;
        }
        .table-custom th, .table-custom td {
            padding: 8px 6px;
        }
        .modal-content {
            margin: 20px;
            padding: 20px;
        }
    }
</style>

<!-- ALERT -->
@if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 14px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #28a745;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: #f8d7da; color: #721c24; padding: 14px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #dc3545;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

<div class="card-custom">
    <!-- HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
        <div>
            <h3 style="margin: 0;"><i class="fas fa-tags"></i> Senarai Jenis Jawatan</h3>
            <p style="margin: 5px 0 0 0; color: #7f8c8d;">Urus jawatan dan perkaitkan dengan jawatankuasa</p>
        </div>
        <button onclick="openAddModal()" class="btn-success">
            <i class="fas fa-plus"></i> Tambah Jawatan
        </button>
    </div>

    
    <!-- TABLE -->
    @if($jenisJawatans->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="min-width: 150px;">Nama Jawatan</th>
                    <th style="width: 80px;">Beban</th>
                    <th>Jawatankuasa</th>
                    <th style="width: 120px; text-align: center;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jenisJawatans as $index => $jawatan)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $jawatan->nama_peranan }}</strong></td>
                    <td style="text-align: center;">
                        <span style="background: #f39c12; color: white; padding: 2px 12px; border-radius: 20px; font-size: 13px;">
                            {{ $jawatan->default_pemberat }}
                        </span>
                    </td>
                   <td>
    @php
        // Kalau page sedang di-filter ke JK tertentu, papar HANYA JK tu
        // Kalau tidak (view semua), papar semua JK yang linked
        $jkToShow = isset($filteredJawatankuasa) && $filteredJawatankuasa 
            ? $jawatan->jawatankuasas->where('id', $filteredJawatankuasa->id)
            : $jawatan->jawatankuasas;
    @endphp
    @if($jkToShow->count() > 0)
        @foreach($jkToShow as $jk)
            <span class="badge-jk">{{ $jk->nama_jawatankuasa }}</span>
        @endforeach
        @if(isset($filteredJawatankuasa) && $filteredJawatankuasa && $jawatan->jawatankuasas->count() > 1)
            <span style="color: #95a5a6; font-size: 11px;">
                (+{{ $jawatan->jawatankuasas->count() - 1 }} JK lain)
            </span>
        @endif
    @else
        <span style="color: #95a5a6; font-size: 13px;">Tiada jawatankuasa</span>
    @endif
</td>
                    <td style="text-align: center; white-space: nowrap;">
                        <button class="btn-sm btn-edit" onclick="editJawatan({{ $jawatan->id }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('jenis-jawatan.destroy', $jawatan->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-sm btn-delete" onclick="return confirm('Confirm delete?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 15px; color: #7f8c8d; font-size: 14px;">
        <i class="fas fa-list"></i> Jumlah: <strong>{{ $jenisJawatans->count() }}</strong> jenis jawatan
    </div>
    @else
        <div style="text-align: center; padding: 50px; background: #f8f9fa; border-radius: 12px;">
            <i class="fas fa-tags" style="font-size: 48px; color: #bdc3c7;"></i>
            <h4 style="margin-top: 15px;">Tiada jenis jawatan</h4>
            <p style="color: #7f8c8d;">Klik "Tambah Jawatan" untuk mula menambah</p>
        </div>
    @endif
</div>

<!-- ========================================== -->
<!-- MODAL TAMBAH / EDIT -->
<!-- ========================================== -->
<div id="jawatanModal" class="modal-overlay">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 id="modalTitle" style="margin: 0;"><i class="fas fa-plus-circle"></i> Tambah Jawatan</h3>
            <button onclick="closeModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #95a5a6;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="jawatanForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="id" id="editId">

            <!-- Nama Jawatan -->
    <!-- Nama Jawatan -->
<div style="margin-bottom: 16px;">
    <label style="display: block; margin-bottom: 6px; font-weight: 600;">Nama Jawatan <span style="color: red;">*</span></label>
    <input type="text" name="nama_peranan" id="nama_peranan" class="form-control" 
           placeholder="Pilih atau taip nama jawatan baru..." list="rolesDatalist" required autocomplete="off">
    <datalist id="rolesDatalist">
        @foreach($existingRoleNames as $role)
            <option value="{{ $role }}">
        @endforeach
    </datalist>
    <small style="color: #7f8c8d;">Pilih dari senarai sedia ada, atau taip nama jawatan baru</small>
</div>

            <!-- Nilai Beban -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 600;">Nilai Beban <span style="color: red;">*</span></label>
                <input type="number" name="default_pemberat" id="default_pemberat" class="form-control" 
                       placeholder="1-6" min="1" max="6" required>
                <small style="color: #7f8c8d;">Skala beban tugas (1 = paling rendah, 6 = paling tinggi)</small>
            </div>

            <!-- Pilih Jawatankuasa -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 600;">Pilih Jawatankuasa</label>
                <div style="display: flex; gap: 10px; margin-bottom: 8px; flex-wrap: wrap;">
                    <button type="button" onclick="selectAll()" style="padding: 4px 12px; border: 1px solid #3498db; border-radius: 6px; background: #e8f4fd; color: #3498db; cursor: pointer; font-size: 12px;">
                        <i class="fas fa-check-double"></i> Pilih Semua
                    </button>
                    <button type="button" onclick="deselectAll()" style="padding: 4px 12px; border: 1px solid #95a5a6; border-radius: 6px; background: #ecf0f1; color: #7f8c8d; cursor: pointer; font-size: 12px;">
                        <i class="fas fa-times"></i> Nyahpilih Semua
                    </button>
                </div>
                <div class="checkbox-group" id="checkboxGroup">
                    @foreach($allJawatankuasa as $jk)
                    <label>
                        <input type="checkbox" name="jawatankuasa_ids[]" value="{{ $jk->id }}" class="jk-checkbox">
                        {{ $jk->nama_jawatankuasa }}
                    </label>
                    @endforeach
                </div>
                <small style="color: #7f8c8d;">Pilih jawatankuasa yang berkaitan dengan jawatan ini</small>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i> <span id="submitText">Simpan</span>
                </button>
                <button type="button" onclick="closeModal()" class="btn-secondary">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- JAVASCRIPT -->
<!-- ========================================== -->
<script>
const currentJawatankuasaFilter = "{{ request('jawatankuasa') }}";

document.addEventListener('DOMContentLoaded', function() {
    // Search auto-submit
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        let timeout;
        searchInput.addEventListener('keyup', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                this.form.submit();
            }, 500);
        });
    }
});

function openAddModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Tambah Jawatan';
    document.getElementById('submitText').innerText = 'Simpan';
    document.getElementById('jawatanForm').action = '{{ route("jenis-jawatan.store") }}';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('editId').value = '';
    document.getElementById('nama_peranan').value = '';
    document.getElementById('default_pemberat').value = '';
    document.querySelectorAll('.jk-checkbox').forEach(cb => {
        cb.checked = (currentJawatankuasaFilter && cb.value === currentJawatankuasaFilter);
    });
    document.getElementById('jawatanModal').style.display = 'block';
}

function editJawatan(id) {
    fetch('{{ url("jenis-jawatan") }}/' + id + '/edit')
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Jawatan';
            document.getElementById('submitText').innerText = 'Kemas Kini';
            document.getElementById('jawatanForm').action = '{{ url("jenis-jawatan") }}/' + id;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('editId').value = data.id;
            document.getElementById('nama_peranan').value = data.nama_peranan;
            document.getElementById('default_pemberat').value = data.default_pemberat;
            
            // Checkbox
            document.querySelectorAll('.jk-checkbox').forEach(cb => {
                cb.checked = data.selected_jawatankuasa.includes(parseInt(cb.value));
            });
            
            document.getElementById('jawatanModal').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal memuat data. Sila cuba lagi.');
        });
}

function closeModal() {
    document.getElementById('jawatanModal').style.display = 'none';
}

function selectAll() {
    document.querySelectorAll('.jk-checkbox').forEach(cb => cb.checked = true);
}

function deselectAll() {
    document.querySelectorAll('.jk-checkbox').forEach(cb => cb.checked = false);
}

// Click outside modal to close
document.getElementById('jawatanModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>

@endsection