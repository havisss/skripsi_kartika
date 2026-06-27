@extends('layouts.app')

@section('title', 'Selamat Datang')

@if(!request('category') && !request('q'))
@section('hero')
<!-- 1. Luxury Full-Screen Hero Banner (Tamara Style) -->
<header class="hero-wrapper" style="background-image: url('{{ asset('images/hero-bg.png') }}');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="hero-subtitle mb-2">CV Budi Luhur Abadi</p>
        <h1 class="hero-title-gold">Sistem Keamanan & Teknologi Kantor</h1>
        
        <div class="gold-divider">
            <span class="gold-line"></span>
            <span class="gold-icon">💎</span>
            <span class="gold-line"></span>
        </div>

        <p class="hero-desc">Penyedia terpercaya untuk kamera pengawas CCTV resolusi tinggi, printer & mesin fotokopi, serta pengerjaan instalasi bergaransi resmi oleh teknisi berpengalaman.</p>
        
        <a href="#katalog" class="btn-gold-outline">
            Lihat Katalog <span style="margin-left: 8px;">&rarr;</span>
        </a>
    </div>
</header>

<!-- 2. Infinite Marquee Ticker Banner -->
<div class="ticker-wrap shadow">
    <div class="ticker">
        <span class="ticker-item"><i class="fa-solid fa-video"></i> CCTV High-Resolution Grade A</span>
        <span class="ticker-item"><i class="fa-solid fa-print"></i> Unit Fotokopi & Printer Kantor</span>
        <span class="ticker-item"><i class="fa-solid fa-screwdriver-wrench"></i> Jasa Instalasi & Setting Online</span>
        <span class="ticker-item"><i class="fa-solid fa-shield-halved"></i> Jaminan Garansi Resmi 1 Tahun</span>
        <!-- Duplicate for infinite marquee looping -->
        <span class="ticker-item"><i class="fa-solid fa-video"></i> CCTV High-Resolution Grade A</span>
        <span class="ticker-item"><i class="fa-solid fa-print"></i> Unit Fotokopi & Printer Kantor</span>
        <span class="ticker-item"><i class="fa-solid fa-screwdriver-wrench"></i> Jasa Instalasi & Setting Online</span>
        <span class="ticker-item"><i class="fa-solid fa-shield-halved"></i> Jaminan Garansi Resmi 1 Tahun</span>
    </div>
</div>
@endsection
@endif

@section('content')
<!-- 3. Floating Quick-Category Cards (Boxed) -->
<section class="floating-categories" style="{{ (request('category') || request('q')) ? 'margin-top: 40px;' : '' }}">
    <a href="{{ route('home', ['category' => 'cctv-security']) }}" class="cat-float-card">
        <i class="fa-solid fa-video cat-float-icon"></i>
        <span class="cat-float-title">CCTV & Keamanan</span>
    </a>
    
    <a href="{{ route('home', ['category' => 'office-printer-photocopier']) }}" class="cat-float-card">
        <i class="fa-solid fa-print cat-float-icon"></i>
        <span class="cat-float-title">Fotokopi & Printer</span>
    </a>
    
    <a href="{{ route('home', ['category' => 'jasa-pemasangan']) }}" class="cat-float-card">
        <i class="fa-solid fa-screwdriver-wrench cat-float-icon"></i>
        <span class="cat-float-title">Jasa Instalasi</span>
    </a>
    
    <a href="{{ route('home', ['category' => 'jasa-pemasangan', 'q' => 'paket']) }}" class="cat-float-card">
        <i class="fa-solid fa-box-open cat-float-icon"></i>
        <span class="cat-float-title">Paket Bundling</span>
    </a>
</section>

