@extends('layouts.admin')
@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Data Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header"><i class="fas fa-plus me-2"></i> Tambah Data Barang</div>
            <div class="card-body">
                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="jenis" class="form-label">Jenis</label>
                            <select class="form-select @error('jenis') is-invalid @enderror" 
                                    id="jenis" name="jenis" required>
                                <option value="D" {{ old('jenis', 'D') == 'D' ? 'selected' : '' }}>Dijual</option>
                                <option value="L" {{ old('jenis') == 'L' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Tersedia</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Tidak Tersedia</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="idsatuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select class="form-select @error('idsatuan') is-invalid @enderror" 
                                    id="idsatuan" name="idsatuan" required>
                                <option value="" disabled selected>-- Pilih Satuan --</option>
                                @foreach($satuans as $satuan)
                                <option value="{{ $satuan->idsatuan }}" {{ old('idsatuan') == $satuan->idsatuan ? 'selected' : '' }}>
                                    {{ $satuan->nama_satuan }}
                                </option>
                                @endforeach
                            </select>
                            @error('idsatuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                   id="harga" name="harga" min="0" value="{{ old('harga') }}" required>
                            @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
