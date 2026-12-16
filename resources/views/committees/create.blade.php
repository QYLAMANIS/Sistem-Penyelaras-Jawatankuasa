@extends('layouts.app')

@section('title', 'Tambah Jawatankuasa - FSKTM UTHM')
@section('heading', 'Tambah Jawatankuasa Baru')
@section('icon', 'plus-circle')

@section('content')
<div class="workload-card">
    <form action="{{ route('committees.store') }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <div>
                <label for="kod_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Kod Jawatankuasa</label>
                <input type="text" name="kod_jawatankuasa" id="kod_jawatankuasa" class="form-control" required placeholder="Contoh: JK001">
            </div>
            
            <div>
                <label for="nama_jawatankuasa" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nama Jawatankuasa</label>
                <input type="text" name="nama_jawatankuasa" id="nama_jawatankuasa" class="form-control" required>
            </div>
            
            <div>
                <label for="kategori" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Kategori</label>
                <select name="kategori" id="kategori" class="form-control">
                    <option value="">Pilih Kategori</option>
                    <option value="Tetap">Tetap</option>
                    <option value="Sementara">Sementara</option>
                    <option value="Khas">Khas</option>
                </select>
            </div>
            
            <div>
                <label for="bidang" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Bidang</label>
                <select name="bidang" id="bidang" class="form-control">
                    <option value="">Pilih Bidang</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Penyelidikan">Penyelidikan</option>
                    <option value="HEP">HEP</option>
                    <option value="Pentadbiran">Pentadbiran</option>
                </select>
            </div>
            
            <div>
                <label for="pemberat" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Pemberat Beban Kerja</label>
                <select name="pemberat" id="pemberat" class="form-control">
                    <option value="0">Tiada Pemberat (0)</option>
                    <option value="1">1 - Ringan</option>
                    <option value="2">2 - Sederhana Ringan</option>
                    <option value="3">3 - Sederhana Berat</option>
                    <option value="4">4 - Berat</option>
                    <option value="5">5 - Sangat Berat</option>
                </select>
            </div>
            
            <div>
                <label for="pengerusi" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Pengerusi</label>
                <input type="text" name="pengerusi" id="pengerusi" class="form-control">
            </div>
            
            <div>
                <label for="setiausaha" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Setiausaha</label>
                <input type="text" name="setiausaha" id="setiausaha" class="form-control">
            </div>
            
            <div>
                <label for="tarikh_penubuhan" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Tarikh Penubuhan</label>
                <input type="date" name="tarikh_penubuhan" id="tarikh_penubuhan" class="form-control">
            </div>
            
            <div>
                <label for="tarikh_tamat" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Tarikh Tamat</label>
                <input type="date" name="tarikh_tamat" id="tarikh_tamat" class="form-control">
            </div>
            
            <div>
                <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="aktif">Aktif</option>
                    <option value="tidak_aktif">Tidak Aktif</option>
                </select>
            </div>
        </div>
        
        <div style="margin-top: 1rem;">
            <label for="peranan" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Peranan</label>
            <textarea name="peranan" id="peranan" rows="3" class="form-control"></textarea>
        </div>
        
        <div style="margin-top: 1rem;">
            <label for="objektif" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Objektif</label>
            <textarea name="objektif" id="objektif" rows="3" class="form-control"></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary-custom" style="background: #27ae60; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('committees.index') }}" class="btn btn-secondary" style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection