@extends('layouts.admin')

@section('title', 'Detail Pengadaan')
@section('page-title', 'Detail Pengadaan (PO-'.str_pad($pengadaan->idpengadaan, 6, '0', STR_PAD_LEFT).')')

@push('styles')
    <style>
        .info-header {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
        }
        .info-header strong {
            display: block;
            color: #6c757d;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .info-header span {
            font-size: 1.1rem;
            font-weight: 600;
            color: #343a40;
        }
        .total-section {
            font-size: 1.1rem;
        }
    </style>
@endpush

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-invoice-dollar me-2"></i> Detail Pengadaan</span>
        <div>
            <a href="{{ route('pengadaan.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
    <div class="card-body">
        
        <div class="info-header mb-4">
            <div class="row">
                <div class="col-md-3">
                    <strong>Vendor</strong>
                    <span>{{ $pengadaan->vendor->nama_vendor ?? 'N/A' }}</span>
                </div>
                <div class="col-md-3">
                    <strong>Dibuat Oleh</strong>
                    <span>{{ $pengadaan->user->username ?? 'N/A' }}</span>
                </div>
                <div class="col-md-3">
                    <strong>Tanggal Dibuat</strong>
                    <span>{{ $pengadaan->timestamp->format('d/m/Y H:i') }}</span>
                </div>
                <div class="col-md-3">
                    <strong>Status</strong>
                    <span>{!! $pengadaan->getStatusBadgeAttribute() !!}</span>
                </div>
            </div>
        </div>

        <h5 class="mb-3">Daftar Barang Pengadaan</h5>
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="detailBarangTable">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Detail</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detailItems as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->iddetail_pengadaan }}</td>
                            <td>{{ $item->barang }}</td>
                            <td>{{ $item->harga_satuan_format }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>{{ $item->sub_total_format }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada barang dalam pengadaan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="row mt-4">
            <div class="col-md-7"></div>
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body total-section">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Subtotal</span>
                            <span>Rp {{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">PPN (10%)</span>
                            <span>Rp {{ number_format($pengadaan->ppn, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5">
                            <span class="fw-bold">Total Nilai</span>
                            <span class="fw-bold text-primary">Rp {{ number_format($pengadaan->total_nilai, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection