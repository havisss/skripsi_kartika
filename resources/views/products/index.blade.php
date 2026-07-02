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
                <a href="{{ route('kontak') }}" class="btn btn-outline">Konsultasi Gratis</a>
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

<!-- Pelanggan Kami (Logo Carousel Slider) -->
<section class="trust-section reveal" style="background-color: var(--bg-surface); padding: 60px 0; border-bottom: 1px solid var(--border);">
    <div class="container">
        <h2 style="font-family: var(--font-heading); font-size: 2.25rem; font-weight: 800; color: var(--primary); text-align: center; margin-bottom: 48px;">Pelanggan Kami</h2>
        
        <!-- Slider Outer -->
        <div style="position: relative; display: flex; align-items: center; justify-content: center; gap: 24px; max-width: 1050px; margin: 0 auto; padding: 0 16px;">
            <!-- Prev Button -->
            <button id="slider-prev" style="background: var(--bg-main); border: 1px solid var(--border); width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--text-secondary); cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); z-index: 10; flex-shrink:0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            
            <!-- Slider Viewport -->
            <div style="overflow: hidden; width: 100%; padding: 10px 0;" id="slider-viewport">
                <div id="slider-track" style="display: flex; gap: 48px; transition: transform 0.5s ease-in-out; align-items: center;">
                    
                    <!-- J&T Express SVG -->
                    <div style="flex: 0 0 calc(20% - 39px); display: flex; justify-content: center; align-items: center; min-width: 150px;">
                        <svg viewBox="0 0 150 50" width="100%" height="45">
                            <defs>
                                <linearGradient id="jt-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#E11D48" />
                                    <stop offset="100%" stop-color="#BE123C" />
                                </linearGradient>
                            </defs>
                            <text x="5" y="32" font-family="'Plus Jakarta Sans', 'Inter', sans-serif" font-weight="900" font-style="italic" font-size="28" fill="url(#jt-grad)">J&amp;T</text>
                            <rect x="72" y="16" width="70" height="18" rx="3" fill="#E11D48" />
                            <text x="76" y="29" font-family="'Inter', sans-serif" font-weight="800" font-size="10" fill="#FFFFFF" letter-spacing="1">EXPRESS</text>
                        </svg>
                    </div>

                    <!-- Coco Mart SVG -->
                    <div style="flex: 0 0 calc(20% - 39px); display: flex; justify-content: center; align-items: center; min-width: 150px;">
                        <svg viewBox="0 0 150 55" width="100%" height="45">
                            <circle cx="28" cy="25" r="20" fill="#10B981" />
                            <path d="M28 5 C38 12, 38 25, 28 35 C18 25, 18 12, 28 5" fill="#F97316" />
                            <text x="54" y="24" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" fill="#1e293b">coco</text>
                            <text x="54" y="38" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" fill="#10B981">mart</text>
                        </svg>
                    </div>

                    <!-- Bali United SVG -->
                    <div style="flex: 0 0 calc(20% - 39px); display: flex; justify-content: center; align-items: center; min-width: 150px;">
                        <svg viewBox="0 0 150 50" width="100%" height="45">
                            <path d="M15 5 L35 5 L42 20 L25 45 L8 20 Z" fill="#1E293B" stroke="#F59E0B" stroke-width="2"/>
                            <path d="M12 18 L38 18 L33 35 L25 43 L17 35 Z" fill="#EF4444"/>
                            <path d="M20 18 L30 18 L27 35 L25 39 L23 35 Z" fill="#000000"/>
                            <text x="48" y="23" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="13" fill="#0F172A">BALI</text>
                            <text x="48" y="36" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="12" fill="#D97706" letter-spacing="1">UNITED</text>
                            <text x="48" y="45" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" font-size="8" fill="#64748B">FC</text>
                        </svg>
                    </div>

                    <!-- Bali Zoo SVG -->
                    <div style="flex: 0 0 calc(20% - 39px); display: flex; justify-content: center; align-items: center; min-width: 150px;">
                        <svg viewBox="0 0 150 50" width="100%" height="45">
                            <path d="M10 35 C15 25, 20 10, 32 12 C28 22, 35 28, 42 35 C35 38, 15 42, 10 35" fill="#0284C7" />
                            <path d="M22 25 C25 20, 28 15, 36 17 C34 23, 38 27, 42 32 C38 34, 25 38, 22 25" fill="#F59E0B" opacity="0.8"/>
                            <text x="48" y="25" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="16" fill="#0284C7">BALI</text>
                            <text x="48" y="38" font-family="'Plus Jakarta Sans', sans-serif" font-weight="900" font-size="16" fill="#64748B" letter-spacing="1">ZOO</text>
                        </svg>
                    </div>

                    <!-- Angkasa Pura Logistics SVG -->
                    <div style="flex: 0 0 calc(20% - 39px); display: flex; justify-content: center; align-items: center; min-width: 150px;">
                        <svg viewBox="0 0 160 50" width="100%" height="45">
                            <path d="M5 25 L15 15 L25 25 L15 35 Z" fill="#F97316" />
                            <path d="M12 25 L22 15 L32 25 L22 35 Z" fill="#EA580C" />
                            <text x="38" y="22" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="10" fill="#1E3A8A">AngkasaPura</text>
                            <text x="38" y="34" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" font-size="9" fill="#EA580C" letter-spacing="0.5">LOGISTICS</text>
                        </svg>
                    </div>

                </div>
            </div>
            
            <!-- Next Button -->
            <button id="slider-next" style="background: var(--bg-main); border: 1px solid var(--border); width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--text-secondary); cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-sm); z-index: 10; flex-shrink:0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
        </div>
        
        <!-- Indicators -->
        <div id="slider-indicators" style="display: flex; justify-content: center; gap: 10px; margin-top: 36px;">
            <span class="dot active" data-index="0" style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--secondary); cursor: pointer; transition: var(--transition);"></span>
            <span class="dot" data-index="1" style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--border); cursor: pointer; transition: var(--transition);"></span>
            <span class="dot" data-index="2" style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--border); cursor: pointer; transition: var(--transition);"></span>
            <span class="dot" data-index="3" style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--border); cursor: pointer; transition: var(--transition);"></span>
            <span class="dot" data-index="4" style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--border); cursor: pointer; transition: var(--transition);"></span>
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
                <i class="fa-solid fa-video"></i>
            </div>
            <h3>Sistem Keamanan CCTV</h3>
            <p>Pengawasan real-time 24/7 dengan resolusi tinggi, integrasi AI untuk deteksi wajah, dan manajemen terpusat untuk berbagai lokasi.</p>
            <a href="#katalog" class="solution-link">Jelajahi Produk <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="solution-card reveal stagger-children">
            <div class="solution-icon">
                <i class="fa-solid fa-print"></i>
            </div>
            <h3>Managed Print Services</h3>
            <p>Optimalisasi biaya pencetakan dengan mesin copier high-end, maintenance terjadwal, dan penyediaan tinta otomatis.</p>
            <a href="#katalog" class="solution-link">Jelajahi Produk <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="solution-card reveal stagger-children">
            <div class="solution-icon">
                <i class="fa-solid fa-network-wired"></i>
            </div>
            <h3>Infrastruktur Jaringan</h3>
            <p>Pembangunan backbone jaringan (fiber/UTP), konfigurasi switch/router skala enterprise, dan optimasi arsitektur IT.</p>
            <a href="#katalog" class="solution-link">Jelajahi Layanan <i class="fa-solid fa-arrow-right"></i></a>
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
            @if(request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
            @endif
            <select name="category" class="form-control" style="width: 200px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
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
                        <span class="product-badge">{{ $product->category->name }}</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Enterprise Grade</div>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <div class="product-meta">
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            @if($product->type !== 'jasa')
                                <div class="product-stock {{ $product->stock > 0 ? 'stock-in' : 'stock-out' }}">
                                    @if($product->stock > 0)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Tersedia ({{ $product->stock }})
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg> Habis
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="product-action" style="margin-top: 16px;">
                            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; text-decoration: none;">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Other Products & Services Section -->
<section class="other-services-section reveal" style="padding: 80px 0; background-color: var(--bg-surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div class="services-split-grid" style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 64px; align-items: start;">
            
            <!-- Left Side: Header & CTA -->
            <div class="services-left-col" style="position: sticky; top: 100px;">
                <span class="badge" style="background-color: rgba(91, 96, 229, 0.1); color: var(--primary-blue); font-weight: 700; padding: 6px 16px; border-radius: 50px; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1.5px; display: inline-block; margin-bottom: 16px;">Ekstra Solusi</span>
                <h2 style="font-family: var(--font-heading); font-size: 2.5rem; font-weight: 800; color: var(--text-main); line-height: 1.2; margin-bottom: 20px;">Produk &amp; Layanan lainnya</h2>
                <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.6; margin-bottom: 32px; max-width: 380px;">Produk &amp; layanan kami lainnya yang mungkin usaha Anda butuhkan untuk kelancaran operasional bisnis sehari-hari.</p>
                <a href="https://wa.me/6281239334764" target="_blank" class="btn btn-primary" style="padding: 14px 28px; font-size: 1rem; border-radius: 50px; display: inline-flex; align-items: center; gap: 10px; background-color: #25d366; border-color: #25d366; text-decoration: none; color: #ffffff; font-weight: 700;">
                    <i class="fa-brands fa-whatsapp" style="font-size: 1.25rem;"></i> Hubungi Kami
                </a>
            </div>

            <!-- Right Side: Vertical List -->
            <div class="services-right-col" style="display: flex; flex-direction: column; gap: 24px;">
                
                <!-- Item 1: Mesin Fotocopy -->
                <div class="service-list-card" style="display: flex; gap: 24px; background: var(--bg-main); border: 1px solid var(--border); padding: 20px; border-radius: 16px; transition: all 0.3s ease; align-items: center;">
                    <div class="service-img-container" style="width: 140px; height: 100px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                        <img src="https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?auto=format&fit=crop&w=300&q=80" alt="Mesin Fotocopy" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                    <div>
                        <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Mesin Fotocopy</h3>
                        <p style="color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5; margin: 0;">BLA Bali menyediakan mesin fotocopy rekondisi Ex luar merk CANON &amp; mesin fotocopy Baru merk KYOCERA.</p>
                    </div>
                </div>

                <!-- Item 2: Timbangan Digital -->
                <div class="service-list-card" style="display: flex; gap: 24px; background: var(--bg-main); border: 1px solid var(--border); padding: 20px; border-radius: 16px; transition: all 0.3s ease; align-items: center;">
                    <div class="service-img-container" style="width: 140px; height: 100px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                        <img src="https://images.unsplash.com/photo-1590233665038-e4b98df906d2?auto=format&fit=crop&w=300&q=80" alt="Timbangan Digital" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                    <div>
                        <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Timbangan Digital</h3>
                        <p style="color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5; margin: 0;">Menyediakan timbangan digital AKURAT &amp; EFISIEN berat muatan langsung tertera di layar, Bisa DIHUBUNGKAN ke Komputer.</p>
                    </div>
                </div>

                <!-- Item 3: Komputer Kasir -->
                <div class="service-list-card" style="display: flex; gap: 24px; background: var(--bg-main); border: 1px solid var(--border); padding: 20px; border-radius: 16px; transition: all 0.3s ease; align-items: center;">
                    <div class="service-img-container" style="width: 140px; height: 100px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=300&q=80" alt="Komputer Kasir" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                    <div>
                        <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Komputer Kasir</h3>
                        <p style="color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5; margin: 0;">Tersedia Mesin Kasir Resto, Cafe, Retail, Grosir, Jenis Kasir Android dan Komputer serta perlengkapan komputer kasir lainnya.</p>
                    </div>
                </div>

                <!-- Item 4: Mesin Absensi -->
                <div class="service-list-card" style="display: flex; gap: 24px; background: var(--bg-main); border: 1px solid var(--border); padding: 20px; border-radius: 16px; transition: all 0.3s ease; align-items: center;">
                    <div class="service-img-container" style="width: 140px; height: 100px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                        <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=300&q=80" alt="Mesin Absensi" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                    <div>
                        <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Mesin Absensi</h3>
                        <p style="color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5; margin: 0;">Tersedia mesin absensi sidik jari, yang penggunaannya sangat simple.</p>
                    </div>
                </div>

                <!-- Item 5: Service & Sparepart -->
                <div class="service-list-card" style="display: flex; gap: 24px; background: var(--bg-main); border: 1px solid var(--border); padding: 20px; border-radius: 16px; transition: all 0.3s ease; align-items: center;">
                    <div class="service-img-container" style="width: 140px; height: 100px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                        <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=300&q=80" alt="Service & Sparepart" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                    <div>
                        <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Service &amp; Sparepart</h3>
                        <p style="color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5; margin: 0;">Kami menyediakan jasa service &amp; sparepart untuk mesin fotocopy, timbangan digital, dan CCTV.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Additional Responsive Styles for this section -->
<style>
    .service-list-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-blue) !important;
    }
    .service-list-card:hover img {
        transform: scale(1.05);
    }
    @media (max-width: 991px) {
        .services-split-grid {
            grid-template-columns: 1fr !important;
            gap: 40px !important;
        }
        .services-left-col {
            position: static !important;
        }
    }
    @media (max-width: 640px) {
        .service-list-card {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 16px !important;
        }
        .service-img-container {
            width: 100% !important;
            height: 160px !important;
        }
    }
