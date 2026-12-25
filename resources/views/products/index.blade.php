@extends('layouts.app')

@section('title', 'Perangkat Keamanan, Cetak & Jaringan')

@section('hero')
<section class="hero-scene">
    <div class="hero-scene-bg">
        <img
            src="{{ asset('images/hero-budi-luhur.jpg') }}"
            alt="Kamera CCTV dome dan instalasi pipa conduit terstruktur pada koridor kantor"
            width="1600"
            height="900"
            fetchpriority="high"
        >
    </div>

    <div class="container hero-inner">
        <div class="hero-content">
            <div class="hero-kicker hero-enter">
                <span class="hero-kicker-dot" aria-hidden="true"></span>
                <span>CV Budi Luhur Abadi · Bali</span>
            </div>
            <h1 class="hero-title hero-enter hero-enter-delay-1">
                Perangkat keamanan, cetak, dan jaringan untuk operasional bisnis
            </h1>
            <p class="hero-desc hero-enter hero-enter-delay-2">
                Pengadaan, instalasi, serta perawatan CCTV, mesin fotokopi, jaringan kantor, komputer kasir, dan timbangan digital di Bali.
            </p>
            <div class="hero-actions hero-enter hero-enter-delay-3">
                <a href="#katalog" class="btn btn-primary">Lihat katalog</a>
                <a href="{{ route('kontak') }}" class="btn btn-outline">Konsultasi proyek</a>
            </div>
        </div>
    </div>

    <div class="hero-spec-strip">
        <div class="container">
            <div class="hero-spec-grid">
                <div class="hero-spec-item">
                    <span class="spec-index">01</span>
                    <span class="spec-label">Sistem CCTV</span>
                    <span class="spec-detail">Instalasi &amp; perekaman</span>
                </div>
                <div class="hero-spec-item">
                    <span class="spec-index">02</span>
                    <span class="spec-label">Mesin Fotokopi</span>
                    <span class="spec-detail">Canon &amp; Kyocera</span>
                </div>
                <div class="hero-spec-item">
                    <span class="spec-index">03</span>
                    <span class="spec-label">Jaringan &amp; Servis</span>
                    <span class="spec-detail">Kabel, kasir &amp; sparepart</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="partners-section" aria-label="Pelanggan kami">
    <div class="container">
        <h2 class="partners-title">Pelanggan Kami</h2>
    </div>

    <div class="partner-marquee">
        <div class="partner-marquee-track">
            @for ($loopSet = 0; $loopSet < 2; $loopSet++)
                <div class="partner-marquee-group" @if($loopSet === 1) aria-hidden="true" @endif>
                    <!-- J&T Express -->
                    <div class="partner-logo-item">
                        <svg viewBox="0 0 150 50" width="150" height="45" role="img" aria-label="J&amp;T Express">
                            <defs>
                                <linearGradient id="jt-grad-{{ $loopSet }}" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#E11D48" />
                                    <stop offset="100%" stop-color="#BE123C" />
                                </linearGradient>
                            </defs>
                            <text x="5" y="32" font-family="'IBM Plex Sans', sans-serif" font-weight="800" font-style="italic" font-size="28" fill="url(#jt-grad-{{ $loopSet }})">J&amp;T</text>
                            <rect x="72" y="16" width="70" height="18" rx="3" fill="#E11D48" />
                            <text x="76" y="29" font-family="'IBM Plex Sans', sans-serif" font-weight="700" font-size="10" fill="#FFFFFF" letter-spacing="1">EXPRESS</text>
                        </svg>
                    </div>

                    <!-- Coco Mart -->
                    <div class="partner-logo-item">
                        <svg viewBox="0 0 150 55" width="150" height="45" role="img" aria-label="Coco Mart">
                            <circle cx="28" cy="25" r="20" fill="#10B981" />
                            <path d="M28 5 C38 12, 38 25, 28 35 C18 25, 18 12, 28 5" fill="#F97316" />
                            <text x="54" y="24" font-family="'IBM Plex Sans', sans-serif" font-weight="700" font-size="16" fill="#1E293B">coco</text>
                            <text x="54" y="38" font-family="'IBM Plex Sans', sans-serif" font-weight="700" font-size="16" fill="#10B981">mart</text>
                        </svg>
                    </div>

                    <!-- Bali United FC -->
                    <div class="partner-logo-item">
                        <svg viewBox="0 0 150 50" width="150" height="45" role="img" aria-label="Bali United FC">
                            <path d="M15 5 L35 5 L42 20 L25 45 L8 20 Z" fill="#1E293B" stroke="#F59E0B" stroke-width="2" />
                            <path d="M12 18 L38 18 L33 35 L25 43 L17 35 Z" fill="#EF4444" />
                            <path d="M20 18 L30 18 L27 35 L25 39 L23 35 Z" fill="#000000" />
                            <text x="48" y="23" font-family="'IBM Plex Sans', sans-serif" font-weight="700" font-size="13" fill="#0F172A">BALI</text>
                            <text x="48" y="36" font-family="'IBM Plex Sans', sans-serif" font-weight="700" font-size="12" fill="#D97706" letter-spacing="1">UNITED</text>
                            <text x="48" y="45" font-family="'IBM Plex Sans', sans-serif" font-weight="600" font-size="8" fill="#64748B">FC</text>
                        </svg>
                    </div>

                    <!-- Bali Zoo -->
                    <div class="partner-logo-item">
                        <svg viewBox="0 0 150 50" width="150" height="45" role="img" aria-label="Bali Zoo">
                            <path d="M10 35 C15 25, 20 10, 32 12 C28 22, 35 28, 42 35 C35 38, 15 42, 10 35" fill="#0284C7" />
                            <path d="M22 25 C25 20, 28 15, 36 17 C34 23, 38 27, 42 32 C38 34, 25 38, 22 25" fill="#F59E0B" opacity="0.8" />
                            <text x="48" y="25" font-family="'IBM Plex Sans', sans-serif" font-weight="700" font-size="16" fill="#0284C7">BALI</text>
                            <text x="48" y="38" font-family="'IBM Plex Sans', sans-serif" font-weight="800" font-size="16" fill="#64748B" letter-spacing="1">ZOO</text>
                        </svg>
                    </div>

                    <!-- Angkasa Pura Logistics -->
                    <div class="partner-logo-item">
                        <svg viewBox="0 0 160 50" width="160" height="45" role="img" aria-label="Angkasa Pura Logistics">
                            <path d="M5 25 L15 15 L25 25 L15 35 Z" fill="#F97316" />
                            <path d="M12 25 L22 15 L32 25 L22 35 Z" fill="#EA580C" />
                            <text x="38" y="22" font-family="'IBM Plex Sans', sans-serif" font-weight="700" font-size="10" fill="#1E3A8A">AngkasaPura</text>
                            <text x="38" y="34" font-family="'IBM Plex Sans', sans-serif" font-weight="600" font-size="9" fill="#EA580C" letter-spacing="0.5">LOGISTICS</text>
                        </svg>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>
