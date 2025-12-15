@extends('layouts.admin')
@section('title', 'Master Data Satuan')
@section('page-title', 'Master Data')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-ruler me-2"></i> Data Satuan</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="{{ route('satuan.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Data Baru</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="satuanTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">ID Satuan</th>
                        <th>Nama Satuan</th>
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
    $('#satuanTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('satuan.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'ID Satuan', name: 'ID Satuan'},
            {data: 'Nama Satuan', name: 'Nama Satuan'},
            {data: 'status_badge', name: 'Status'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
    });
});
</script>
@endpush