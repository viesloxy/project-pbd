@extends('layouts.admin')
@section('title', 'Edit Barang')
@section('page-title', 'Edit Data Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header"><i class="fas fa-edit me-2"></i> Edit Data Barang: {{ $barang->nama }}</div>
            <div class="card-body">
                <form action="{{ route('barang.update', $barang->idbarang) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" 
                                   value="{{ old('nama', $barang->nama) }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="jenis" class="form-label">Jenis</label>
                            <select class="form-select @error('jenis') is-invalid @enderror" 
                                    id="jenis" name="jenis" required>
                                <option value="D" {{ old('jenis', $barang->jenis) == 'D' ? 'selected' : '' }}>Dijual</option>
                                <option value="L" {{ old('jenis', $barang->jenis) == 'L' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="1" {{ old('status', $barang->status) == 1 ? 'selected' : '' }}>Tersedia</option>
                                <option value="0" {{ old('status', $barang->status) == 0 ? 'selected' : '' }}>Tidak Tersedia</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="idsatuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select class="form-select @error('idsatuan') is-invalid @enderror" 
                                    id="idsatuan" name="idsatuan" required>
                                <option value="" disabled>-- Pilih Satuan --</option>
                                @foreach($satuans as $satuan)
                                <option value="{{ $satuan->idsatuan }}" 
                                        {{ old('idsatuan', $barang->idsatuan) == $satuan->idsatuan ? 'selected' : '' }}>
                                    {{ $satuan->nama_satuan }}
                                </option>
                                @endforeach
                            </select>
                            @error('idsatuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                   id="harga" name="harga" min="0" 
                                   value="{{ old('harga', $barang->harga) }}" required>
                            @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
