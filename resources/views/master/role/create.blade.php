@extends('layouts.admin')

@section('title', 'Tambah Role')
@section('page-title', 'Tambah Data Role')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-plus me-2"></i> Tambah Data Role
    </div>
    <div class="card-body">
        <form action="{{ route('role.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nama_role" class="form-label">Nama Role <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_role') is-invalid @enderror" 
                       id="nama_role" name="nama_role" value="{{ old('nama_role') }}" 
                       placeholder="Contoh: Administrator" required>
                @error('nama_role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('role.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection