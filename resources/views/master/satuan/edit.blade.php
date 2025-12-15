@extends('layouts.admin')
@section('title', 'Edit Satuan')
@section('page-title', 'Edit Data Satuan')

@section('content')
{{-- Tambahkan row/col agar konsisten --}}
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-edit me-2"></i> Edit Data Satuan: {{ $satuan->nama_satuan }}</div>
            <div class="card-body">
                <form action="{{ route('satuan.update', $satuan->idsatuan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nama_satuan" class="form-label">Nama Satuan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_satuan') is-invalid @enderror" 
                               id="nama_satuan" name="nama_satuan" 
                               value="{{ old('nama_satuan', $satuan->nama_satuan) }}" required>
                        @error('nama_satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="1" {{ old('status', $satuan->status) == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status', $satuan->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                         @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('satuan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
