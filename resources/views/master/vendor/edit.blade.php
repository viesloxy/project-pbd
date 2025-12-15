@extends('layouts.admin')
@section('title', 'Edit Vendor')
@section('page-title', 'Edit Data Vendor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit me-2"></i> Edit Vendor: {{ $vendor->nama_vendor }}
            </div>
            <div class="card-body">
                <form action="{{ route('vendor.update', $vendor->idvendor) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nama_vendor" class="form-label">Nama Vendor <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_vendor') is-invalid @enderror" 
                               id="nama_vendor" name="nama_vendor" 
                               value="{{ old('nama_vendor', $vendor->nama_vendor) }}" required>
                        @error('nama_vendor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="badan_hukum" class="form-label">Badan Hukum <span class="text-danger">*</span></label>
                        <select class="form-select @error('badan_hukum') is-invalid @enderror" 
                                id="badan_hukum" name="badan_hukum" required>
                            <option value="" disabled>-- Pilih Badan Hukum --</option>
                            <option value="P" {{ old('badan_hukum', $vendor->badan_hukum) == 'P' ? 'selected' : '' }}>PT (Perseroan Terbatas)</option>
                            <option value="C" {{ old('badan_hukum', $vendor->badan_hukum) == 'C' ? 'selected' : '' }}>CV (Commanditaire Vennootschap)</option>
                            <option value="T" {{ old('badan_hukum', $vendor->badan_hukum) == 'T' ? 'selected' : '' }}>UD/Toko (Usaha Dagang)</option>
                        </select>
                        @error('badan_hukum')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="A" {{ old('status', $vendor->status) == 'A' ? 'selected' : '' }}>Aktif</option>
                            <option value="N" {{ old('status', $vendor->status) == 'N' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('vendor.index') }}" class="btn btn-secondary">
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
