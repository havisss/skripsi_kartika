@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('extra-styles')
<style>
    .top-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 24px;
    }

    .mini-stats-stack {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 24px;
    }

    @media (max-width: 1024px) {
        .top-stats-grid {
            grid-template-columns: 1fr;
        }
        .earnings-card {
            grid-column: span 1 !important;
        }
        .dashboard-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    .left-col, .right-col {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* Earnings Card (Minimalist) */
    .earnings-card {
        background: linear-gradient(135deg, #4f46e5, #4338ca);
        color: #ffffff;
        border-radius: 12px;
        padding: 24px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 180px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        grid-column: span 2;
    }

    .earnings-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .earnings-title {
        font-size: 0.8rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.7);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .sparkline-container {
        width: 100px;
        height: 30px;
        opacity: 0.7;
    }

    .earnings-value {
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 6px;
    }

    .earnings-badge {
        display: inline-flex;
        align-items: center;
        background-color: rgba(255, 255, 255, 0.12);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 600;
        color: #ffffff;
    }

    /* Card Header Styling */
    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
    }

    .card-header-flex h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }

    .card-link {
        color: var(--primary-blue);
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
    }

    /* Lists */
    .invoice-list, .project-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .invoice-item, .project-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .invoice-item:last-child, .project-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .invoice-client, .project-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .client-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .client-info h4, .project-details h4 {
        font-size: 0.88rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 1px;
    }

    .client-info p, .project-details p {
        font-size: 0.75rem;
        color: #64748b;
    }

    .invoice-meta {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .invoice-price, .project-price {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
    }

    .banner-card {
        background-color: #0f172a;
        border-radius: 12px;
        padding: 24px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
    }

    .banner-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .banner-icon {
        width: 36px;
        height: 36px;
        background-color: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #ffffff;
    }

    .banner-text h4 {
        font-size: 0.9rem;
        font-weight: 700;
    }

    .banner-text p {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .banner-btn {
        background-color: var(--primary-blue);
        color: #ffffff;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }

    .banner-btn:hover {
        background-color: var(--primary-blue-hover);
    }

    /* Mini Stats Card (Minimalist) */
    .mini-stats-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .mini-stat-card {
        background-color: #ffffff;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
    }

    .mini-stat-badge {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        background-color: #f1f5f9;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .mini-stat-info h5 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1px;
    }

    .mini-stat-info p {
        font-size: 0.75rem;
        color: #64748b;
    }

    /* Project Icon Style */
    .project-icon {
        width: 32px;
        height: 32px;
        background-color: #f1f5f9;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    /* Recommended Project Card (Minimalist) */
    .recom-card {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .recom-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .recom-author {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .recom-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.7rem;
    }

    .recom-author-info h4 {
        font-size: 0.8rem;
        font-weight: 700;
        color: #1e293b;
    }

    .recom-author-info p {
        font-size: 0.7rem;
        color: #64748b;
    }

    .recom-badge {
        background-color: rgba(91, 96, 229, 0.1);
        color: var(--primary-blue);
        font-size: 0.7rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .recom-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .recom-desc {
        font-size: 0.8rem;
        color: #64748b;
        line-height: 1.4;
    }

    .recom-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 6px;
        border-top: 1px solid #f1f5f9;
        padding-top: 12px;
    }

    .recom-price {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
    }

    .recom-price span {
        font-size: 0.7rem;
        font-weight: 500;
        color: #64748b;
    }

    .recom-pill {
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 600;
        color: #64748b;
    }
</style>
@endsection

@section('content')
<!-- Top Stats Row (3 Columns: Earnings col-span-2, Stats stacked in col-3) -->
<div class="top-stats-grid">
    <!-- Earnings Card -->
    <div class="earnings-card">
        <div class="earnings-header">
            <span class="earnings-title">Earnings (Total Omset)</span>
            <div class="sparkline-container">
                <svg viewBox="0 0 100 30" width="100%" height="100%">
                    <path d="M0 25 Q15 5, 30 18 T60 8 T90 22 T100 12" fill="none" stroke="rgba(255,255,255,0.65)" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
        <div class="earnings-body">
            <div class="earnings-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="earnings-badge">
                <i class="fa-solid fa-arrow-trend-up" style="margin-right: 6px;"></i>
                <span>+10% since last month</span>
            </div>
        </div>
    </div>

    <!-- Stacked Mini Stats Column -->
    <div class="mini-stats-stack">
        <!-- Stat 1: Total Orders -->
        <div class="mini-stat-card">
            <div class="mini-stat-badge">
                {{ $totalOrders }}
            </div>
            <div class="mini-stat-info">
                <h5>Total Orders</h5>
                <p>In top 30% of sales activity</p>
            </div>
        </div>

        <!-- Stat 2: Total Products -->
        <div class="mini-stat-card">
            <div class="mini-stat-badge">
                {{ $totalProducts }}
            </div>
            <div class="mini-stat-info">
                <h5>Total Products</h5>
                <p>Active items in database</p>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Content Grid -->
<div class="dashboard-grid">
    <!-- Left Column -->
    <div class="left-col">
        <!-- Recent Invoices (Recent Orders) -->
        <div class="card recent-invoices-card">
            <div class="card-header-flex">
                <h3>Recent Invoices</h3>
                <a href="{{ route('admin.orders') }}" class="card-link">See all invoices</a>
            </div>

            @if($recentOrders->isEmpty())
                <p style="color: var(--text-muted); text-align: center; padding: 24px; font-size: 0.9rem;">Belum ada invoice pesanan masuk.</p>
            @else
                <div class="invoice-list">
                    @foreach($recentOrders->take(4) as $order)
                        @php
                            $initials = '';
                            $parts = explode(' ', $order->user->name);
                            $initials .= strtoupper(substr($parts[0], 0, 1));
                            if (count($parts) > 1) {
                                $initials .= strtoupper(substr($parts[1], 0, 1));
                            }
                        @endphp
                        <div class="invoice-item">
                            <div class="invoice-client">
                                <div class="client-avatar">
                                    {{ $initials }}
                                </div>
                                <div class="client-info">
                                    <h4>{{ $order->user->name }}</h4>
                                    <p>{{ $order->order_number }}</p>
                                </div>
                            </div>
                            <div class="invoice-meta">
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <div class="invoice-price">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Engage Banner -->
        <div class="banner-card">
            <div class="banner-left">
                <div class="banner-icon">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div class="banner-text">
                    <h4>Hubungi Pelanggan</h4>
                    <p>Sambungkan layanan ke admin melalui chat WhatsApp</p>
                </div>
            </div>
            <a href="https://wa.me/6281239334764" target="_blank" class="banner-btn">Chat Sekarang</a>
        </div>
    </div>

    <!-- Right Column -->
    <div class="right-col">
        <!-- Your Projects (Catalog Quickview) -->
        <div class="card projects-card">
            <div class="card-header-flex">
                <h3>Your Projects</h3>
                <a href="{{ route('admin.products') }}" class="card-link">See all projects</a>
            </div>

            @php
                $topProducts = \App\Models\Product::with('category')->latest()->take(2)->get();
            @endphp

            @if($topProducts->isEmpty())
                <p style="color: var(--text-muted); text-align: center; padding: 12px; font-size: 0.85rem;">Belum ada katalog produk.</p>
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
                                    <p>{{ $prod->category->name }}</p>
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

        <!-- Recommended Project -->
        <div class="card recom-card">
            <div class="recom-header">
                <div class="recom-author">
                    <div class="recom-avatar">BL</div>
                    <div class="recom-author-info">
                        <h4>Budi Luhur Bot</h4>
                        <p>Updated Just Now</p>
                    </div>
                </div>
                <span class="recom-badge">Promo</span>
            </div>
            
            <h3 class="recom-title">Paket CCTV Hikvision 4 Kamera + Jasa Pasang</h3>
            <p class="recom-desc">Paket CCTV lengkap paling laris! Free jasa instalasi & setup online ke smartphone Anda.</p>
            
            <div class="recom-footer">
                <div class="recom-price">Rp 2.750K <span>/ paket</span></div>
                <span class="recom-pill">Best Seller</span>
            </div>
        </div>
    </div>
</div>
@endsection