@endsection

@section('content')
<section id="solusi" class="solutions-section">
    <div class="section-header-split">
        <div>
            <span class="section-kicker">01 — Layanan</span>
            <h2 class="section-title">Solusi utama</h2>
            <p class="section-subtitle">Tiga bidang instalasi dan perawatan perangkat yang paling sering dibutuhkan kantor, gudang, dan usaha ritel.</p>
        </div>
    </div>

    <div class="solutions-grid">
        <article class="solution-card">
            <div class="solution-top">
                <span class="solution-index">01</span>
                <span class="solution-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"></path><circle cx="12" cy="13" r="3"></circle></svg>
                </span>
            </div>
            <h3>Sistem keamanan CCTV</h3>
            <p>Pemantauan 24 jam resolusi tinggi, perekaman terpusat, dan penarikan jalur kabel rapi untuk area kantor, toko, maupun gudang.</p>
            <a href="#katalog" class="solution-link">
                <span>Lihat produk</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </article>

        <article class="solution-card">
            <div class="solution-top">
                <span class="solution-index">02</span>
                <span class="solution-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                </span>
            </div>
            <h3>Mesin fotokopi &amp; cetak</h3>
            <p>Pengadaan mesin fotokopi Canon dan Kyocera, perawatan terjadwal, serta pasokan toner dan suku cadang untuk volume cetak kantor.</p>
            <a href="#katalog" class="solution-link">
                <span>Lihat produk</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </article>

        <article class="solution-card">
            <div class="solution-top">
                <span class="solution-index">03</span>
                <span class="solution-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect><rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="6" y1="18" x2="6.01" y2="18"></line></svg>
                </span>
            </div>
            <h3>Infrastruktur jaringan</h3>
            <p>Pemasangan jalur kabel fiber optik dan UTP, penataan rak server, serta konfigurasi switch dan router untuk koneksi lokal yang stabil.</p>
            <a href="#katalog" class="solution-link">
                <span>Lihat layanan</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </article>
    </div>
</section>

