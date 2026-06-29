@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('extra-styles')
<style>
    /* Top KPI Grid */
    .top-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 32px;
    }

    @media (max-width: 1200px) {
        .top-stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
    }

    @media (max-width: 640px) {
        .top-stats-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    /* Modern KPI Cards */
    .kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -8px rgba(91, 96, 229, 0.15), 0 4px 12px -2px rgba(0, 0, 0, 0.04);
        border-color: #cbd5e1;
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .kpi-card-revenue::before { background: linear-gradient(90deg, #5b60e5, #3b82f6); }
    .kpi-card-orders::before { background: linear-gradient(90deg, #2ccb76, #10b981); }
    .kpi-card-products::before { background: linear-gradient(90deg, #a855f7, #6366f1); }
    .kpi-card-pending::before { background: linear-gradient(90deg, #f59e0b, #ef4444); }

    .kpi-card:hover::before {
        opacity: 1;
    }

    .kpi-icon-wrapper {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .kpi-card:hover .kpi-icon-wrapper {
        transform: scale(1.1) rotate(3deg);
    }

    /* Colors and soft backgrounds for icons */
    .kpi-revenue {
        background: linear-gradient(135deg, rgba(91, 96, 229, 0.15), rgba(59, 130, 246, 0.1));
        color: #5b60e5;
    }

    .kpi-orders {
        background: linear-gradient(135deg, rgba(44, 203, 118, 0.15), rgba(16, 185, 129, 0.1));
        color: #2ccb76;
    }

    .kpi-products {
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15), rgba(99, 102, 241, 0.1));
        color: #a855f7;
    }

    .kpi-pending {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(239, 68, 68, 0.1));
        color: #f59e0b;
    }

    .kpi-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .kpi-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    /* Main Dashboard Grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 32px;
    }

    @media (max-width: 1024px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }
    }

    .left-col, .right-col {
        display: flex;
        flex-direction: column;
        gap: 32px;
    }

    /* Custom Card Styling */
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 28px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        transition: box-shadow 0.3s ease;
    }

    .dashboard-card:hover {
        box-shadow: var(--shadow-md);
    }

    /* Card Header */
    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .card-header-flex h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-link {
        color: var(--primary-blue);
        text-decoration: none;
        font-size: 0.82rem;
        font-weight: 700;
        transition: color 0.2s ease;
    }

    .card-link:hover {
        color: var(--primary-blue-hover);
        text-decoration: underline;
    }

    /* Chart Container */
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
        margin-top: 12px;
    }

    /* Modern Table design inside card */
    .table-container {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background-color: #f8fafc;
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table td {
        padding: 16px;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .table tbody tr {
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f8fafc !important;
    }

    /* Invoices client styling */
    .client-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        color: #4338ca;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
    }

    /* Quick Actions Grid */
    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        text-decoration: none;
        color: #1e293b;
        font-size: 0.82rem;
        font-weight: 700;
        text-align: center;
        transition: all 0.2s ease;
    }

    .action-btn:hover {
        background-color: rgba(91, 96, 229, 0.05);
        border-color: rgba(91, 96, 229, 0.2);
        color: var(--primary-blue);
        transform: translateY(-3px);
        box-shadow: 0 8px 16px -4px rgba(91, 96, 229, 0.1);
    }

    .action-btn i {
        font-size: 1.5rem;
        color: var(--primary-blue);
        transition: transform 0.2s ease;
    }

    .action-btn:hover i {
        transform: scale(1.15);
    }

    /* Top Products / Catalog List */
    .project-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .project-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .project-item:hover {
        border-color: #e2e8f0;
        background-color: #f8fafc;
        transform: translateX(4px);
    }

    .project-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .project-icon {
        width: 38px;
        height: 38px;
        background-color: #f1f5f9;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .project-details h4 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 2px;
    }

    .project-details p {
        font-size: 0.75rem;
        color: #64748b;
    }

    .project-price {
        font-size: 0.88rem;
        font-weight: 800;
        color: #0f172a;
    }
</style>
@endsection

@section('content')
<!-- Top KPI Stats Row (4 Columns Grid) -->
<div class="top-stats-grid">
    <!-- Stat 1: Total Omset -->
    <div class="kpi-card kpi-card-revenue">
        <div class="kpi-icon-wrapper kpi-revenue">
            <i class="fa-solid fa-rupiah-sign"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Total Omset</span>
            <div class="kpi-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Stat 2: Total Orders -->
    <div class="kpi-card kpi-card-orders">
        <div class="kpi-icon-wrapper kpi-orders">
            <i class="fa-solid fa-file-invoice-dollar"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Total Orders</span>
            <div class="kpi-value">{{ $totalOrders }}</div>
        </div>
    </div>

    <!-- Stat 3: Total Products -->
    <div class="kpi-card kpi-card-products">
        <div class="kpi-icon-wrapper kpi-products">
            <i class="fa-solid fa-box"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Total Produk</span>
            <div class="kpi-value">{{ $totalProducts }}</div>
        </div>
    </div>

    <!-- Stat 4: Pending Orders -->
    <div class="kpi-card kpi-card-pending">
        <div class="kpi-icon-wrapper kpi-pending">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">Order Pending</span>
            <div class="kpi-value">{{ $pendingOrders }}</div>
        </div>
    </div>
</div>

<!-- Bottom Layout Grid -->
<div class="dashboard-grid">
    <!-- Left Column (Analytics and Transactions) -->
    <div class="left-col">
        <!-- Sales Trend Graph (Chart.js) -->
        <div class="dashboard-card sales-chart-card">
            <div class="card-header-flex">
                <h3><i class="fa-solid fa-chart-line" style="color: var(--primary-blue);"></i> Tren Penjualan {{ date('Y') }}</h3>
                <span class="card-link" style="cursor: default;">Laporan Omset Bulanan</span>
            </div>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Recent Invoices (Tabel Modern) -->
        <div class="dashboard-card recent-invoices-card">
            <div class="card-header-flex">
                <h3><i class="fa-solid fa-receipt" style="color: #6366f1;"></i> Transaksi Terbaru</h3>
                <a href="{{ route('admin.orders') }}" class="card-link">Semua Transaksi</a>
            </div>

            @if($recentOrders->isEmpty())
                <p style="color: var(--text-muted); text-align: center; padding: 24px; font-size: 0.9rem;">Belum ada invoice pesanan masuk.</p>
            @else
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>No. Invoice</th>
                                <th>Status</th>
                                <th style="text-align: right;">Total</th>
                                <th style="text-align: center; width: 90px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                @php
                                    $initials = '';
                                    $parts = explode(' ', $order->user->name);
                                    $initials .= strtoupper(substr($parts[0], 0, 1));
                                    if (count($parts) > 1) {
                                        $initials .= strtoupper(substr($parts[1], 0, 1));
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div class="client-avatar">
                                                {{ $initials }}
                                            </div>
                                            <span style="font-weight: 700; color: #1e293b;">{{ $order->user->name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-family: monospace; font-size: 0.85rem; color: #64748b; font-weight: 500;">
                                            {{ $order->order_number }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $order->status }}" style="font-size: 0.72rem; padding: 4px 10px;">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td style="text-align: right; font-weight: 800; color: #0f172a;">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('admin.orders') }}#order-{{ $order->id }}" class="btn btn-outline btn-sm" style="padding: 0 10px; height: 28px; font-size: 0.75rem; border-radius: 6px;">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column (Utilities and Catalog Info) -->
    <div class="right-col">
        <!-- Quick Actions Panel -->
        <div class="dashboard-card quick-actions-card">
            <div class="card-header-flex">
                <h3><i class="fa-solid fa-wand-magic-sparkles" style="color: var(--primary-blue);"></i> Aksi Cepat</h3>
            </div>
            <div class="quick-actions-grid">
                <a href="{{ route('admin.products.create') }}" class="action-btn">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Produk</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="action-btn">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Kelola Invoice</span>
                </a>
                <a href="{{ route('admin.report') }}" class="action-btn">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Laporan Penjualan</span>
                </a>
                <a href="https://wa.me/6281239334764" target="_blank" class="action-btn">
                    <i class="fa-brands fa-whatsapp" style="color: #25d366;"></i>
                    <span>Hubungi WA</span>
                </a>
            </div>
        </div>

        <!-- Top Selling Products (Produk Terlaris) -->
        <div class="dashboard-card products-card">
            <div class="card-header-flex">
                <h3><i class="fa-solid fa-fire" style="color: #f59e0b;"></i> Produk Terlaris</h3>
                <a href="{{ route('admin.products') }}" class="card-link">Lihat Katalog</a>
            </div>

            @if($topProducts->isEmpty())
                <p style="color: var(--text-muted); text-align: center; padding: 12px; font-size: 0.85rem;">Belum ada katalog produk terjual.</p>
            @else
                <div class="project-list">
                    @foreach($topProducts as $prod)
                        <div class="project-item">
                            <div class="project-left">
                                <div class="project-icon">
                                    @if($prod->type === 'barang')
                                        📦
                                    @elseif($prod->type === 'jasa')
                                        🛠️
                                    @else
                                        💼
                                    @endif
                                </div>
                                <div class="project-details">
                                    <h4>{{ $prod->name }}</h4>
                                    <p>{{ $prod->category->name }} &bull; <span style="color: var(--primary-blue); font-weight: 700;">{{ $prod->total_sold }} terjual</span></p>
                                </div>
                            </div>
                            <div class="project-right">
                                <div class="project-price">Rp {{ number_format($prod->price, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('extra-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const monthlyData = @json($monthlyRevenue);
        
        // Dynamic gradient backdrop for chart curve
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(91, 96, 229, 0.3)');
        gradient.addColorStop(1, 'rgba(91, 96, 229, 0.0)');
        
        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Omset Penjualan (Rp)',
                    data: monthlyData,
                    borderColor: '#5b60e5',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#5b60e5',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2.5,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: {
                            family: 'Plus Jakarta Sans',
                            size: 12,
                            weight: 'bold'
                        },
                        bodyFont: {
                            family: 'Plus Jakarta Sans',
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        grid: {
                            borderDash: [5, 5],
                            color: '#e2e8f0',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value, index, values) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1).replace('.0', '') + 'M';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'k';
                                }
                                return 'Rp ' + value;
                            },
                            font: {
                                family: 'Plus Jakarta Sans',
                                size: 11,
                                weight: 500
                            },
                            color: '#64748b',
                            padding: 8
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Plus Jakarta Sans',
                                size: 11,
                                weight: 500
                            },
                            color: '#64748b',
                            padding: 8
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
