@extends('layouts.admin')

@section('title', 'Edit Role')
@section('page-title', 'Edit Data Role')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit me-2"></i> Edit Data Role
            </div>
            <div class="card-body">
                <form action="{{ route('role.update', $role->idrole) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nama_role" class="form-label">
                            Nama Role <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_role') is-invalid @enderror" 
                            id="nama_role" 
                            name="nama_role" 
                            value="{{ old('nama_role', $role->nama_role) }}" 
                            placeholder="Contoh: Administrator" 
                            required 
                            autofocus
                        >
                        @error('nama_role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('role.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
