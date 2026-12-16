@extends('layouts.app')

@section('title', 'Tambah Jawatankuasa - FSKTM UTHM')
@section('heading', 'Tambah Jawatankuasa Baru')
@section('icon', 'plus-circle')

@section('content')
<div class="workload-card">
    <form action="{{ route('jawatankuasas.store') }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <!-- Kod Jawatankuasa -->
            <div>
                <label for="kod_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Kod Jawatankuasa <span style="color: red;">*</span>
                </label>
                <input type="text" name="kod_jawatankuasa" id="kod_jawatankuasa" class="form-control" 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" 
                       required placeholder="Contoh: JK001, JK002" value="{{ old('kod_jawatankuasa') }}">
                @error('kod_jawatankuasa')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Nama Jawatankuasa -->
            <div>
                <label for="nama_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Nama Jawatankuasa <span style="color: red;">*</span>
                </label>
                <input type="text" name="nama_jawatankuasa" id="nama_jawatankuasa" class="form-control" 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" 
                       required placeholder="Nama jawatankuasa" value="{{ old('nama_jawatankuasa') }}">
                @error('nama_jawatankuasa')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Group / Portfolio -->
            <div>
                <label for="group" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Portfolio <span style="color: red;">*</span>
                </label>
                <select name="group" id="group" class="form-control" 
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required>
                    <option value="">Pilih Group</option>
                    <option value="PENGURUSI DEKAN" {{ old('group') == 'PENGURUSI DEKAN' ? 'selected' : '' }}>
                        PENGURUSI DEKAN
                    </option>
                    <option value="TIMBALAN DEKAN (Akademik & Antarabangsa)" {{ old('group') == 'TIMBALAN DEKAN (Akademik & Antarabangsa)' ? 'selected' : '' }}>
                        TIMBALAN DEKAN (Akademik & Antarabangsa)
                    </option>
                    <option value="TIMBALAN DEKAN (PPP)" {{ old('group') == 'TIMBALAN DEKAN (PPP)' ? 'selected' : '' }}>
                        TIMBALAN DEKAN (PPP)
                    </option>
                    <option value="TIMBALAN DEKAN (HEPA)" {{ old('group') == 'TIMBALAN DEKAN (HEPA)' ? 'selected' : '' }}>
                        TIMBALAN DEKAN (HEPA)
                    </option>
                    <option value="UMUM (Pusat Penyelidikan)" {{ old('group') == 'UMUM (Pusat Penyelidikan)' ? 'selected' : '' }}>
                        UMUM (Pusat Penyelidikan)
                    </option>
                </select>
                @error('group')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Kategori -->
            <div>
                <label for="kategori" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Kategori</label>
                <select name="kategori" id="kategori" class="form-control" 
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Pilih Kategori</option>
                    <option value="Tetap" {{ old('kategori') == 'Tetap' ? 'selected' : '' }}>Tetap</option>
                    <option value="Sementara" {{ old('kategori') == 'Sementara' ? 'selected' : '' }}>Sementara</option>
                    <option value="Khas" {{ old('kategori') == 'Khas' ? 'selected' : '' }}>Khas</option>
                </select>
                @error('kategori')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Pemberat Beban Kerja -->
            <div>
                <label for="pemberat" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Pemberat Jawatankuasa</label>
                <select name="pemberat" id="pemberat" class="form-control" 
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="0" {{ old('pemberat') == 0 ? 'selected' : '' }}>Tiada Pemberat (0)</option>
                    <option value="1" {{ old('pemberat') == 1 ? 'selected' : '' }}>1 - Ringan</option>
                    <option value="2" {{ old('pemberat') == 2 ? 'selected' : '' }}>2 - Sederhana Ringan</option>
                    <option value="3" {{ old('pemberat') == 3 ? 'selected' : '' }}>3 - Sederhana Berat</option>
                    <option value="4" {{ old('pemberat') == 4 ? 'selected' : '' }}>4 - Berat</option>
                    <option value="5" {{ old('pemberat') == 5 ? 'selected' : '' }}>5 - Sangat Berat</option>
                </select>
                <small class="text-muted">Pilih tahap beban kerja untuk jawatankuasa ini</small>
                @error('pemberat')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Status -->
            <div>
                <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status Jawatankuasa</label>
                <select name="status" id="status" class="form-control" 
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
        </div>
        
        <!-- Peranan (Full width) -->
        <div style="margin-top: 1rem;">
            <label for="peranan" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Peranan</label>
            <textarea name="peranan" id="peranan" rows="4" class="form-control" 
                      style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;" 
                      placeholder="Peranan dan tanggungjawab jawatankuasa">{{ old('peranan') }}</textarea>
            @error('peranan')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>
        
        <!-- Objektif (Full width) -->
        <div style="margin-top: 1rem;">
            <label for="objektif" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Objektif</label>
            <textarea name="objektif" id="objektif" rows="4" class="form-control" 
                      style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;" 
                      placeholder="Objektif penubuhan jawatankuasa">{{ old('objektif') }}</textarea>
            @error('objektif')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>
        
        <!-- Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary-custom" 
                    style="background: #27ae60; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('jawatankuasas.index') }}" class="btn btn-secondary" 
               style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection