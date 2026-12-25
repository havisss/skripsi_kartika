@extends('layouts.admin')

@section('title', 'Ringkasan Pimpinan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ringkasan pimpinan</h1>
        <p class="page-subtitle">Pantauan kinerja penjualan dan pesanan masuk CV Budi Luhur Abadi.</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('pimpinan.report') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            <span>Buka laporan penjualan</span>
        </a>
    </div>
</div>

<section class="stats-row" aria-label="Ringkasan angka">
    <div class="stat-card">
        <span class="stat-label">Total omset</span>
        <div class="stat-value stat-value-accent">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <span class="stat-meta">Akumulasi pesanan terbayar</span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Total pesanan</span>
        <div class="stat-value">{{ number_format($totalOrders, 0, ',', '.') }}</div>
        <span class="stat-meta">Seluruh transaksi tercatat</span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Katalog produk</span>
        <div class="stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
        <span class="stat-meta">Barang, jasa, dan paket aktif</span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Belum bayar</span>
        <div class="stat-value">{{ number_format($pendingOrders, 0, ',', '.') }}</div>
        <span class="stat-meta">Menunggu pembayaran pelanggan</span>
    </div>
</section>

<section class="panel panel-tight">
    <div class="panel-header panel-header-bordered">
        <h2 class="panel-title">Pesanan masuk terbaru</h2>
        <a href="{{ route('pimpinan.report') }}" class="panel-link">Rekap laporan</a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="empty-state">
            <p class="empty-state-title">Belum ada pesanan masuk</p>
            <p class="empty-state-desc">Transaksi terbaru akan ditampilkan otomatis di sini.</p>
        </div>
    @else
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. invoice</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="col-right">Total</th>
                        <th class="col-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td class="cell-invoice">{{ $order->order_number }}</td>
                            <td class="cell-primary">{{ $order->user->name }}</td>
                            <td class="cell-date">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="status-pill status-{{ $order->status }}">
                                    <span class="status-dot" aria-hidden="true"></span>
                                    <span>{{ $order->status === 'pending' ? 'Belum bayar' : ucfirst($order->status) }}</span>
                                </span>
                            </td>
                            <td class="col-right cell-price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="col-center">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
