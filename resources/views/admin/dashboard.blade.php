@extends('layouts.admin')

@section('title', 'Ringkasan Admin')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ringkasan operasional</h1>
        <p class="page-subtitle">Pantauan omset, pesanan masuk, dan performa katalog CV Budi Luhur Abadi.</p>
    </div>
    <div class="page-header-actions">
        <span class="period-meta">Tahun {{ date('Y') }}</span>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Tambah produk</span>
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
        <span class="stat-label">Menunggu pembayaran</span>
        <div class="stat-value">{{ number_format($pendingOrders, 0, ',', '.') }}</div>
        <span class="stat-meta">Pesanan berstatus pending</span>
    </div>
</section>

<div class="dashboard-split">
    <div class="dashboard-col">
        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Tren omset bulanan</h2>
                <span class="panel-meta">Jan – Des {{ date('Y') }}</span>
            </div>
            <div class="chart-wrap">
                <canvas id="revenueChart"></canvas>
            </div>
        </section>

        <section class="panel panel-tight">
            <div class="panel-header panel-header-bordered">
                <h2 class="panel-title">Transaksi terbaru</h2>
                <a href="{{ route('admin.orders') }}" class="panel-link">Lihat semua</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="empty-state">
                    <p class="empty-state-title">Belum ada transaksi</p>
                    <p class="empty-state-desc">Pesanan baru dari pelanggan akan muncul di sini.</p>
                </div>
            @else
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. invoice</th>
                                <th>Pelanggan</th>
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
    </div>

    <div class="dashboard-col">
        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Aksi cepat</h2>
            </div>
            <div class="action-list">
                <a href="{{ route('admin.products.create') }}" class="action-row">
                    <span class="action-row-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        <span>Tambah produk baru</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
                <a href="{{ route('admin.orders') }}" class="action-row">
                    <span class="action-row-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        <span>Verifikasi pesanan</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
                <a href="{{ route('admin.report') }}" class="action-row">
                    <span class="action-row-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                        <span>Cetak laporan penjualan</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
                <a href="{{ route('admin.customers') }}" class="action-row">
                    <span class="action-row-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                        <span>Daftar pelanggan</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Produk terlaris</h2>
                <a href="{{ route('admin.products') }}" class="panel-link">Katalog</a>
            </div>

            @if($topProducts->isEmpty())
                <div class="empty-state" style="padding: 24px 12px;">
                    <p class="empty-state-desc">Belum ada data penjualan produk.</p>
                </div>
            @else
                <div class="ranked-list">
                    @foreach($topProducts as $idx => $prod)
                        <div class="ranked-item">
                            <div class="ranked-left">
                                <span class="ranked-index">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="ranked-info">
                                    <div class="ranked-name">{{ $prod->name }}</div>
                                    <div class="ranked-sub">{{ $prod->category->name }} · <span class="mono">{{ $prod->total_sold }}</span> terjual</div>
                                </div>
                            </div>
                            <span class="ranked-price">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

@section('extra-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('revenueChart');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        const monthlyData = @json($monthlyRevenue);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Omset',
                    data: monthlyData,
                    borderColor: '#1D4ED8',
                    backgroundColor: 'rgba(29, 78, 216, 0.06)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.25,
                    pointBackgroundColor: '#1D4ED8',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 3.5,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#171717',
                        titleColor: '#FAFAFA',
                        bodyColor: '#E5E5E5',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        titleFont: { family: 'IBM Plex Sans', size: 12, weight: '500' },
                        bodyFont: { family: 'IBM Plex Mono', size: 12 },
                        callbacks: {
                            label: function(context) {
                                const val = context.parsed.y || 0;
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: {
                            color: 'rgba(23, 23, 23, 0.07)'
                        },
                        ticks: {
                            color: '#737373',
                            padding: 8,
                            font: { family: 'IBM Plex Mono', size: 11 },
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1).replace('.0', '') + ' jt';
                                }
                                if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + ' rb';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    },
                    x: {
                        border: { display: false },
                        grid: { display: false },
                        ticks: {
                            color: '#737373',
                            padding: 8,
                            font: { family: 'IBM Plex Mono', size: 11 }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
