@extends('layouts.app')

@section('title', 'Layanan IT & Infrastruktur')

@section('hero')
<section class="hero-enterprise" style="padding: 140px 0 80px; background-color: var(--primary); color: white; background-image: radial-gradient(circle at top right, rgba(37, 99, 235, 0.15), transparent 400px);">
    <div class="container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; max-width: 800px; margin: 0 auto;">
        <div class="hero-badge reveal" style="background-color: rgba(255,255,255,0.1); color: var(--accent); border: 1px solid rgba(255,255,255,0.2); display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; margin-bottom: 24px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            Managed IT Services
        </div>
        <h1 class="hero-title reveal stagger-children" style="color: white; font-size: 3.5rem; line-height: 1.2; margin-bottom: 24px;">
            Infrastruktur IT yang Andal <br> <span style="color: var(--accent);">Untuk Skala Enterprise</span>
        </h1>
        <p class="hero-desc reveal stagger-children" style="color: #cbd5e1; font-size: 1.15rem; line-height: 1.7; margin-bottom: 32px;">
            Dari pemasangan server hingga perawatan jaringan. Tim teknisi CV Budi Luhur tersertifikasi dan berpengalaman membangun fondasi digital perusahaan yang bebas masalah.
        </p>
        <div class="hero-actions reveal stagger-children" style="display: flex; gap: 16px; justify-content: center;">
            <a href="#layanan" class="btn btn-primary" style="background-color: var(--accent); color: var(--primary); border: none;">Jelajahi Layanan</a>
            <a href="{{ route('kontak') }}" class="btn btn-outline" style="color: white; border-color: rgba(255,255,255,0.4);">Hubungi Konsultan Kami</a>
        </div>
    </div>
</section>
@endsection

@section('content')
<div id="layanan" class="container" style="padding: 80px 0;">
    <div class="text-center reveal" style="text-align: center; max-width: 600px; margin: 0 auto;">
        <h2 class="section-title">Solusi Layanan IT Kami</h2>
        <p class="section-subtitle">Dirancang untuk menjamin kelancaran bisnis Anda tanpa gangguan teknis.</p>
    </div>

    <div class="solutions-grid" style="margin-top: 48px; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px;">
        <!-- Service 1 -->
        <div class="solution-card reveal stagger-children" style="background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 32px; transition: transform 0.3s ease, box-shadow 0.3s ease;">
            <div class="solution-icon" style="width: 64px; height: 64px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background-color: var(--info-bg); color: var(--info); margin-bottom: 24px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <h3 style="font-size: 1.3rem; margin-bottom: 12px; color: var(--text-primary); font-family: var(--font-heading);">Instalasi Jaringan & Server</h3>
            <p style="color: var(--text-secondary); line-height: 1.6;">Pembangunan backbone jaringan (Fiber Optic/UTP), setup rack server, konfigurasi mikrotik & cisco untuk keamanan jaringan internal.</p>
        </div>

        <!-- Service 2 -->
        <div class="solution-card reveal stagger-children" style="background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 32px; transition: transform 0.3s ease, box-shadow 0.3s ease;">
            <div class="solution-icon" style="width: 64px; height: 64px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background-color: var(--warning-bg); color: var(--warning); margin-bottom: 24px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </div>
            <h3 style="font-size: 1.3rem; margin-bottom: 12px; color: var(--text-primary); font-family: var(--font-heading);">IT Security System</h3>
            <p style="color: var(--text-secondary); line-height: 1.6;">Pemasangan sistem Access Control terpusat, firewall setup, dan audit keamanan sistem jaringan perkantoran Anda.</p>
        </div>

        <!-- Service 3 -->
        <div class="solution-card reveal stagger-children" style="background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 32px; transition: transform 0.3s ease, box-shadow 0.3s ease;">
            <div class="solution-icon" style="width: 64px; height: 64px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background-color: var(--success-bg); color: var(--success); margin-bottom: 24px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
            </div>
            <h3 style="font-size: 1.3rem; margin-bottom: 12px; color: var(--text-primary); font-family: var(--font-heading);">Maintenance (SLA)</h3>
            <p style="color: var(--text-secondary); line-height: 1.6;">Layanan pemeliharaan preventif dan korektif dengan Service Level Agreement (SLA) ketat. Memastikan downtime minimal.</p>
        </div>
    </div>
</div>

