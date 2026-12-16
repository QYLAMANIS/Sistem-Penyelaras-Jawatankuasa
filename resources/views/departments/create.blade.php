@extends('layouts.app')

@section('title', 'Tambah Jabatan - FSKTM UTHM')
@section('heading', 'Tambah Jabatan Baru')
@section('icon', 'plus-circle')

@section('content')
<div class="workload-card">
    <form action="{{ route('departments.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 1rem;">
            <label for="kod_department" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Kod Jabatan</label>
            <input type="text" name="kod_department" id="kod_department" class="form-control" required placeholder="Contoh: JKP, JMM">
        </div>
        
        <div style="margin-bottom: 1rem;">
            <label for="nama_department" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nama Jabatan</label>
            <input type="text" name="nama_department" id="nama_department" class="form-control" required placeholder="Contoh: Jabatan Kejuruteraan Perisian">
        </div>
        
     
        
        <div style="margin-bottom: 1rem;">
            <label for="ketua_jabatan" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Ketua Jabatan</label>
            <select name="ketua_jabatan" id="ketua_jabatan" class="form-control">
                <option value="">-- Pilih Ketua Jabatan --</option>
                @foreach($staff as $s)
                    <option value="{{ $s->nama }}">{{ $s->nama }} ({{ $s->staff_id }} - {{ $s->jawatan }})</option>
                @endforeach
            </select>
            <small class="text-muted">Pilih staff yang menjadi ketua jabatan</small>
        </div>
        
        <div style="margin-bottom: 1rem;">
            <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="aktif">Aktif</option>
                <option value="tidak_aktif">Tidak Aktif</option>
            </select>
        </div>
        
        <div style="margin-bottom: 1rem;">
            <label for="deskripsi" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" placeholder="Deskripsi ringkas tentang jabatan"></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary" style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection