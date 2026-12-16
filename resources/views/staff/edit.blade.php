@extends('layouts.app')

@section('title', 'Edit Staff - FSKTM UTHM')
@section('heading', 'Kemaskini Staff')
@section('icon', 'user-edit')

@section('content')
<div class="workload-card">
    <form action="{{ route('staff.update', $staff->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <div>
                <label>Staff ID <span style="color: red;">*</span></label>
                <input type="text" name="staff_id" value="{{ old('staff_id', $staff->staff_id) }}" class="form-control" required>
            </div>
            
            <div>
                <label>No. Staf <span style="color: red;">*</span></label>
                <input type="text" name="no_staf" value="{{ old('no_staf', $staff->no_staf) }}" class="form-control" required>
            </div>
            
            <div>
                <label>Nama Penuh <span style="color: red;">*</span></label>
                <input type="text" name="nama_staff" value="{{ old('nama_staff', $staff->nama_staff) }}" class="form-control" required>
            </div>
            
            <div>
                <label>Email <span style="color: red;">*</span></label>
                <input type="email" name="email" value="{{ old('email', $staff->email) }}" class="form-control" required>
            </div>
            
            <div>
                <label>No. Telefon</label>
                <input type="text" name="no_telefon" value="{{ old('no_telefon', $staff->no_telefon) }}" class="form-control">
            </div>
            
            <div>
                <label>Jawatan <span style="color: red;">*</span></label>
                <input type="text" name="jawatan" value="{{ old('jawatan', $staff->jawatan) }}" class="form-control" required>
            </div>
            
            <div>
                <label>Gelaran</label>
                <select name="gelaran" class="form-control">
                    <option value="">Pilih Gelaran</option>
                    <option value="Prof. Dr." {{ $staff->gelaran == 'Prof. Dr.' ? 'selected' : '' }}>Prof. Dr.</option>
                    <option value="Prof. Madya Dr." {{ $staff->gelaran == 'Prof. Madya Dr.' ? 'selected' : '' }}>Prof. Madya Dr.</option>
                    <option value="Dr." {{ $staff->gelaran == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                    <option value="Ts." {{ $staff->gelaran == 'Ts.' ? 'selected' : '' }}>Ts.</option>
                    <option value="Encik" {{ $staff->gelaran == 'Encik' ? 'selected' : '' }}>Encik</option>
                    <option value="Puan" {{ $staff->gelaran == 'Puan' ? 'selected' : '' }}>Puan</option>
                </select>
            </div>
            
            <div>
                <label>Jenis Staff <span style="color: red;">*</span></label>
                <select name="jenis_staff" class="form-control" required>
                    <option value="">Pilih Jenis Staff</option>
                    <option value="akademik" {{ $staff->jenis_staff == 'akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="sokongan" {{ $staff->jenis_staff == 'sokongan' ? 'selected' : '' }}>Sokongan</option>
                </select>
            </div>
            
            <div>
                <label>Department <span style="color: red;">*</span></label>
                <select name="department_id" class="form-control" required>
                    <option value="">-- Pilih Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $staff->department_id == $dept->id ? 'selected' : '' }}>
                            {{ $dept->nama_department }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label>Bidang Kepakaran</label>
                <input type="text" name="bidang_kepakaran" value="{{ old('bidang_kepakaran', $staff->bidang_kepakaran) }}" class="form-control">
            </div>
            
            <div>
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="aktif" {{ $staff->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="cuti" {{ $staff->status == 'cuti' ? 'selected' : '' }}>Cuti</option>
                    <option value="resigned" {{ $staff->status == 'resigned' ? 'selected' : '' }}>Resigned</option>
                </select>
            </div>
            
            <div>
                <label>Tarikh Mula Kerja <span style="color: red;">*</span></label>
                <input type="date" name="tarikh_mula_kerja" value="{{ old('tarikh_mula_kerja', $staff->tarikh_mula_kerja) }}" class="form-control" required>
            </div>
        </div>
        
        <div style="margin-top: 1rem;">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" class="form-control">{{ old('alamat', $staff->alamat) }}</textarea>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary-custom" style="background: #3498db; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Kemaskini
            </button>
            <a href="{{ route('staff.index') }}" class="btn btn-secondary" style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection