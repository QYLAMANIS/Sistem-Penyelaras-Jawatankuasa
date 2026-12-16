@extends('layouts.app')

@section('title', 'Tambah Staff - FSKTM UTHM')
@section('heading', 'Tambah Staff Baru')
@section('icon', 'user-plus')

@section('content')
@if($errors->any())
    <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="workload-card">
    <form action="{{ route('staff.store') }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <!-- Staff ID -->
            <div>
                <label for="staff_id" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Staff ID <span style="color: red;">*</span></label>
                <input type="text" name="staff_id" id="staff_id" class="form-control" value="{{ old('staff_id') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>
            
   
            
            <!-- Nama Staff - tukar dari 'nama' ke 'nama_staff' -->
            <div>
                <label for="nama_staff" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nama Penuh <span style="color: red;">*</span></label>
                <input type="text" name="nama_staff" id="nama_staff" class="form-control" value="{{ old('nama_staff') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>
            
            <!-- Email -->
            <div>
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Email <span style="color: red;">*</span></label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>
            
            <!-- No Telefon -->
            <div>
                <label for="no_telefon" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">No. Telefon</label>
                <input type="text" name="no_telefon" id="no_telefon" class="form-control" value="{{ old('no_telefon') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <!-- Jawatan -->
            <div>
                <label for="jawatan" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Jawatan <span style="color: red;">*</span></label>
                <input type="text" name="jawatan" id="jawatan" class="form-control" value="{{ old('jawatan') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>
            
            <!-- Gelaran -->
            <div>
                <label for="gelaran" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Gelaran</label>
                <select name="gelaran" id="gelaran" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Pilih Gelaran</option>
                    <option value="Prof. Dr." {{ old('gelaran') == 'Prof. Dr.' ? 'selected' : '' }}>Prof. Dr.</option>
                    <option value="Prof. Madya Dr." {{ old('gelaran') == 'Prof. Madya Dr.' ? 'selected' : '' }}>Prof. Madya Dr.</option>
                    <option value="Dr." {{ old('gelaran') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                    <option value="Ts." {{ old('gelaran') == 'Ts.' ? 'selected' : '' }}>Ts.</option>
                    <option value="Encik" {{ old('gelaran') == 'Encik' ? 'selected' : '' }}>Encik</option>
                    <option value="Puan" {{ old('gelaran') == 'Puan' ? 'selected' : '' }}>Puan</option>
                    <option value="Cik" {{ old('gelaran') == 'Cik' ? 'selected' : '' }}>Cik</option>
                </select>
            </div>
            
            <!-- Jenis Staff - Add this new field -->
            <div>
                <label for="jenis_staff" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Jenis Staff <span style="color: red;">*</span></label>
                <select name="jenis_staff" id="jenis_staff" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
                    <option value="">Pilih Jenis Staff</option>
                    <option value="akademik" {{ old('jenis_staff') == 'akademik' ? 'selected' : '' }}>Akademik (Pensyarah)</option>
                    <option value="sokongan" {{ old('jenis_staff') == 'sokongan' ? 'selected' : '' }}>Sokongan (Pentadbiran)</option>
                </select>
            </div>
            
            <!-- Department -->
            <div>
                <label for="department_id" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Jabatan <span style="color: red;">*</span></label>
                <select name="department_id" id="department_id" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
                    <option value="">Pilih Jabatan</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->nama_department }} ({{ $dept->kod_department }})</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Bidang Kepakaran -->
            <div>
                <label for="bidang_kepakaran" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Bidang Kepakaran</label>
                <input type="text" name="bidang_kepakaran" id="bidang_kepakaran" class="form-control" value="{{ old('bidang_kepakaran') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <!-- Status -->
            <div>
                <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status <span style="color: red;">*</span></label>
                <select name="status" id="status" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="cuti" {{ old('status') == 'cuti' ? 'selected' : '' }}>Cuti</option>
                    <option value="resigned" {{ old('status') == 'resigned' ? 'selected' : '' }}>Resigned</option>
                </select>
            </div>
    
        </div>
        
        <!-- Alamat -->
        <div style="margin-top: 1rem;">
            <label for="alamat" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Alamat</label>
            <textarea name="alamat" id="alamat" rows="3" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">{{ old('alamat') }}</textarea>
        </div>
        
        <!-- Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('staff.index') }}" class="btn btn-secondary" style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection