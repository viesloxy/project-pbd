@extends('layouts.admin')
@section('title', 'Edit Margin')
@section('page-title', 'Edit Margin Penjualan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header gradient-header"><i class="fas fa-edit me-2"></i> Edit Margin Penjualan</div>
            <div class="card-body">
                <form action="{{ route('margin.update', $margin->idmargin_penjualan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="persen" class="form-label">Persen Margin (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('persen') is-invalid @enderror" 
                               id="persen" name="persen" 
                               min="0" max="100" step="0.01" 
                               value="{{ old('persen', $margin->persen) }}" required>
                        @error('persen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="1" {{ old('status', $margin->status) == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status', $margin->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="alert alert-info" role="alert" style="font-size: 0.9rem;">
                        <i class="fas fa-info-circle me-2"></i>
                        Margin ini terakhir diupdate oleh: 
                        <strong>{{ $margin->user->username ?? 'N/A' }}</strong>
                        pada {{ $margin->updated_at->format('d/m/Y H:i') }}.
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('margin.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

