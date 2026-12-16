@extends('layouts.app')

@section('title', 'Edit Jabatan - FSKTM UTHM')
@section('heading', 'Kemaskini Jabatan')
@section('icon', 'edit')

@section('content')
<div class="workload-card">
    <form action="{{ route('departments.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Kod Jabatan - tukar kepada kod_department -->
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Kod Jabatan</label>
            <input type="text" name="kod_department" class="form-control" value="{{ old('kod_department', $department->kod_department) }}" required>
        </div>

        <!-- Nama Jabatan - tukar kepada nama_department -->
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nama Jabatan</label>
            <input type="text" name="nama_department" class="form-control" value="{{ old('nama_department', $department->nama_department) }}" required>
        </div>
        
        <!-- Ketua Jabatan Dropdown -->
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Ketua Jabatan</label>
            <select name="ketua_jabatan" class="form-control">
                <option value="">-- Pilih Ketua Jabatan --</option>
                @foreach($staff as $s)
                    <option value="{{ $s->id }}" {{ $department->ketua_jabatan == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_staff }} 
                        @if($s->jawatan) 
                            ({{ $s->jawatan }})
                        @endif
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Pilih staff yang menjadi ketua jabatan</small>
        </div>
        
        <!-- Status -->
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status</label>
            <select name="status" class="form-control">
                <option value="aktif" {{ $department->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="tidak_aktif" {{ $department->status == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        
        <!-- Deskripsi -->
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $department->deskripsi) }}</textarea>
        </div>

        <!-- Butang -->
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary-custom" style="background: #3498db; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Kemaskini
            </button>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary" style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection