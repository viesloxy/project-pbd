@extends('layouts.admin')

@section('title', 'Data Pengadaan')
@section('page-title', 'Data Pengadaan')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@endpush

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-shopping-cart me-2"></i> Daftar Pengadaan</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('pengadaan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Pengadaan Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="pengadaanTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Pengadaan</th>
                        <th>Tanggal Pengadaan</th>
                        <th>Nama User</th>
                        <th>Nama Vendor</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#pengadaanTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('pengadaan.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'idpengadaan_format', name: 'ID Pengadaan'},
            {data: 'tanggal_pengadaan', name: 'Tanggal Pengadaan'},
            {data: 'Nama User', name: 'Nama User'},
            {data: 'Nama Vendor', name: 'Nama Vendor'},
            {data: 'total_nilai_format', name: 'Total Nilai'},
            {data: 'status_badge', name: 'Status'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        order: [[2, 'desc']]
    });
});
</script>
@endpush
