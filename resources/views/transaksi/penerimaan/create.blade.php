@extends('layouts.admin')

@section('title', 'Tambah Penerimaan Baru')
@section('page-title', 'Tambah Penerimaan')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
.select2-container--bootstrap-5 .select2-selection {
    min-height: calc(1.5em + .75rem + 2px);
    padding: .375rem .75rem;
    font-size: 1rem;
}
.form-control-plaintext {
    padding-left: .75rem;
    padding-right: .75rem;
}
</style>
@endpush

@section('content')
<form action="{{ route('penerimaan.store') }}" method="POST" id="penerimaanForm">
    @csrf
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-file-invoice me-2"></i> Info Penerimaan
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="idpengadaan" class="form-label">
                            Pilih PO Pengadaan <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('idpengadaan') is-invalid @enderror"
                                id="idpengadaan" name="idpengadaan" required>
                            <option value="">Pilih PO Pengadaan...</option>
                            @foreach($pengadaans as $po)
                                <option value="{{ $po->idpengadaan }}" {{ old('idpengadaan') == $po->idpengadaan ? 'selected' : '' }}>
                                    PO-{{ str_pad($po->idpengadaan, 6, '0', STR_PAD_LEFT) }} ({{ $po->vendor->nama_vendor }})
                                </option>
                            @endforeach
                        </select>
                        @error('idpengadaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Diterima Oleh</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->username }}" disabled>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-boxes me-2"></i> Detail Barang Diterima</span>
                </div>
                <div class="card-body">
                    @error('items')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <div id="barangMessage" class="text-center text-muted p-4">
                        Silakan pilih PO Pengadaan untuk memuat barang.
                    </div>

                    <div class="table-responsive" id="barangTableContainer" style="display: none;">
                        <table class="table" id="barangTable">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Satuan</th>
                                    <th width="15%">Qty PO</th>
                                    <th width="15%">Sisa</th>
                                    <th width="20%">Qty Terima</th>
                                </tr>
                            </thead>
                            <tbody id="barangList">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary" id="simpanButton" style="display: none;">
                    <i class="fas fa-save"></i> Simpan & Terima Stok
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {

    $('#idpengadaan').select2({
        theme: "bootstrap-5",
        placeholder: 'Pilih PO Pengadaan...'
    });

    $('#idpengadaan').on('change', function() {
        var pengadaanId = $(this).val();
        var url = '{{ route("penerimaan.getPengadaanDetails", ":id") }}'.replace(':id', pengadaanId);

        $('#barangList').empty();

        if (!pengadaanId) {
            $('#barangMessage').text('Silakan pilih PO Pengadaan untuk memuat barang.').show();
            $('#barangTableContainer').hide();
            $('#simpanButton').hide();
            return;
        }

        $('#barangMessage').text('Memuat barang...').show();
        $('#barangTableContainer').hide();
        $('#simpanButton').hide();

        $.ajax({
            url: url,
            type: 'GET',
            success: function(data) {
                if (data.detail_pengadaan && data.detail_pengadaan.length > 0) {
                    $('#barangMessage').hide();
                    $('#barangTableContainer').show();
                    $('#simpanButton').show();

                    data.detail_pengadaan.forEach(function(item, index) {

                        var sisa = item.sisa_qty;
                        var disabledAttr = (sisa <= 0) ? 'disabled' : '';
                        var bgClass = (sisa <= 0) ? 'table-light text-muted' : '';
                        var badgeClass = (sisa <= 0) ? 'bg-secondary' : 'bg-info';
                        var inputValue = (sisa <= 0) ? 0 : sisa;

                        var newRow = `
                            <tr class="barang-row ${bgClass}">
                                <input type="hidden" name="items[${index}][idbarang]" value="${item.idbarang}">
                                <input type="hidden" name="items[${index}][harga_satuan_terima]" value="${item.harga_satuan}">
                                <input type="hidden" class="sub-total-hidden" name="items[${index}][sub_total_terima]" value="${item.harga_satuan * inputValue}">
                                <td>
                                    ${item.barang.nama}
                                    ${sisa <= 0 ? '<br><small class="text-success fw-bold">(Lunas)</small>' : ''}
                                </td>
                                <td>${item.barang.satuan.nama_satuan}</td>
                                <td>
                                    <input type="text" class="form-control-plaintext" value="${item.jumlah}" disabled>
                                </td>
                                <td>
                                    <span class="badge ${badgeClass}">${sisa}</span>
                                </td>
                                <td>
                                    <input type="number" class="form-control jumlah-terima"
                                        name="items[${index}][jumlah_terima]"
                                        value="${inputValue}"
                                        min="0"
                                        max="${sisa}"
                                        data-harga="${item.harga_satuan}"
                                        ${disabledAttr}
                                        required>
                                </td>
                            </tr>
                        `;
                        $('#barangList').append(newRow);
                    });

                } else {
                    $('#barangMessage').text('Tidak ada detail barang pada PO ini.').show();
                    $('#barangTableContainer').hide();
                    $('#simpanButton').hide();
                }
            },
            error: function() {
                alert('Gagal mengambil detail PO. Silakan coba lagi.');
                $('#barangMessage').text('Gagal memuat. Coba pilih PO lain.').show();
                $('#barangTableContainer').hide();
                $('#simpanButton').hide();
            }
        });
    });

    $('#barangList').on('input change', '.jumlah-terima', function() {
        var row = $(this).closest('.barang-row');
        var jumlah = parseFloat($(this).val()) || 0;
        var harga = parseFloat($(this).data('harga')) || 0;
        var subTotal = jumlah * harga;

        row.find('.sub-total-hidden').val(subTotal.toFixed(0));
    });

});
</script>
@endpush
