@extends('layouts.admin')

@section('title', 'Tambah Pengadaan Baru')
@section('page-title', 'Tambah Pengadaan')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
.select2-container--bootstrap-5 .select2-selection {
    min-height: calc(1.5em + .75rem + 2px);
    padding: .375rem .75rem;
    font-size: 1rem;
}
</style>
@endpush

@section('content')
<form action="{{ route('pengadaan.store') }}" method="POST" id="pengadaanForm">
    @csrf
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-file-invoice me-2"></i> Info Pengadaan
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="vendor_idvendor" class="form-label">
                            Vendor <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('vendor_idvendor') is-invalid @enderror" 
                                id="vendor_idvendor" name="vendor_idvendor" required>
                            <option value="">Pilih Vendor</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->idvendor }}" {{ old('vendor_idvendor') == $vendor->idvendor ? 'selected' : '' }}>
                                    {{ $vendor->nama_vendor }} ({{ $vendor->badan_hukum_text }})
                                </option>
                            @endforeach
                        </select>
                        @error('vendor_idvendor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Dibuat Oleh</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->username }}" disabled>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-boxes me-2"></i> Detail Barang</span>
                    <button type="button" class="btn btn-success btn-sm" id="tambahBarangBtn">
                        <i class="fas fa-plus"></i> Tambah Barang
                    </button>
                </div>
                <div class="card-body">
                    @error('items')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    @error('items.*')
                        <div class="alert alert-danger">
                            Pastikan semua detail barang terisi dengan benar (Barang, Jumlah, Harga).
                        </div>
                    @enderror

                    <div class="table-responsive">
                        <table class="table" id="barangTable">
                            <thead>
                                <tr>
                                    <th width="35%">Barang</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Sub Total</th>
                                    <th width="5%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="barangList">
                                @if(is_array(old('items')))
                                    @foreach(old('items') as $index => $item)
                                    <tr class="barang-row" data-index="{{ $index }}">
                                        <td>
                                            <select class="form-select barang-select" name="items[{{$index}}][idbarang]" required>
                                                <option value="{{ $item['idbarang'] ?? '' }}" selected>
                                                    {{ $item['nama_barang_selected'] ?? 'Pilih Barang' }}
                                                </option>
                                            </select>
                                            <input type="hidden" class="nama-barang-selected"
                                                   name="items[{{$index}}][nama_barang_selected]"
                                                   value="{{ $item['nama_barang_selected'] ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control jumlah"
                                                   name="items[{{$index}}][jumlah]"
                                                   value="{{ $item['jumlah'] ?? 1 }}" min="1" required>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control harga-satuan"
                                                   name="items[{{$index}}][harga_satuan]"
                                                   value="{{ $item['harga_satuan'] ?? 0 }}" min="0" required>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control sub-total"
                                                   name="items[{{$index}}][sub_total]"
                                                   value="{{ $item['sub_total'] ?? 0 }}" readonly>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm hapusBarangBtn">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-7"></div>
                        <div class="col-md-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold">Subtotal</span>
                                <span id="displaySubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold">PPN (10%)</span>
                                <span id="displayPPN">Rp 0</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fs-5">
                                <span class="fw-bold">Total Nilai</span>
                                <span class="fw-bold text-primary" id="displayTotal">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('pengadaan.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-warning" name="action" value="draft">
                    <i class="fas fa-save"></i> Simpan Draft
                </button>
                <button type="submit" class="btn btn-primary" name="action" value="submit">
                    <i class="fas fa-rocket"></i> Simpan & Submit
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
    let rowIndex = {{ is_array(old('items')) ? count(old('items')) - 1 : -1 }};
    const searchUrl = '{{ route("pengadaan.getBarangList") }}';
    
    function initSelect2(selector) {
        selector.select2({
            theme: "bootstrap-5",
            placeholder: 'Cari barang (nama/ID)',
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
            var row = $(this).closest('.barang-row');
            row.find('.harga-satuan').val(data.harga).trigger('input');
            row.find('.nama-barang-selected').val(data.text);
        });
    }

    function tambahBarang() {
        rowIndex++;
        var newRow = `
            <tr class="barang-row" data-index="${rowIndex}">
                <td>
                    <select class="form-select barang-select" name="items[${rowIndex}][idbarang]" required>
                        <option value="">Pilih Barang</option>
                    </select>
                    <input type="hidden" class="nama-barang-selected"
                           name="items[${rowIndex}][nama_barang_selected]" value="">
                </td>
                <td>
                    <input type="number" class="form-control jumlah"
                           name="items[${rowIndex}][jumlah]" value="1" min="1" required>
                </td>
                <td>
                    <input type="number" class="form-control harga-satuan"
                           name="items[${rowIndex}][harga_satuan]" value="0" min="0" required>
                </td>
                <td>
                    <input type="number" class="form-control sub-total"
                           name="items[${rowIndex}][sub_total]" value="0" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm hapusBarangBtn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#barangList').append(newRow);
        initSelect2($('.barang-row[data-index="' + rowIndex + '"] .barang-select'));
    }

    $('#tambahBarangBtn').click(tambahBarang);

    $('#barangList').on('click', '.hapusBarangBtn', function() {
        $(this).closest('.barang-row').remove();
        kalkulasiTotal();
    });

    $('#barangList').on('input change', '.jumlah, .harga-satuan', function() {
        var row = $(this).closest('.barang-row');
        var jumlah = parseFloat(row.find('.jumlah').val()) || 0;
        var harga = parseFloat(row.find('.harga-satuan').val()) || 0;
        var subTotal = jumlah * harga;
        row.find('.sub-total').val(subTotal.toFixed(0));
        kalkulasiTotal();
    });

    function kalkulasiTotal() {
        var subtotalNilai = 0;
        $('.sub-total').each(function() {
            subtotalNilai += parseFloat($(this).val()) || 0;
        });

        var ppn = subtotalNilai * 0.10;
        var totalNilai = subtotalNilai + ppn;

        $('#displaySubtotal').text(formatRupiah(subtotalNilai));
        $('#displayPPN').text(formatRupiah(ppn));
        $('#displayTotal').text(formatRupiah(totalNilai));
    }

    function formatRupiah(angka) {
        return 'Rp ' + parseFloat(angka).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    }

    $('.barang-select').each(function() {
        initSelect2($(this));
    });

    kalkulasiTotal();

    if (rowIndex == -1) {
        tambahBarang();
    }
});
</script>
@endpush
