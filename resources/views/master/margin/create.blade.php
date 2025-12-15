@extends('layouts.admin')
@section('title', 'Tambah Margin')
@section('page-title', 'Tambah Margin Penjualan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-plus me-2"></i> Tambah Margin Penjualan</div>
            <div class="card-body">
                <form action="{{ route('margin.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="persen" class="form-label">Persen Margin (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('persen') is-invalid @enderror" 
                               id="persen" name="persen" 
                               min="0" max="100" step="0.01" value="{{ old('persen') }}" 
                               placeholder="Contoh: 10.5" required>
                        @error('persen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('margin.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
