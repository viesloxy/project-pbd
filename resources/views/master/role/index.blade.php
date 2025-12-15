@extends('layouts.admin')

@section('title', 'Master Data Role')
@section('page-title', 'Master Data')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-user-tag me-2"></i> Data Role</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('role.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Data Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="roleTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Role</th>
                        <th>Nama Role</th>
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
    $('#roleTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('role.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'idrole', name: 'idrole'},
            {data: 'nama_role', name: 'nama_role'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });
});
</script>
@endpush