<!-- 4. About & Advisory Section (Stats on Left, Collage on Right) -->
<section class="advisory-section">
    <!-- Left: Story & Stats -->
    <div>
        <h2 class="serif-title" style="font-size: 2.4rem; line-height: 1.2; margin-bottom: 16px;">
            Mitra Sistem Integrasi & Operasional Kantor Anda
        </h2>
        <p style="color: var(--gray-700); font-size: 1rem; line-height: 1.7; margin-bottom: 24px;">
            Sejak didirikan, CV Budi Luhur Abadi telah berkomitmen membantu perkantoran, perumahan, dan industri di Jawa Timur dalam melengkapi sistem keamanan canggih serta printer fotokopi andal dengan dukungan tim teknisi berpengalaman.
        </p>

        <div class="stats-layout-grid">
            <div class="stat-box">
                <div class="stat-number">15+</div>
                <div class="stat-desc">Tahun Pengalaman</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">2k+</div>
                <div class="stat-desc">Pelanggan Puas</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">150+</div>
                <div class="stat-desc">Proyek Terpasang</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">100%</div>
                <div class="stat-desc">Garansi Resmi</div>
            </div>
        </div>
    </div>

    <!-- Right: Collage Layout with Seal Badge -->
    <div class="collage-wrapper">
        <img src="{{ asset('images/collage-cctv.png') }}" alt="CCTV Installation" class="collage-img-1">
        <img src="{{ asset('images/collage-copier.png') }}" alt="Printer Copier Unit" class="collage-img-2">
        <div class="badge-seal">
            <span>Best</span>
            <span style="color: var(--accent-light); font-size: 0.9rem; font-weight: 900;">Service</span>
            <span>100%</span>
        </div>
    </div>
</section>

<!-- 5. "Our Services" Highlight Grid -->
<section style="margin: 100px 0;">
    <div class="services-section-title">
        <h2 class="serif-title" style="font-size: 2.4rem; margin-bottom: 12px;">Layanan Unggulan Kami</h2>
        <p style="color: var(--gray-400); font-size: 1.05rem;">Kami mendampingi Anda dari proses pemilihan unit hingga instalasi kabel dan perawatan berkala</p>
    </div>

    <div class="services-grid">
        <!-- Highlighted Service 1 -->
        <div class="service-card highlighted">
            <div class="service-icon-wrapper">
                <i class="fa-solid fa-video"></i>
            </div>
            <h3 class="service-title">Instalasi CCTV & DVR</h3>
            <p class="service-desc">Layanan mounting kamera indoor/outdoor, penarikan kabel coaxial/LAN yang rapi, setting DVR online agar bisa dipantau langsung dari smartphone Anda.</p>
            <a href="{{ route('home', ['category' => 'jasa-pemasangan']) }}" class="btn-link">Lihat Jasa Pemasangan &rarr;</a>
        </div>

        <!-- Service 2 -->
        <div class="service-card">
            <div class="service-icon-wrapper">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
            <h3 class="service-title">Servis Mesin Fotokopi</h3>
            <p class="service-desc">Teknisi panggilan siap datang ke lokasi kantor Anda untuk menangani keluhan paper-jam, pengisian toner, pembersihan drum, hingga ganti sparepart.</p>
            <a href="{{ route('home', ['category' => 'jasa-pemasangan']) }}" class="btn-link">Hubungi Teknisi &rarr;</a>
        </div>

        <!-- Service 3 -->
        <div class="service-card">
            <div class="service-icon-wrapper">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="service-title">Paket Bundling Hemat</h3>
            <p class="service-desc">Ingin terima beres? Kami menyediakan paket pasang lengkap CCTV 4/8/16 channel beserta media penyimpanan HDD, kabel, dan gratis jasa instalasi.</p>
            <a href="{{ route('home', ['q' => 'paket']) }}" class="btn-link">Lihat Paket Hemat &rarr;</a>
        </div>

        <!-- Service 4 -->
        <div class="service-card">
            <div class="service-icon-wrapper">
                <i class="fa-solid fa-headset"></i>
            </div>
            <h3 class="service-title">Konsultasi Sistem Gratis</h3>
            <p class="service-desc">Diskusikan rancangan tata letak kamera keamanan dan kebutuhan printer bulanan kantor Anda dengan tim ahli kami secara gratis dan ramah.</p>
            <a href="{{ route('home') }}" class="btn-link">Mulai Konsultasi &rarr;</a>
        </div>
    </div>
</section>

