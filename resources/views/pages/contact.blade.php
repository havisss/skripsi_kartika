@extends('layouts.app')

@section('title', 'Kontak Sales & Support')

@section('hero')
<section class="hero-enterprise" style="padding: 140px 0 80px; background-color: var(--primary); color: white;">
    <div class="container hero-grid" style="grid-template-columns: 1fr;">
        <div class="hero-content" style="text-align: center; max-width: 800px; margin: 0 auto;">
            <h1 class="hero-title reveal stagger-children" style="color: white; font-size: 3rem;">
                Hubungi <span style="color: var(--accent);">Tim Ahli Kami</span>
            </h1>
            <p class="hero-desc reveal stagger-children" style="color: #cbd5e1; margin-left: auto; margin-right: auto;">
                Punya pertanyaan seputar pengadaan barang, layanan IT, atau membutuhkan konsultasi arsitektur jaringan? Jangan ragu untuk menghubungi kami.
            </p>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="container" style="padding: 80px 0;">
    <div class="reveal hero-grid" style="gap: 48px; align-items: start;">
        <!-- Contact Info -->
        <div>
            <h3 style="font-family: var(--font-heading); color: var(--primary); font-size: 1.5rem; margin-bottom: 24px;">Informasi Kontak Kantor</h3>
            
            <div style="display: flex; gap: 16px; align-items: flex-start; margin-bottom: 24px;">
                <div style="background-color: var(--bg-main); padding: 12px; border-radius: 50%; color: var(--accent);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </div>
                <div>
                    <strong style="display: block; font-size: 1.1rem; color: var(--text-primary);">Telepon / WhatsApp</strong>
                    <span style="color: var(--text-secondary);">+62 812-3456-7890</span>
                </div>
            </div>

            <div style="display: flex; gap: 16px; align-items: flex-start; margin-bottom: 24px;">
                <div style="background-color: var(--bg-main); padding: 12px; border-radius: 50%; color: var(--accent);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <div>
                    <strong style="display: block; font-size: 1.1rem; color: var(--text-primary);">Email Perusahaan</strong>
                    <span style="color: var(--text-secondary);">sales@cvbudiluhur.co.id</span>
                </div>
            </div>

            <div style="display: flex; gap: 16px; align-items: flex-start; margin-bottom: 24px;">
                <div style="background-color: var(--bg-main); padding: 12px; border-radius: 50%; color: var(--accent);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <div>
                    <strong style="display: block; font-size: 1.1rem; color: var(--text-primary);">Alamat Kantor</strong>
                    <span style="color: var(--text-secondary); line-height: 1.6;">Jl. Teknologi Raya No. 42,<br>Kawasan Industri, Surabaya, Jawa Timur 60291</span>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="card" style="padding: 32px; border: 1px solid var(--border);">
            <h3 style="font-family: var(--font-heading); color: var(--primary); font-size: 1.3rem; margin-bottom: 24px;">Kirim Pesan Ke Kami</h3>
            
            @if(session('success'))
                <div style="margin-bottom: 24px; padding: 16px; background-color: var(--success-bg); border: 1px solid #A7F3D0; border-radius: var(--radius-sm); color: var(--success); font-weight: 700; font-size: 0.95rem;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Nama / Perusahaan</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name')
                        <div style="color: var(--danger); font-size: 0.85rem; margin-top: 6px; font-weight: 600;">{{ $message }}</div>
                    @enderror
                </div>
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email')
                        <div style="color: var(--danger); font-size: 0.85rem; margin-top: 6px; font-weight: 600;">{{ $message }}</div>
                    @enderror
                </div>
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Subjek</label>
                    <input type="text" name="subject" class="form-control" placeholder="Cth: Pengadaan CCTV Enterprise" value="{{ old('subject') }}" required>
                    @error('subject')
                        <div style="color: var(--danger); font-size: 0.85rem; margin-top: 6px; font-weight: 600;">{{ $message }}</div>
                    @enderror
                </div>
                <div style="margin-bottom: 24px;">
                    <label class="form-label">Pesan / Detail Kebutuhan</label>
                    <textarea name="message" class="form-control" rows="4" required style="resize: vertical; padding: 12px; font-family: inherit; font-size: 0.95rem;">{{ old('message') }}</textarea>
                    @error('message')
                        <div style="color: var(--danger); font-size: 0.85rem; margin-top: 6px; font-weight: 600;">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; display: flex; justify-content: center;">Kirim Permintaan</button>
            </form>
        </div>
    </div>
</div>
@endsection