</style>
@endsection

@section('contact-section')
<section class="cta-section reveal">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Siap Mengoptimalkan Infrastruktur IT Anda?</h2>
            <p class="cta-desc">Jadwalkan sesi konsultasi gratis dengan tim expert kami untuk menilai kebutuhan sistem keamanan dan infrastruktur jaringan perusahaan Anda.</p>
            <div style="display:flex; justify-content:center; gap:16px;">
                <a href="{{ route('kontak') }}" class="btn btn-primary" style="padding: 14px 32px; font-size: 1.05rem;">
                    Jadwalkan Konsultasi <svg style="margin-left:8px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const track = document.getElementById('slider-track');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');
        const dots = document.querySelectorAll('#slider-indicators .dot');
        let currentIndex = 0;
        const totalSlides = dots.length;

        function updateSlider(index) {
            currentIndex = (index + totalSlides) % totalSlides;
            
            const viewport = document.getElementById('slider-viewport');
            if (!viewport || !track) return;
            
            const viewportWidth = viewport.clientWidth;
            const maxOffset = track.scrollWidth - viewportWidth;
            
            let offset = currentIndex * (maxOffset / (totalSlides - 1 || 1));
            if (offset > maxOffset) offset = maxOffset;
            if (offset < 0) offset = 0;

            track.style.transform = `translateX(-${offset}px)`;

            dots.forEach((dot, idx) => {
                if (idx === currentIndex) {
                    dot.style.backgroundColor = 'var(--secondary)';
                    dot.style.transform = 'scale(1.2)';
                } else {
                    dot.style.backgroundColor = 'var(--border)';
                    dot.style.transform = 'scale(1)';
                }
            });
        }

        prevBtn.addEventListener('click', () => updateSlider(currentIndex - 1));
        nextBtn.addEventListener('click', () => updateSlider(currentIndex + 1));
        
        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => updateSlider(idx));
        });

        // Auto slide every 4 seconds
        let autoSlide = setInterval(() => updateSlider(currentIndex + 1), 4000);

        const resetTimer = () => {
            clearInterval(autoSlide);
            autoSlide = setInterval(() => updateSlider(currentIndex + 1), 4000);
        };

        prevBtn.addEventListener('click', resetTimer);
        nextBtn.addEventListener('click', resetTimer);
        dots.forEach(dot => dot.addEventListener('click', resetTimer));
        
        // Initial setup
        setTimeout(() => updateSlider(0), 200);
    });
</script>
@endsection
