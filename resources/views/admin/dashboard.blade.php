@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="admin-layout">
    <!-- Admin Sidebar Navigation -->
    <aside class="admin-sidebar">
        <h3 style="font-weight: 800; margin-bottom: 20px; color: var(--primary); padding-left: 16px;">Navigasi Admin</h3>
        <ul class="admin-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="admin-menu-link active">
                    📊 Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}" class="admin-menu-link">
                    📦 Kelola Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders') }}" class="admin-menu-link">
                    📝 Kelola Pesanan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.report') }}" class="admin-menu-link">
                    📈 Laporan Penjualan
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <main style="padding: 0;">
        <div style="margin-bottom: 32px;">
            <h1 class="section-title">Dashboard Utama</h1>
            <p class="section-subtitle">Ringkasan operasional toko CV Budi Luhur Abadi</p>
        </div>

        <!-- Statistics Grid Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background-color: #dbeafe; color: #1e40af;">📦</div>
                <div class="stat-info">
                    <span class="stat-value">{{ $totalProducts }}</span>
                    <span class="stat-label">Total Produk</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background-color: #fef3c7; color: #92400e;">🛒</div>
                <div class="stat-info">
                    <span class="stat-value">{{ $totalOrders }}</span>
                    <span class="stat-label">Total Pesanan</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background-color: #dcfce7; color: #15803d;">💰</div>
                <div class="stat-info">
                    <span class="stat-value" style="font-size: 1.3rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    <span class="stat-label">Pendapatan</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background-color: #ffeeeb; color: #ef4444;">⏳</div>
                <div class="stat-info">
                    <span class="stat-value">{{ $pendingOrders }}</span>
                    <span class="stat-label">Pending</span>
                </div>
            </div>
        </div>

        <!-- Recent Orders Card List -->
        <div class="card">
            <h3 style="font-weight: 800; border-bottom: 2px solid var(--gray-100); padding-bottom: 12px; margin-bottom: 20px; color: var(--primary);">
                Pesanan Masuk Terbaru
            </h3>

            @if($recentOrders->isEmpty())
                <p style="color: var(--gray-400); text-align: center; padding: 24px;">Belum ada pesanan masuk.</p>
            @else
                <div class="table-container" style="box-shadow: none; border: none; margin-bottom: 0;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th style="text-align: right;">Total</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td><strong style="color: var(--primary);">{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td style="text-align: right; font-weight: 600;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td style="text-align: center;">
                                        <span class="status-badge status-{{ $order->status }}" style="font-size: 0.7rem; padding: 2px 8px;">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm" style="padding: 4px 8px;">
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
    </main>
</div>
@endsection
