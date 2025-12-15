@extends('layouts.admin')
@section('title', 'Tambah Penjualan')
@section('page-title', 'Kasir Penjualan')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .select2-container--bootstrap-5 .select2-selection { min-height: 38px; }
        .total-display { font-size: 2rem; font-weight: bold; color: #198754; text-align: right; }
    </style>
@endpush

@section('content')
<form action="{{ route('penjualan.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="card bg-light">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Kasir:</strong> {{ Auth::user()->username }} | 
                        <strong>Margin Aktif:</strong> {{ $marginAktif->persen }}% |
                        <strong>Tanggal:</strong> {{ now()->format('d/m/Y') }}
                    </div>
                    <div class="text-end">
                        <small>Total Bayar:</small>
                        <div id="grandTotalDisplay" class="total-display">Rp 0</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <span><i class="fas fa-cart-plus me-2"></i> Keranjang Belanja</span>
                    <button type="button" class="btn btn-success btn-sm" id="addItemBtn"><i class="fas fa-plus"></i> Tambah Barang</button>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0" id="cartTable">
                        <thead class="table-light">
                            <tr>
                                <th width="40%">Barang</th>
                                <th width="15%">Harga Satuan</th>
                                <th width="15%">Jumlah</th>
                                <th width="20%">Subtotal</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartList"></tbody>
                    </table>
                    <div id="emptyCartMsg" class="text-center p-4 text-muted">Belum ada barang dipilih.</div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary" id="btnSubmit" disabled>
                        <i class="fas fa-save me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    let rowIndex = 0;
    const searchUrl = '{{ route("penjualan.getBarangList") }}';

    function initSelect2(element) {
        element.select2({
            theme: "bootstrap-5",
            placeholder: 'Cari Barang...',
            ajax: {
                url: searchUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) { return { q: params.term }; },
                processResults: function (data) { return { results: data.results }; },
                cache: true
            }
        }).on('select2:select', function (e) {
            var data = e.params.data;
            var row = $(this).closest('tr');
            
            row.find('.harga-input').val(data.harga_jual);
            row.find('.harga-text').val(formatRupiah(data.harga_jual));
            
            // Set Max Stok
            var qtyInput = row.find('.qty-input');
            qtyInput.attr('max', data.stok_max);
            qtyInput.val(1).trigger('input');
            
            // Tampilkan info stok
            row.find('.stok-info').text('Stok: ' + data.stok_max + ' ' + data.satuan);
        });
    }

    $('#addItemBtn').click(function() {
        $('#emptyCartMsg').hide();
        $('#btnSubmit').prop('disabled', false);
        
        var html = `
            <tr class="item-row">
                <td>
                    <select class="form-select barang-select" name="items[${rowIndex}][idbarang]" required></select>
                    <small class="text-muted stok-info"></small>
                </td>
                <td>
                    <input type="text" class="form-control-plaintext harga-text" readonly value="0">
                    <input type="hidden" class="harga-input" name="items[${rowIndex}][harga_satuan]">
                </td>
                <td>
                    <input type="number" class="form-control qty-input" name="items[${rowIndex}][jumlah]" min="1" value="1" required>
                </td>
                <td>
                    <input type="text" class="form-control-plaintext subtotal-text" readonly value="0">
                    <input type="hidden" class="subtotal-input" name="items[${rowIndex}][sub_total]">
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `;
        $('#cartList').append(html);
        initSelect2($('#cartList tr:last .barang-select'));
        rowIndex++;
    });

    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        calculateTotal();
        if($('#cartList tr').length === 0) {
            $('#emptyCartMsg').show();
            $('#btnSubmit').prop('disabled', true);
        }
    });

    $(document).on('input', '.qty-input', function() {
        var row = $(this).closest('tr');
        var qty = parseInt($(this).val()) || 0;
        var max = parseInt($(this).attr('max')) || 9999;
        
        if(qty > max) {
            alert('Stok tidak cukup! Maksimal: ' + max);
            $(this).val(max);
            qty = max;
        }

        var harga = parseFloat(row.find('.harga-input').val()) || 0;
        var sub = qty * harga;

        row.find('.subtotal-text').val(formatRupiah(sub));
        row.find('.subtotal-input').val(sub);
        calculateTotal();
    });

    function calculateTotal() {
        var total = 0;
        $('.subtotal-input').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        
        // Tambah PPN 10%
        var ppn = total * 0.10;
        var grandTotal = total + ppn;

        $('#grandTotalDisplay').text(formatRupiah(grandTotal));
    }

    function formatRupiah(angka) {
        return 'Rp ' + parseFloat(angka).toLocaleString('id-ID');
    }
});
</script>
@endpush