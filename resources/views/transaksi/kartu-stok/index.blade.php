@extends('layouts.admin')

@section('title', 'Kartu Stok')
@section('page-title', 'Kartu Stok Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-history me-2"></i> Riwayat Pergerakan Stok
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="kartuStokTable">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Tanggal</th>
                        <th width="20%">Nama Barang</th>
                        <th width="10%">Satuan</th>
                        <th width="10%">Jenis</th>
                        <th width="10%">Masuk</th>
                        <th width="10%">Keluar</th>
                        <th width="10%">Sisa Stok</th>
                        <th width="10%">Ket</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    var table = $('#kartuStokTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('kartu-stok.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'tanggal_format', name: 'Tanggal'},
            {data: 'Nama Barang', name: 'Nama Barang'},
            {data: 'Satuan', name: 'Satuan'},
            {data: 'jenis_badge', name: 'jenis_transaksi'},
            {data: 'masuk_format', name: 'masuk'},
            {data: 'keluar_format', name: 'keluar'},
            {data: 'sisa_stok_format', name: 'Sisa Stok'},
            {data: 'Keterangan', name: 'Keterangan'}
        ],
        order: [[1, 'desc']]
    });
});
</script>
@endpush