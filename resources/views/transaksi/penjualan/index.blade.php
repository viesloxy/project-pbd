@extends('layouts.admin')
@section('title', 'Data Penjualan')
@section('page-title', 'Data Penjualan')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@endpush

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-cash-register me-2"></i> Daftar Penjualan</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Penjualan Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="penjualanTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Admin</th>
                        <th>Margin (%)</th>
                        <th>Total Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#penjualanTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('penjualan.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'id_format', name: 'ID Penjualan'},
            {data: 'tanggal', name: 'Tanggal Penjualan'},
            {data: 'Admin', name: 'Admin'},
            {data: 'Margin', name: 'Margin'},
            {data: 'total_format', name: 'Total Nilai'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[2, 'desc']]
    });
});
</script>
@endpush