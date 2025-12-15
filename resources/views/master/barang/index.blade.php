@extends('layouts.admin')
@section('title', 'Master Data Barang')
@section('page-title', 'Master Data')

{{-- CSS Khusus untuk toggle agar rapi --}}
@push('styles')
<style>
    .form-switch {
        padding-left: 3.5em; /* Beri ruang untuk label */
        min-height: 2.4rem;
        line-height: 1.5rem;
    }
    .form-switch .form-check-input {
        width: 2.5em;
        height: 1.4em;
        margin-left: -3.5em;
    }
    .form-switch .status-text {
        margin-left: 0.5em;
    }
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-box me-2"></i> Data Barang</span>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Data</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="barangTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th width="8%">Jenis</th>
                        <th width="10%">Satuan</th>
                        <th width="12%">Harga</th>
                        <th width="8%">Stok</th>
                        <th width="12%">Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Inisialisasi DataTable
    var table = $('#barangTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('barang.index') }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'nama', name: 'nama'},
            {data: 'jenis_text', name: 'jenis'},
            {data: 'satuan', name: 'satuan'}, 
            {data: 'harga_format', name: 'harga'},
            {data: 'stok_badge', name: 'stok', searchable: false},
            {data: 'status_badge', name: 'status'},
            // ====================================================================
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
    });

    $('#barangTable').on('change', '.status-toggle', function() {
        var idbarang = $(this).data('id');
        var isChecked = $(this).is(':checked');
        var status = isChecked ? 1 : 0;
        var url = '{{ route("barang.toggleStatus", ":id") }}'.replace(':id', idbarang);
        var token = '{{ csrf_token() }}';
        
        var $switch = $(this);
        var $statusText = $('.status-text-' + idbarang);

        $statusText.text('Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                '_token': token,
                'status': status
            },
            success: function(response) {
                if (response.success) {
                    $statusText.text(response.new_status_text);
                } else {
                    $switch.prop('checked', !isChecked);
                    $statusText.text(isChecked ? 'Nonaktif' : 'Tersedia');
                    alert('Gagal mengupdate status: ' + response.message);
                }
            },
            error: function(xhr) {
                $switch.prop('checked', !isChecked);
                $statusText.text(isChecked ? 'Nonaktif' : 'Tersedia');
                alert('Terjadi error. Silakan coba lagi.');
                console.log(xhr.responseText);
            }
        });
    });
});
</script>
@endpush