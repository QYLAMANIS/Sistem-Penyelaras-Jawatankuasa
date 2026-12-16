@extends('layouts.super_admin')

@section('title', 'Tambah Pengguna')
@section('heading', 'Tambah Pengguna')
@section('icon', 'user-plus')

@section('content')
<div class="container-fluid py-5"> <!-- py-5 untuk bagi ruang atas bawah -->
    <!-- Tambah justify-content-center di bawah -->
    <div class="row justify-content-center"> 
        
        <!-- Kita guna col-lg-6 supaya saiz card nampak 'sedang-elok' di tengah -->
        <div class="col-11 col-md-9 col-lg-6"> 
            
            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 p-md-5"> <!-- Lebih padding untuk nampak eksklusif -->
                    
                    <div class="d-flex align-items-center mb-4">
                        <div style="width: 45px; height: 45px; background: #eef2ff; color: #284ED7; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <i class="fas fa-user-plus fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="font-weight: 700; color: #00153D;">Tambah Pengguna Baru</h5>
                            <small class="text-muted">Sila isi maklumat akaun di bawah</small>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('super.users.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold" style="font-size: 0.85rem; color: #555;">NAMA PENUH</label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                style="font-size: 0.95rem; border-radius: 12px; border: 1px solid #e0e0e0; background-color: #fcfcfc;" 
                                placeholder="Contoh: Dr. Ahmad Bin Md Yusof" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold" style="font-size: 0.85rem; color: #555;">ALAMAT EMAIL</label>
                            <input type="email" name="email" class="form-control form-control-lg" 
                                style="font-size: 0.95rem; border-radius: 12px; border: 1px solid #e0e0e0; background-color: #fcfcfc;" 
                                placeholder="contoh@uthm.edu.my" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold" style="font-size: 0.85rem; color: #555;">PERANAN (ROLE)</label>
                            <select name="role" class="form-select form-select-lg" 
                                style="font-size: 0.95rem; border-radius: 12px; border: 1px solid #e0e0e0; background-color: #fcfcfc;" required>
                                <option value="user">User (Staff Biasa)</option>
                                <option value="admin">Admin</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>

                        <div class="mb-4 p-3 rounded-3" style="background-color: #f8f9fa; border-left: 5px solid #284ED7;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle text-primary me-2"></i>
                                <span style="font-size: 0.85rem; color: #666;">Kata laluan lalai: <strong>password123</strong></span>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                            <a href="{{ route('super.users') }}" class="btn btn-light px-4 py-2 fw-bold" style="border-radius: 10px; color: #888;">Batal</a>
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" style="background: #284ED7; border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(40, 78, 215, 0.2);">
                                <i class="fas fa-save me-2"></i> Simpan Pengguna
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection