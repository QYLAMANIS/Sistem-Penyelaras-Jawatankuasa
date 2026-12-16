@extends('layouts.app')

@section('title', 'Edit Jawatankuasa - FSKTM UTHM')
@section('heading', 'Kemaskini Jawatankuasa')
@section('icon', 'edit')

@section('content')
<div class="workload-card">
    <form action="{{ route('jawatankuasas.update', $jawatankuasa->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <!-- Kod Jawatankuasa -->
            <div>
                <label for="kod_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Kod Jawatankuasa <span style="color: red;">*</span>
                </label>
                <input type="text" name="kod_jawatankuasa" id="kod_jawatankuasa" 
                       value="{{ old('kod_jawatankuasa', $jawatankuasa->kod_jawatankuasa) }}" 
                       class="form-control" required
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                @error('kod_jawatankuasa')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Nama Jawatankuasa -->
            <div>
                <label for="nama_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Nama Jawatankuasa <span style="color: red;">*</span>
                </label>
                <input type="text" name="nama_jawatankuasa" id="nama_jawatankuasa" 
                       value="{{ old('nama_jawatankuasa', $jawatankuasa->nama_jawatankuasa) }}" 
                       class="form-control" required
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                @error('nama_jawatankuasa')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Group / Portfolio -->
            <div>
                <label for="group" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Group / Portfolio <span style="color: red;">*</span>
                </label>
                <select name="group" id="group" class="form-control" required
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Pilih Group</option>
                    <option value="PENGURUSI DEKAN" {{ old('group', $jawatankuasa->group ?? '') == 'PENGURUSI DEKAN' ? 'selected' : '' }}>
                        PENGURUSI DEKAN
                    </option>
                    <option value="TIMBALAN DEKAN (Akademik & Antarabangsa)" {{ old('group', $jawatankuasa->group ?? '') == 'TIMBALAN DEKAN (Akademik & Antarabangsa)' ? 'selected' : '' }}>
                        TIMBALAN DEKAN (Akademik & Antarabangsa)
                    </option>
                    <option value="TIMBALAN DEKAN PPP" {{ old('group', $jawatankuasa->group ?? '') == 'TIMBALAN DEKAN PPP' ? 'selected' : '' }}>
                        TIMBALAN DEKAN PPP
                    </option>
                    <option value="TIMBALAN DEKAN (HEPA)" {{ old('group', $jawatankuasa->group ?? '') == 'TIMBALAN DEKAN (HEPA)' ? 'selected' : '' }}>
                        TIMBALAN DEKAN (HEPA)
                    </option>
                    <option value="UMUM (Pusat Penyelidikan)" {{ old('group', $jawatankuasa->group ?? '') == 'UMUM (Pusat Penyelidikan)' ? 'selected' : '' }}>
                        UMUM (Pusat Penyelidikan)
                    </option>
                </select>
                @error('group')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Peringkat Jawatankuasa -->
            <div>
                <label for="peringkat_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Peringkat Jawatankuasa <span style="color: red;">*</span>
                </label>
                <select name="peringkat_jawatankuasa" id="peringkat_jawatankuasa" class="form-control" required
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Pilih Peringkat</option>
                    <option value="Universiti" {{ old('peringkat_jawatankuasa', $jawatankuasa->peringkat_jawatankuasa ?? '') == 'Universiti' ? 'selected' : '' }}>Universiti</option>
                    <option value="Fakulti" {{ old('peringkat_jawatankuasa', $jawatankuasa->peringkat_jawatankuasa ?? '') == 'Fakulti' ? 'selected' : '' }}>Fakulti</option>
                    <option value="Jabatan" {{ old('peringkat_jawatankuasa', $jawatankuasa->peringkat_jawatankuasa ?? '') == 'Jabatan' ? 'selected' : '' }}>Jabatan</option>
                    <option value="Pusat" {{ old('peringkat_jawatankuasa', $jawatankuasa->peringkat_jawatankuasa ?? '') == 'Pusat' ? 'selected' : '' }}>Pusat</option>
                </select>
                @error('peringkat_jawatankuasa')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Pemberat Jawatankuasa (Skala 1-10) -->
            <div>
                <label for="pemberat_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                    Pemberat Jawatankuasa <span style="color: red;">*</span>
                </label>
              <select name="pemberat_jawatankuasa" id="pemberat_jawatankuasa" class="form-control" required
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Pilih Pemberat (1-10)</option>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('pemberat_jawatankuasa', $jawatankuasa->pemberat_jawatankuasa ?? '') == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('pemberat_jawatankuasa')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Status -->
            <div>
                <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status</label>
                <select name="status" id="status" class="form-control"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="aktif" {{ old('status', $jawatankuasa->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ old('status', $jawatankuasa->status ?? '') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>
        </div>
        
 <!-- Bidang Tugas (Full width) -->
        <div style="margin-top: 1rem;">
            <label for="bidang_tugas" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
                Bidang Tugas
            </label>
           <textarea name="bidang_tugas" id="bidang_tugas" rows="6" class="form-control"
          style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;" 
          placeholder="Senaraikan bidang tugas dan tanggungjawab jawatankuasa">{{ old('bidang_tugas', $jawatankuasa->bidang_tugas ?? '') }}</textarea>
            @error('bidang_tugas')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>
        
        <!-- Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary" 
                    style="background: #3498db; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Kemaskini
            </button>
            <a href="{{ route('jawatankuasas.index') }}" class="btn btn-secondary" 
               style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection