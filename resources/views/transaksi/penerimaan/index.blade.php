@extends('layouts.admin')

@section('title', 'Data Penerimaan')
@section('page-title', 'Data Penerimaan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-inbox me-2"></i> Daftar Penerimaan</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('penerimaan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Penerimaan Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="penerimaanTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Penerimaan</th>
                        <th>Tanggal Terima</th>
                        <th>Nama Vendor</th>
                        <th>Diterima Oleh</th>
                        <th>Status</th>
                        <th width="15%">Aksi</th>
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
<script>
$(document).ready(function() {
    $('#penerimaanTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('penerimaan.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'idpenerimaan_format', name: 'ID Penerimaan'},
            {data: 'tanggal_terima', name: 'Tanggal Terima'},
            {data: 'Nama Vendor', name: 'Nama Vendor'},
            {data: 'Diterima Oleh', name: 'Diterima Oleh'},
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
