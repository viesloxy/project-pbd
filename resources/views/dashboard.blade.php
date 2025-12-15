@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Depot Management - Mudah & Praktis')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Barang</h6>
                        <h2 class="mb-0" style="color: #667eea;">{{ $total_barang }}</h2>
                        <small class="text-success"><i class="fas fa-check"></i> Aktif</small>
                    </div>
                    <div>
                        <i class="fas fa-box fa-3x" style="color: #667eea; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card" style="border-left: 4px solid #10b981;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Vendor</h6>
                        <h2 class="mb-0" style="color: #10b981;">{{ $total_vendor }}</h2>
                        <small class="text-success"><i class="fas fa-handshake"></i> Bekerjasama</small>
                    </div>
                    <div>
                        <i class="fas fa-building fa-3x" style="color: #10b981; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card" style="border-left: 4px solid #f59e0b;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total User</h6>
                        <h2 class="mb-0" style="color: #f59e0b;">{{ $total_user }}</h2>
                        <small class="text-info"><i class="fas fa-users"></i> Pengguna</small>
                    </div>
                    <div>
                        <i class="fas fa-users fa-3x" style="color: #f59e0b; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-line me-2"></i> Ringkasan Sistem
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <i class="fas fa-tint fa-5x mb-3" style="color: #667eea; opacity: 0.5;"></i>
                    <h4>Sistem Manajemen Depot Air Minum dan LPG</h4>
                    <p class="text-muted">Kelola stok, transaksi, dan laporan dengan mudah dan efisien.</p>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <h3 style="color: #667eea;">180K+</h3>
                            <small class="text-muted">Transaksi</small>
                        </div>
                        <div class="col-md-4">
                            <h3 style="color: #10b981;">500+</h3>
                            <small class="text-muted">Produk</small>
                        </div>
                        <div class="col-md-4">
                            <h3 style="color: #f59e0b;">24/7</h3>
                            <small class="text-muted">Support</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-exclamation-triangle me-2"></i> Stok Menipis
            </div>
            <div class="card-body">
                @if($barang_stok_rendah->isEmpty())
                <div class="text-center py-3 text-muted">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <p class="mb-0">Semua stok aman</p>
                </div>
                @else
                <div class="list-group list-group-flush">
                    @foreach($barang_stok_rendah as $barang)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $barang->nama }}</strong>
                                <br><small class="text-muted">{{ $barang->satuan }}</small>
                            </div>
                            <span class="badge bg-{{ $barang->stok < 10 ? 'danger' : 'warning' }}">
                                {{ $barang->stok }} {{ $barang->satuan }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-rocket me-2"></i> Quick Actions
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('barang.create') }}" class="text-decoration-none">
                            <div class="p-4 border rounded" style="background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);">
                                <i class="fas fa-plus-circle fa-3x mb-3" style="color: #667eea;"></i>
                                <h6>Tambah Barang</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="text-decoration-none">
                            <div class="p-4 border rounded" style="background: linear-gradient(135deg, #10b98120 0%, #059e6920 100%);">
                                <i class="fas fa-shopping-cart fa-3x mb-3" style="color: #10b981;"></i>
                                <h6>Transaksi Baru</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="text-decoration-none">
                            <div class="p-4 border rounded" style="background: linear-gradient(135deg, #f59e0b20 0%, #d9770920 100%);">
                                <i class="fas fa-file-alt fa-3x mb-3" style="color: #f59e0b;"></i>
                                <h6>Lihat Laporan</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="text-decoration-none">
                            <div class="p-4 border rounded" style="background: linear-gradient(135deg, #ef444420 0%, #dc262620 100%);">
                                <i class="fas fa-cog fa-3x mb-3" style="color: #ef4444;"></i>
                                <h6>Pengaturan</h6>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection