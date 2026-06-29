@extends('layouts.app')

@section('title', 'Solusi Enterprise IT')

@section('hero')
<section class="hero-enterprise">
    <div class="container hero-grid">
        <div class="hero-content">
            <div class="hero-badge reveal">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Partner Teknologi Terpercaya Sejak 2010
            </div>
            <h1 class="hero-title reveal stagger-children">
                Membangun <span>Infrastruktur IT</span> yang Aman &amp; Tangguh
            </h1>
            <p class="hero-desc reveal stagger-children">
                CV Budi Luhur Abadi menyediakan solusi komprehensif untuk sistem keamanan CCTV, manajemen pencetakan (Managed Print Services), dan infrastruktur jaringan berskala enterprise.
            </p>
            <div class="hero-actions reveal stagger-children">
                <a href="#solusi" class="btn btn-primary">Lihat Solusi</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Konsultasi Gratis</a>
            </div>
        </div>
        <div class="hero-visual reveal-right">
            <div class="hero-image-wrapper">
                <img src="{{ asset('images/hero-corporate.png') }}" alt="Modern Corporate Environment">
            </div>
            <div class="hero-floating-card">
                <div class="floating-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <div class="floating-text">
                    <h4>99.9% Uptime</h4>
                    <p>SLA Terjamin</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Section -->
<section class="trust-section reveal">
    <div class="container">
        <div class="trust-label">Dipercaya oleh 500+ Perusahaan di Jawa Timur</div>
        <div class="logo-cloud">
            <div class="logo-item">PERTAMINA</div>
            <div class="logo-item">PELINDO</div>
            <div class="logo-item">BANK JATIM</div>
            <div class="logo-item">TELKOM</div>
            <div class="logo-item">SEMEN INDONESIA</div>
        </div>
    </div>
</section>
@endsection

@section('content')
<!-- Solutions Section -->
<section id="solusi" class="solutions-section">
    <div class="text-center reveal stagger-children">
        <h2 class="section-title">Solusi Terintegrasi</h2>
        <p class="section-subtitle mx-auto">Kami memahami bahwa setiap industri memiliki tantangan unik. Solusi kami dirancang untuk memastikan keamanan, efisiensi, dan skalabilitas.</p>
    </div>
    <div class="solutions-grid">
        <div class="solution-card reveal stagger-children">
            <div class="solution-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
            </div>
            <h3>Sistem Keamanan CCTV</h3>
            <p>Pengawasan real-time 24/7 dengan resolusi tinggi, integrasi AI untuk deteksi wajah, dan manajemen terpusat untuk berbagai lokasi.</p>
            <a href="#katalog" class="solution-link">Jelajahi Produk <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></a>
        </div>
        <div class="solution-card reveal stagger-children">
            <div class="solution-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
            </div>
            <h3>Managed Print Services</h3>
            <p>Optimalisasi biaya pencetakan dengan mesin copier high-end, maintenance terjadwal, dan penyediaan tinta otomatis.</p>
            <a href="#katalog" class="solution-link">Jelajahi Produk <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></a>
        </div>
        <div class="solution-card reveal stagger-children">
            <div class="solution-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <h3>Infrastruktur Jaringan</h3>
            <p>Pembangunan backbone jaringan (fiber/UTP), konfigurasi switch/router skala enterprise, dan optimasi arsitektur IT.</p>
            <a href="#katalog" class="solution-link">Jelajahi Layanan <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></a>
        </div>
    </div>
</section>

<!-- Product Catalog -->
<section id="katalog" class="products-section">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom: 40px;" class="reveal">
        <div>
            <h2 class="section-title" style="margin-bottom:8px;">Katalog Produk</h2>
            <p class="section-subtitle" style="margin-bottom:0;">Perangkat keras dan layanan bersertifikat untuk bisnis Anda.</p>
        </div>
        
        <form action="{{ route('home') }}" method="GET" style="display:flex; gap:12px;">
            <select name="category" class="form-control" style="width: 200px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <option value="Barang" {{ request('category') == 'Barang' ? 'selected' : '' }}>Barang / Perangkat</option>
                <option value="Jasa" {{ request('category') == 'Jasa' ? 'selected' : '' }}>Jasa Instalasi</option>
                <option value="Paket" {{ request('category') == 'Paket' ? 'selected' : '' }}>Paket Solusi</option>
            </select>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="alert alert-info reveal">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            Tidak ada produk yang ditemukan.
        </div>
    @else
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-card reveal">
                    <div class="product-img-wrap">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <img src="{{ asset('images/industry-corporate.png') }}" alt="Product Placeholder" loading="lazy">
                        @endif
                        <span class="product-badge">{{ $product->category }}</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Enterprise Grade</div>
                        <h3 class="product-title">
                            <a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a>
                        </h3>
                        <div class="product-meta">
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            @if($product->category !== 'Jasa')
                                <div class="product-stock {{ $product->stock > 0 ? 'stock-in' : 'stock-out' }}">
                                    @if($product->stock > 0)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Tersedia ({{ $product->stock }})
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg> Habis
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

@section('contact-section')
<section class="cta-section reveal">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Siap Mengoptimalkan Infrastruktur IT Anda?</h2>
            <p class="cta-desc">Jadwalkan sesi konsultasi gratis dengan tim expert kami untuk menilai kebutuhan sistem keamanan dan infrastruktur jaringan perusahaan Anda.</p>
            <div style="display:flex; justify-content:center; gap:16px;">
                <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 14px 32px; font-size: 1.05rem;">
                    Jadwalkan Konsultasi <svg style="margin-left:8px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