<section id="katalog" class="products-section">
    <div class="section-header-split">
        <div>
            <span class="section-kicker">02 — Katalog</span>
            <h2 class="section-title">Katalog produk</h2>
            <p class="section-subtitle">Perangkat keras dan jasa instalasi yang siap dipesan.</p>
        </div>

        <form action="{{ route('home') }}#katalog" method="GET" class="catalog-filter">
            @if(request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
            @endif
            <label for="category-filter" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Filter kategori</label>
            <select id="category-filter" name="category" class="catalog-select" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="alert alert-info">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>Tidak ada produk yang cocok dengan filter saat ini.</span>
        </div>
    @else
        <div class="products-grid">
            @foreach($products as $product)
                <article class="product-card">
                    <div class="product-img-wrap">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <img src="{{ asset('images/industry-corporate.png') }}" alt="{{ $product->name }}" loading="lazy">
                        @endif
                    </div>
                    <div class="product-info">
                        <div class="product-category">{{ $product->category->name }}</div>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <div class="product-meta">
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            @if($product->type !== 'jasa')
                                <div class="product-stock {{ $product->stock > 0 ? 'stock-in' : 'stock-out' }}">
                                    <span class="stock-dot" aria-hidden="true"></span>
                                    @if($product->stock > 0)
                                        <span>Stok {{ $product->stock }}</span>
                                    @else
                                        <span>Habis</span>
                                    @endif
                                </div>
                            @else
                                <div class="product-stock stock-in">
                                    <span class="stock-dot" aria-hidden="true"></span>
                                    <span>Jasa</span>
                                </div>
                            @endif
                        </div>
                        <div class="product-action">
                            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-outline">
                                Lihat detail
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<section id="layanan-lainnya" class="other-services-section">
    <div class="services-split-grid">
        <div class="services-left-col">
            <span class="section-kicker">03 — Layanan tambahan</span>
            <h2 class="section-title">Perangkat operasional lainnya</h2>
            <p class="section-subtitle">Selain katalog utama, kami menyediakan pengadaan dan perbaikan perangkat kerja harian untuk toko, restoran, gudang, dan kantor di Bali.</p>
            <a href="https://wa.me/6281239334764" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                <span>Tanya via WhatsApp</span>
            </a>
        </div>

        <div class="services-right-col">
            <article class="service-list-card">
                <div class="service-img-container">
                    <img src="https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?auto=format&fit=crop&w=300&q=80" alt="Mesin Fotocopy" loading="lazy">
                </div>
                <div>
                    <div class="service-list-head">
                        <span class="spec-index">01</span>
                        <h3 class="service-list-title">Mesin Fotocopy</h3>
                    </div>
                    <p class="service-list-desc">Menyediakan mesin fotokopi rekondisi impor merek Canon dan unit baru merek Kyocera untuk kebutuhan kantor di Bali.</p>
                </div>
            </article>

            <article class="service-list-card">
                <div class="service-img-container">
                    <img src="https://images.unsplash.com/photo-1590233665038-e4b98df906d2?auto=format&fit=crop&w=300&q=80" alt="Timbangan Digital" loading="lazy">
                </div>
                <div>
                    <div class="service-list-head">
                        <span class="spec-index">02</span>
                        <h3 class="service-list-title">Timbangan Digital</h3>
                    </div>
                    <p class="service-list-desc">Timbangan digital akurat dengan layar baca langsung yang dapat dihubungkan ke komputer untuk pencatatan muatan.</p>
                </div>
            </article>

            <article class="service-list-card">
                <div class="service-img-container">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=300&q=80" alt="Komputer Kasir" loading="lazy">
                </div>
                <div>
                    <div class="service-list-head">
                        <span class="spec-index">03</span>
                        <h3 class="service-list-title">Komputer Kasir</h3>
                    </div>
                    <p class="service-list-desc">Paket mesin kasir Android maupun komputer beserta perlengkapannya untuk restoran, kafe, ritel, dan usaha grosir.</p>
                </div>
            </article>

            <article class="service-list-card">
                <div class="service-img-container">
                    <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=300&q=80" alt="Mesin Absensi" loading="lazy">
                </div>
                <div>
                    <div class="service-list-head">
                        <span class="spec-index">04</span>
                        <h3 class="service-list-title">Mesin Absensi</h3>
                    </div>
                    <p class="service-list-desc">Mesin absensi sidik jari dengan pengoperasian praktis dan penarikan laporan kehadiran karyawan yang cepat.</p>
                </div>
            </article>

            <article class="service-list-card">
                <div class="service-img-container">
                    <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=300&q=80" alt="Service dan Sparepart" loading="lazy">
                </div>
                <div>
                    <div class="service-list-head">
                        <span class="spec-index">05</span>
                        <h3 class="service-list-title">Service &amp; Sparepart</h3>
                    </div>
                    <p class="service-list-desc">Layanan perbaikan berkala dan penyediaan suku cadang untuk mesin fotokopi, timbangan digital, dan sistem CCTV.</p>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection

@section('contact-section')
<section class="cta-section">
    <div class="container cta-inner">
        <div class="cta-content">
            <h2 class="cta-title">Butuh survei lokasi atau penawaran proyek</h2>
            <p class="cta-desc">Diskusikan kebutuhan instalasi CCTV, jaringan kantor, atau pengadaan mesin fotokopi dengan tim teknis CV Budi Luhur Abadi.</p>
        </div>
        <div class="cta-actions">
            <a href="{{ route('kontak') }}" class="btn btn-on-dark">
                <span>Jadwalkan konsultasi</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </div>
</section>
@endsection
