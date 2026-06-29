@extends('layouts.app')

@section('title', 'Tentang Logo - CV Budi Luhur Abadi')

@section('hero')
<section class="hero-enterprise" style="padding: 140px 0 80px; background-color: var(--primary); color: white; background-image: radial-gradient(circle at top right, rgba(37, 99, 235, 0.15), transparent 400px);">
    <div class="container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; max-width: 800px; margin: 0 auto;">
        
        <div class="reveal stagger-children" style="margin-bottom: 32px; animation: floatSlow 4s ease-in-out infinite;">
            <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--secondary), var(--accent)); border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 20px 40px rgba(37, 99, 235, 0.3);">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
        </div>

        <h1 class="hero-title reveal stagger-children" style="color: white; font-size: 3.5rem; line-height: 1.2; margin-bottom: 24px;">
            Filosofi <span style="color: var(--accent);">Logo Kami</span>
        </h1>
        <p class="hero-desc reveal stagger-children" style="color: #cbd5e1; font-size: 1.15rem; line-height: 1.7; margin-bottom: 32px;">
            Setiap elemen pada identitas visual CV Budi Luhur Abadi dirancang dengan makna mendalam, merepresentasikan visi kami sebagai penyedia solusi IT dan Keamanan Enterprise.
        </p>
    </div>
</section>
@endsection

@section('content')
<div class="container" style="padding: 80px 0;">
    <div class="reveal text-center" style="margin-bottom: 64px; max-width: 700px; margin-left: auto; margin-right: auto;">
        <h2 class="section-title">Makna Di Balik Simbol</h2>
        <p class="section-subtitle mx-auto">Tiga pilar utama yang menjadi pondasi layanan kami tergambar jelas dalam struktur logo hexagon isometrik.</p>
    </div>

    <div class="solutions-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px;">
        
        <!-- Filosofi 1 -->
        <div class="solution-card reveal stagger-children" style="background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px; text-align: center;">
            <div class="solution-icon" style="width: 72px; height: 72px; border-radius: 50%; margin: 0 auto 24px auto; background-color: var(--info-bg); color: var(--info);">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
            </div>
            <h3 style="color: var(--primary); font-family: var(--font-heading); font-size: 1.4rem; margin-bottom: 16px;">Bentuk Hexagon (Kubus)</h3>
            <p style="color: var(--text-secondary); line-height: 1.7;">
                Bentuk geometris terkuat di alam. Melambangkan infrastruktur yang kokoh, perlindungan sistem keamanan (CCTV) yang menyeluruh 360 derajat, dan fondasi yang stabil bagi perusahaan Anda.
            </p>
        </div>

        <!-- Filosofi 2 -->
        <div class="solution-card reveal stagger-children" style="background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px; text-align: center;">
            <div class="solution-icon" style="width: 72px; height: 72px; border-radius: 50%; margin: 0 auto 24px auto; background-color: var(--success-bg); color: var(--success);">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <h3 style="color: var(--primary); font-family: var(--font-heading); font-size: 1.4rem; margin-bottom: 16px;">Garis Pertemuan Tengah</h3>
            <p style="color: var(--text-secondary); line-height: 1.7;">
                Tiga garis yang bertemu di satu titik pusat melambangkan sinergi dan konektivitas (Jaringan Komputer). Ini menunjukkan bahwa kami mengintegrasikan berbagai solusi IT menjadi satu kesatuan yang terpusat.
            </p>
        </div>

        <!-- Filosofi 3 -->
        <div class="solution-card reveal stagger-children" style="background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px; text-align: center;">
            <div class="solution-icon" style="width: 72px; height: 72px; border-radius: 50%; margin: 0 auto 24px auto; background-color: var(--warning-bg); color: var(--secondary);">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </div>
            <h3 style="color: var(--primary); font-family: var(--font-heading); font-size: 1.4rem; margin-bottom: 16px;">Warna Enterprise Blue</h3>
            <p style="color: var(--text-secondary); line-height: 1.7;">
                Warna biru merepresentasikan kepercayaan, profesionalisme tinggi, dan keandalan teknologi. Kami hadir sebagai mitra strategis jangka panjang yang bisa diandalkan oleh korporasi.
            </p>
        </div>

    </div>
</div>
@endsection
