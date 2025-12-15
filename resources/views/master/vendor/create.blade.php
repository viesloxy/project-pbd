@extends('layouts.admin')
@section('title', 'Tambah Vendor')
@section('page-title', 'Tambah Data Vendor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus me-2"></i> Tambah Vendor Baru
            </div>
            <div class="card-body">
                <form action="{{ route('vendor.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nama_vendor" class="form-label">Nama Vendor <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_vendor') is-invalid @enderror" 
                               id="nama_vendor" name="nama_vendor" value="{{ old('nama_vendor') }}" 
                               placeholder="Contoh: PT Tirta Investama" required>
                        @error('nama_vendor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="badan_hukum" class="form-label">Badan Hukum <span class="text-danger">*</span></label>
                        <select class="form-select @error('badan_hukum') is-invalid @enderror" 
                                id="badan_hukum" name="badan_hukum" required>
                            <option value="" disabled selected>-- Pilih Badan Hukum --</option>
                            <option value="P" {{ old('badan_hukum') == 'P' ? 'selected' : '' }}>PT (Perseroan Terbatas)</option>
                            <option value="C" {{ old('badan_hukum') == 'C' ? 'selected' : '' }}>CV (Commanditaire Vennootschap)</option>
                            <option value="T" {{ old('badan_hukum') == 'T' ? 'selected' : '' }}>UD/Toko (Usaha Dagang)</option>
                        </select>
                        @error('badan_hukum')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            {{-- Default status 'A' (Aktif) dari DB Anda --}}
                            <option value="A" {{ old('status', 'A') == 'A' ? 'selected' : '' }}>Aktif</option>
                            <option value="N" {{ old('status') == 'N' ? 'selected' : '' }}>Nonaktif</option>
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
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