<div class="reveal" style="background-color: var(--bg-surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); padding: 80px 0;">
    <div class="container hero-grid">
        <div class="reveal-left">
            <img src="{{ asset('images/industry-corporate.png') }}" alt="IT Services" style="width: 100%; height: auto; border-radius: var(--radius-lg); box-shadow: var(--shadow-xl);">
        </div>
        <div class="reveal-right">
            <h2 class="section-title" style="margin-bottom: 16px;">Teknisi Tersertifikasi, Hasil Teruji</h2>
            <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.6; margin-bottom: 32px;">
                Kami menggunakan metodologi standar industri dalam setiap proyek IT yang kami tangani. Mulai dari fase perencanaan, implementasi, hingga serah terima. Setiap pengerjaan selalu disertai dengan dokumentasi yang lengkap.
            </p>
            <ul style="list-style: none; padding: 0; margin-bottom: 40px; display: flex; flex-direction: column; gap: 20px;">
                <li style="display: flex; align-items: center; gap: 16px; font-weight: 600; font-size: 1.05rem;">
                    <span style="display:flex; justify-content:center; align-items:center; width:32px; height:32px; border-radius:50%; background:var(--success-bg); color:var(--success);"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                    Dokumentasi As-Built Drawing Lengkap
                </li>
                <li style="display: flex; align-items: center; gap: 16px; font-weight: 600; font-size: 1.05rem;">
                    <span style="display:flex; justify-content:center; align-items:center; width:32px; height:32px; border-radius:50%; background:var(--success-bg); color:var(--success);"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                    Garansi Instalasi & Support
                </li>
                <li style="display: flex; align-items: center; gap: 16px; font-weight: 600; font-size: 1.05rem;">
                    <span style="display:flex; justify-content:center; align-items:center; width:32px; height:32px; border-radius:50%; background:var(--success-bg); color:var(--success);"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                    Kabel Manajemen Standar Enterprise
                </li>
            </ul>
            <a href="{{ route('kontak') }}" class="btn btn-primary" style="padding: 14px 32px; font-size: 1.05rem;">
                Konsultasikan Proyek Anda
            </a>
        </div>
    </div>
</div>

<!-- Pricing Section -->
<div class="container" style="padding: 80px 0;">
    <div class="text-center reveal" style="text-align: center; max-width: 600px; margin: 0 auto 48px auto;">
        <h2 class="section-title">Paket Layanan IT Terpopuler</h2>
        <p class="section-subtitle">Transparan, terstruktur, dan disesuaikan dengan skala bisnis Anda. Temukan paket yang paling sesuai dengan kebutuhan infrastruktur Anda.</p>
    </div>

    <div class="solutions-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px;">
        
        <!-- Package 1: Basic -->
        <div class="pricing-card reveal stagger-children">
            <div class="pricing-header">
                <div class="pricing-name">Basic Network</div>
                <div class="pricing-desc">Untuk kantor kecil (up to 15 user)</div>
                <div style="margin: 24px 0;">
                    <div class="pricing-price">Rp 2.5jt<span>/bln</span></div>
                </div>
            </div>
            <ul class="pricing-features">
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> 1x Kunjungan Maintenance / Bulan</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Setup Router & WiFi Standard</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Bantuan Remote (Jam Kerja)</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Monitoring Jaringan Dasar</li>
                <li style="color: var(--text-muted); text-decoration: line-through;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg> Backup Server Otomatis</li>
            </ul>
            <a href="{{ route('kontak') }}" class="btn btn-outline">Pilih Basic</a>
        </div>

        <!-- Package 2: Pro (Popular) -->
        <div class="pricing-card popular reveal stagger-children">
            <div class="pricing-badge">🔥 Paling Sering Dibeli</div>
            <div class="pricing-header">
                <div class="pricing-name">Pro Security</div>
                <div class="pricing-desc">Cocok untuk bisnis menengah (15-50 user)</div>
                <div style="margin: 24px 0;">
                    <div class="pricing-price">Rp 5.8jt<span>/bln</span></div>
                </div>
            </div>
            <ul class="pricing-features">
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> 4x Kunjungan Maintenance / Bulan</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Manajemen CCTV & Access Control</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Prioritas Support Remote 24/7</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Konfigurasi Firewall & Mikrotik</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Backup Cloud Mingguan</li>
            </ul>
            <a href="{{ route('kontak') }}" class="btn btn-primary">Pilih Pro Security</a>
        </div>

        <!-- Package 3: Enterprise -->
        <div class="pricing-card reveal stagger-children">
            <div class="pricing-header">
                <div class="pricing-name">Enterprise VIP</div>
                <div class="pricing-desc">Infrastruktur skala besar (50+ user)</div>
                <div style="margin: 24px 0;">
                    <div class="pricing-price" style="font-size: 1.8rem; margin-top: 14px;">Custom Pricing</div>
                </div>
            </div>
            <ul class="pricing-features">
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Dedicated IT Support On-Site</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Audit IT Security Lengkap</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Arsitektur Jaringan Fiber Optic</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> SLA 99.9% Uptime Guarantee</li>
                <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Backup Server Harian & Disaster Recovery</li>
            </ul>
            <a href="{{ route('kontak') }}" class="btn btn-outline">Konsultasi Khusus</a>
        </div>
    </div>
</div>

@endsection
