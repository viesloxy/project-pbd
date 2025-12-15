@extends('layouts.admin')

@section('title', 'Master Data Vendor')
@section('page-title', 'Master Data')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-building me-2"></i> Data Vendor</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('vendor.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Data Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="vendorTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">ID Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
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
    $('#vendorTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('vendor.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'ID Vendor', name: 'ID Vendor'},
            {data: 'Nama Vendor', name: 'Nama Vendor'},
            {data: 'badan_hukum_text', name: 'Badan Hukum'},
            {data: 'status_badge', name: 'Status', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ]
    });
});
</script>
@endpush