<!-- 6. "Discover Your Perfect Match" Product Grid (Glassmorphism theme) -->
<section id="katalog" style="margin: 80px 0; scroll-margin-top: 100px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h2 class="serif-title" style="font-size: 2.4rem; margin-bottom: 8px;">Rekomendasi Produk & Paket Unggulan</h2>
            <p style="color: var(--gray-400); font-size: 1rem;">Temukan produk pilihan dengan status ketersediaan stok real-time</p>
        </div>

        <!-- Inline Category Filters -->
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('home', request()->only('q')) }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('home', array_merge(request()->only('q'), ['category' => $cat->slug])) }}" class="btn btn-sm {{ request('category') == $cat->slug ? 'btn-primary' : 'btn-outline' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    @if($products->isEmpty())
        <div class="card" style="text-align: center; padding: 48px;">
            <span style="font-size: 3rem;">📦</span>
            <h3 style="margin-top: 16px; font-weight: 700;">Produk Tidak Ditemukan</h3>
            <p style="color: var(--gray-400); margin-top: 8px;">Cobalah mereset filter atau mencari dengan kata kunci lain.</p>
            <a href="{{ route('home') }}" class="btn btn-primary btn-sm" style="margin-top: 16px;">Lihat Semua Produk</a>
        </div>
    @else
        <div class="landing-products-grid">
            @foreach($products as $product)
                <article class="glass-product-card">
                    <!-- Product Image -->
                    <div class="glass-product-image-wrapper">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="glass-product-image">
                        @else
                            <div style="width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; background-color: var(--gray-100); color: var(--gray-400); font-weight: 700; font-size: 0.9rem;">
                                Tidak Ada Gambar
                            </div>
                        @endif
                    </div>

                    <!-- Glassmorphic Details Overlay Card -->
                    <div class="glass-overlay-card">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.75rem; color: var(--gray-600); font-weight: 700; text-transform: uppercase;">
                                {{ $product->category->name }}
                            </span>
                            <span class="glass-product-badge @if($product->type == 'barang') badge-barang @elseif($product->type == 'jasa') badge-jasa @else badge-paket @endif">
                                {{ $product->type }}
                            </span>
                        </div>
                        
                        <a href="{{ route('product.show', $product->slug) }}" class="glass-product-name" title="{{ $product->name }}">
                            {{ $product->name }}
                        </a>

                        <div class="glass-product-meta">
                            <span class="glass-product-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            
                            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-primary btn-sm" style="padding: 6px 12px; font-size: 0.8rem; border-radius: 20px;">
                                Detail &rarr;
                            </a>
                        </div>

                        <!-- Stock Info inside Overlay -->
                        <div style="font-size: 0.75rem; color: var(--gray-700); margin-top: 4px;">
                            @if($product->type == 'jasa')
                                <span class="stock-in">🟢 Layanan Siap Dikerjakan</span>
                            @else
                                @if($product->stock > 0)
                                    Stok: <span class="stock-in">{{ $product->stock }} unit</span>
                                @else
                                    <span class="stock-out">🔴 Stok Habis</span>
                                @endif
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection

@section('contact-section')
<!-- 7. Full-Width Dark Contact Section -->
<section class="full-width-contact">
    <div class="container contact-grid">
        <!-- Contact Form Column -->
        <div class="contact-form-col">
            <h2 class="serif-title text-white" style="font-size: 2.4rem; margin-bottom: 12px;">Fale Conosco / Hubungi Kami</h2>
            <p>Kirimkan pesan kepada kami dengan mengisi formulir di bawah ini. Kami akan membalas pesan Anda sesegera mungkin!</p>
            
            <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih! Pesan Anda simulasi terkirim.');">
                <div class="form-group">
                    <input type="text" class="form-input-dark" placeholder="Nama Lengkap Anda*" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <input type="email" class="form-input-dark" placeholder="Alamat Email Anda*" required>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-input-dark" placeholder="Nomor Telepon / WhatsApp*" required>
                    </div>
                </div>
                <div class="form-group">
                    <textarea class="form-input-dark" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                </div>
                <button type="submit" class="btn-contact">
                    KIRIM PESAN
                </button>
            </form>
        </div>

        <!-- Contact Info Column -->
        <div class="contact-info-col">
            <div class="info-block">
                <div class="info-title">🏢 Alamat Kantor Pusat</div>
                <div class="info-value">CV Budi Luhur Abadi<br>Jl. Budi Luhur No. 12, Kota Surabaya, Jawa Timur</div>
            </div>
            
            <div class="info-block">
                <div class="info-title">⏰ Jam Kerja Operasional</div>
                <div class="info-value">Senin - Jumat: 07:30 - 17:00 WIB<br>Sabtu: 08:00 - 13:00 WIB</div>
            </div>

            <div class="info-block">
                <div class="info-title">📞 Telepon & WhatsApp Resmi</div>
                <div class="info-value phone">(47) 3084-5500</div>
                <small style="color: var(--gray-400); display: block; margin-top: 4px;">*Dapatkan konsultasi sistem dan penawaran langsung.</small>
            </div>
        </div>
    </div>
</section>
@endsection
