@extends('layouts.app')

@section('title', 'Edit Jawatankuasa - FSKTM UTHM')
@section('heading', 'Kemaskini Jawatankuasa')
@section('icon', 'edit')

@section('content')
<div class="workload-card">
    <form action="{{ route('committees.update', $committee->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <div>
                <label for="kod_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Kod Jawatankuasa</label>
                <input type="text" name="kod_jawatankuasa" id="kod_jawatankuasa" class="form-control" 
                       value="{{ old('kod_jawatankuasa', $committee->kod_jawatankuasa) }}" required>
            </div>
            
            <div>
                <label for="nama_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nama Jawatankuasa</label>
                <input type="text" name="nama_jawatankuasa" id="nama_jawatankuasa" class="form-control" 
                       value="{{ old('nama_jawatankuasa', $committee->nama_jawatankuasa) }}" required>
            </div>
            
            <div>
                <label for="kategori" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Kategori</label>
                <select name="kategori" id="kategori" class="form-control">
                    <option value="">Pilih Kategori</option>
                    <option value="Tetap" {{ $committee->kategori == 'Tetap' ? 'selected' : '' }}>Tetap</option>
                    <option value="Sementara" {{ $committee->kategori == 'Sementara' ? 'selected' : '' }}>Sementara</option>
                    <option value="Khas" {{ $committee->kategori == 'Khas' ? 'selected' : '' }}>Khas</option>
                </select>
            </div>
            
            <div>
                <label for="bidang" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Bidang</label>
                <select name="bidang" id="bidang" class="form-control">
                    <option value="">Pilih Bidang</option>
                    <option value="Akademik" {{ $committee->bidang == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="Penyelidikan" {{ $committee->bidang == 'Penyelidikan' ? 'selected' : '' }}>Penyelidikan</option>
                    <option value="HEP" {{ $committee->bidang == 'HEP' ? 'selected' : '' }}>HEP</option>
                    <option value="Pentadbiran" {{ $committee->bidang == 'Pentadbiran' ? 'selected' : '' }}>Pentadbiran</option>
                    <option value="Kewangan" {{ $committee->bidang == 'Kewangan' ? 'selected' : '' }}>Kewangan</option>
                    <option value="Keselamatan" {{ $committee->bidang == 'Keselamatan' ? 'selected' : '' }}>Keselamatan</option>
                </select>
            </div>
            
            <div>
                <label for="pemberat" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Pemberat Beban Kerja</label>
                <select name="pemberat" id="pemberat" class="form-control">
                    <option value="0" {{ $committee->pemberat == 0 ? 'selected' : '' }}>Tiada Pemberat (0)</option>
                    <option value="1" {{ $committee->pemberat == 1 ? 'selected' : '' }}>1 - Ringan</option>
                    <option value="2" {{ $committee->pemberat == 2 ? 'selected' : '' }}>2 - Sederhana Ringan</option>
                    <option value="3" {{ $committee->pemberat == 3 ? 'selected' : '' }}>3 - Sederhana Berat</option>
                    <option value="4" {{ $committee->pemberat == 4 ? 'selected' : '' }}>4 - Berat</option>
                    <option value="5" {{ $committee->pemberat == 5 ? 'selected' : '' }}>5 - Sangat Berat</option>
                </select>
                <small class="text-muted">Pilih tahap beban kerja untuk jawatankuasa ini</small>
            </div>
            
            <div>
                <label for="pengerusi" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Pengerusi</label>
                <input type="text" name="pengerusi" id="pengerusi" class="form-control" 
                       value="{{ old('pengerusi', $committee->pengerusi) }}">
            </div>
            
            <div>
                <label for="setiausaha" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Setiausaha</label>
                <input type="text" name="setiausaha" id="setiausaha" class="form-control" 
                       value="{{ old('setiausaha', $committee->setiausaha) }}">
            </div>
            
            <div>
                <label for="tarikh_penubuhan" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Tarikh Penubuhan</label>
                <input type="date" name="tarikh_penubuhan" id="tarikh_penubuhan" class="form-control" 
                       value="{{ old('tarikh_penubuhan', $committee->tarikh_penubuhan) }}">
            </div>
            
            <div>
                <label for="tarikh_tamat" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Tarikh Tamat</label>
                <input type="date" name="tarikh_tamat" id="tarikh_tamat" class="form-control" 
                       value="{{ old('tarikh_tamat', $committee->tarikh_tamat) }}">
            </div>
            
            <div>
                <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="aktif" {{ $committee->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ $committee->status == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
        </div>
        
        <div style="margin-top: 1rem;">
            <label for="peranan" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Peranan</label>
            <textarea name="peranan" id="peranan" rows="3" class="form-control">{{ old('peranan', $committee->peranan) }}</textarea>
        </div>
        
        <div style="margin-top: 1rem;">
            <label for="objektif" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Objektif</label>
            <textarea name="objektif" id="objektif" rows="3" class="form-control">{{ old('objektif', $committee->objektif) }}</textarea>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary-custom" style="background: #3498db; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Kemaskini
            </button>
            <a href="{{ route('committees.index') }}" class="btn btn-secondary" style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection