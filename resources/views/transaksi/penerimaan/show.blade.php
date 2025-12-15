@extends('layouts.admin')

@section('title', 'Detail Penerimaan')
@section('page-title', 'Detail Penerimaan (RCV-'.str_pad($penerimaan->idpenerimaan, 6, '0', STR_PAD_LEFT).')')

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
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-invoice-dollar me-2"></i> Detail Penerimaan</span>
        <div>
            <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="info-header mb-4">
            <div class="row">
                <div class="col-md-3">
                    <strong>Vendor</strong>
                    <span>{{ $penerimaan->pengadaan->vendor->nama_vendor ?? 'N/A' }}</span>
                </div>
                <div class="col-md-3">
                    <strong>No. PO Terkait</strong>
                    <span>PO-{{ str_pad($penerimaan->idpengadaan, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="col-md-3">
                    <strong>Diterima Oleh</strong>
                    <span>{{ $penerimaan->user->username ?? 'N/A' }}</span>
                </div>
                <div class="col-md-3">
                    <strong>Tanggal Diterima</strong>
                    <span>{{ $penerimaan->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <h5 class="mb-3">Daftar Barang Diterima</h5>
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="detailBarangTable">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Detail</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Terima</th>
                        <th>Harga Satuan</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @forelse($detailItems as $index => $item)
                        @php $total += $item->sub_total_terima; @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->iddetail_penerimaan }}</td>
                            <td>{{ $item->barang }}</td>
                            <td>{{ $item->jumlah_terima }}</td>
                            <td>{{ $item->harga_satuan_format }}</td>
                            <td>{{ $item->sub_total_format }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Tidak ada barang dalam penerimaan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="5" class="text-end">Total Nilai Penerimaan:</td>
                        <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
