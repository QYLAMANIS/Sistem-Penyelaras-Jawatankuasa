@extends('layouts.super_admin')

@section('title', 'Import Pengguna')
@section('heading', 'Import Pengguna')
@section('icon', 'file-import')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>📥 Import Pengguna dari Excel</h4>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                <strong>Format Excel:</strong>
                <ul>
                    <li><strong>nama</strong> - Nama penuh (wajib)</li>
                    <li><strong>email</strong> - Email (wajib)</li>
                </ul>
                <p class="mt-2">
                    🔑 <strong>Password default:</strong> uthm123<br>
                    👤 <strong>Role:</strong> user (staff biasa)
                </p>
                <a href="{{ route('super.users.template') }}" class="btn btn-sm btn-success">
                    📥 Download Template
                </a>
            </div>

            <form method="POST" action="{{ route('super.users.import.process') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Pilih File Excel</label>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    <small class="text-muted">Format: .xlsx, .xls, .csv (Max 2MB)</small>
                </div>
                
                <button type="submit" class="btn btn-primary">📤 Import</button>
                <a href="{{ route('super.users') }}" class="btn btn-secondary">❌ Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection