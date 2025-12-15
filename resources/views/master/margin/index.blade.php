@extends('layouts.admin')
@section('title', 'Margin Penjualan')
@section('page-title', 'Margin Penjualan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-percent me-2"></i> Margin Penjualan</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="{{ route('margin.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Margin</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="marginTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Persen</th>
                        <th>Dibuat Oleh</th>
                        <th>Tgl Dibuat</th>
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
    $('#marginTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('margin.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'persen_format', name: 'persen'},
            {data: 'user_name', name: 'user.username'}, 
            {data: 'created_at_formatted', name: 'created_at'},
            {data: 'status_badge', name: 'status'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });
});
</script>
@endpush

