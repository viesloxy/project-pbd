@extends('layouts.admin')
@section('title', 'Detail Penjualan')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>ID: TRX-{{ str_pad($penjualan->idpenjualan, 6, '0', STR_PAD_LEFT) }}</span>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Kasir:</strong> {{ $penjualan->user->username }}<br>
                <strong>Tanggal:</strong> {{ $penjualan->created_at->format('d/m/Y H:i') }}
            </div>
            <div class="col-md-6 text-end">
                <strong>Margin:</strong> {{ $penjualan->marginPenjualan->persen }}%
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualan->detailPenjualan as $detail)
                <tr>
                    <td>{{ $detail->barang->nama }}</td>
                    <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Subtotal</th>
                    <th class="text-end">Rp {{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}</th>
                </tr>
                <tr>
                    <th colspan="3" class="text-end">PPN (10%)</th>
                    <th class="text-end">Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}</th>
                </tr>
                <tr class="table-active">
                    <th colspan="3" class="text-end h5">Total Bayar</th>
                    <th class="text-end h5">Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection