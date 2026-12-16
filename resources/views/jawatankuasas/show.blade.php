@extends('layouts.app')

@section('title', 'Detail Jawatankuasa - FSKTM UTHM')
@section('heading', 'Detail Jawatankuasa')
@section('icon', 'users')

@section('content')
<div class="workload-card">
    <h3>{{ $jawatankuasa->nama_jawatankuasa }}</h3>
    <p><strong>Kod:</strong> {{ $jawatankuasa->kod_jawatankuasa }}</p>
    <p><strong>Kategori:</strong> {{ $jawatankuasa->kategori ?? '-' }}</p>
    <p><strong>Bidang:</strong> {{ $jawatankuasa->bidang ?? '-' }}</p>
    <p><strong>Pengerusi:</strong> {{ $jawatankuasa->pengerusi ?? '-' }}</p>
    <p><strong>Setiausaha:</strong> {{ $jawatankuasa->setiausaha ?? '-' }}</p>
    <p><strong>Status:</strong> {!! $jawatankuasa->status == 'aktif' ? '<span class="badge-status badge-normal">Aktif</span>' : '<span class="badge-status badge-danger">Tidak Aktif</span>' !!}</p>
    
    <a href="{{ route('jawatankuasas.index') }}" class="btn btn-secondary">Kembali</a>
    <a href="{{ route('jawatankuasas.edit', $jawatankuasa->id) }}" class="btn btn-warning">Edit</a>
</div>
@endsection