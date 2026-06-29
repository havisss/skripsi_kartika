@extends('layouts.auth')

@section('title', 'Login - CV Budi Luhur Abadi')

@section('content')
<div style="width: 100%; max-width: 480px; animation: fadeIn 0.6s ease forwards;">
    <div class="card" style="width: 100%; max-width: 480px; padding: 48px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
        
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="display:inline-flex; align-items:center; justify-content:center; width:64px; height:64px; background-color:var(--bg-main); border-radius:50%; margin-bottom:16px; color:var(--secondary); border: 1px solid var(--border);">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
            </div>
            <h2 style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 800; color: var(--primary); margin-bottom: 8px;">Portal Enterprise</h2>
            <p style="color: var(--text-secondary); font-size: 0.95rem;">Masuk ke akun perusahaan Anda</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div style="margin-bottom: 24px;">
                <label for="email" class="form-label">Email Perusahaan</label>
                <div style="position:relative;">
                    <span style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:var(--text-muted);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    </span>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus style="padding-left: 44px; height:48px;" placeholder="nama@perusahaan.com">
                </div>
                @error('email')
                    <div style="color: var(--danger); font-size: 0.85rem; margin-top: 8px; font-weight:600;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 32px;">
                <label for="password" class="form-label">Kata Sandi</label>
                <div style="position:relative;">
                    <span style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:var(--text-muted);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <input type="password" class="form-control" id="password" name="password" required style="padding-left: 44px; height:48px;" placeholder="••••••••">
                </div>
                @error('password')
                    <div style="color: var(--danger); font-size: 0.85rem; margin-top: 8px; font-weight:600;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 50px; font-size: 1.05rem;">
                Masuk ke Sistem
            </button>
        </form>

        <div style="margin-top: 32px; text-align: center; border-top: 1px solid var(--border); padding-top: 24px;">
            <p style="color: var(--text-secondary); font-size: 0.95rem;">
                Belum memiliki akun kemitraan? <a href="{{ route('register') }}" style="color: var(--secondary); font-weight: 700;">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
