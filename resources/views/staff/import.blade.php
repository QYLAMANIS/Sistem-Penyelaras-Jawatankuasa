@extends('layouts.app')

@section('title', 'Import Staff - FSKTM UTHM')
@section('heading', 'Import Data Staff dari Excel')
@section('icon', 'file-excel')

@section('content')
@if(session('error'))
    <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('error') }}
    </div>
@endif


<div class="workload-card">
    <div style="text-align: center; margin-bottom: 30px;">
        <i class="fas fa-file-excel" style="font-size: 60px; color: #217346;"></i>
        <h3 style="margin-top: 15px;">Import Staff dari Excel/CSV</h3>
        <p style="color: #666;">Muat naik fail Excel (xlsx, xls) atau CSV untuk import data staff secara bulk</p>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
        <h5><i class="fas fa-download"></i> 1. Muat Turun Template</h5>
        <p>Download template Excel untuk memudahkan anda menyediakan data</p>
        <a href="{{ route('staff.template') }}" class="btn btn-primary-custom" style="background: #217346; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">
            <i class="fas fa-download"></i> Download Template CSV
        </a>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
        <h5><i class="fas fa-upload"></i> 2. Muat Naik Fail</h5>
        <p>Pilih fail Excel/CSV yang telah diisi dengan data staff</p>
        
        <form action="{{ route('staff.import.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 15px;">
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px; width: 100%;">
                <small style="color: #666;">Format yang dibenarkan: .xlsx, .xls, .csv (Max: 2MB)</small>
            </div>
            
            <button type="submit" class="btn btn-primary-custom" style="background: #3498db; color: white; padding: 10px 30px; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-upload"></i> Import Data
            </button>
            <a href="{{ route('staff.index') }}" class="btn btn-secondary" style="background: #95a5a6; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-times"></i> Batal
            </a>
        </form>
    </div>

@endsection

