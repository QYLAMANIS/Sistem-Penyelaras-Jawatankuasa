@extends('layouts.super_admin')

@section('title', 'Edit Pengguna')
@section('heading', 'Edit Pengguna')
@section('icon', 'edit')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>✏️ Edit Pengguna</h4>
        </div>
        <div class="card-body">
            {{-- 🔥 TAMBAH: Show error messages --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('super.users.update', $user->id) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Nama Penuh</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User (Staff Biasa)</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="super_admin" {{ $user->role == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">💾 Update</button>
                <a href="{{ route('super.users') }}" class="btn btn-secondary">❌ Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection