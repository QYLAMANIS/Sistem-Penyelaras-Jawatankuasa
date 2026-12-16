@extends('layouts.app')

@section('title', 'Import Jawatankuasa - FSKTM UTHM')
@section('heading', 'Import Jawatankuasa dari Excel')
@section('icon', 'file-excel')

@section('content')
<div class="workload-card">
    <div style="text-align: center; margin-bottom: 30px;">
        <i class="fas fa-file-excel" style="font-size: 60px; color: #217346;"></i>
        <h3 style="margin-top: 15px;">Import Jawatankuasa dari Excel/CSV</h3>
    </div>

    <!-- Download Template -->
    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
        <h5><i class="fas fa-download"></i> 1. Muat Turun Template</h5>
        <a href="{{ route('jawatankuasas.template') }}" class="btn btn-primary-custom">
            <i class="fas fa-download"></i> Download Template CSV
        </a>
    </div>

    <!-- Upload Form -->
    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
        <h5><i class="fas fa-upload"></i> 2. Muat Naik Fail</h5>
        <form action="{{ route('jawatankuasas.import.process') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" accept=".xlsx,.xls,.csv" required>
    <br><br>
    <button type="submit" class="btn btn-primary-custom">
        <i class="fas fa-upload"></i> Import Data
    </button>
    <a href="{{ route('jawatankuasas.index') }}" class="btn btn-secondary">Batal</a>
</form>
    </div>
</div>
@endsection