@extends('layouts.auth')

@section('title', 'Daftar Kemitraan - CV Budi Luhur Abadi')

@section('content')
<div style="width: 100%; max-width: 540px; animation: fadeIn 0.6s ease forwards;">
    <div class="card" style="width: 100%; max-width: 540px; padding: 48px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
        
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="display:inline-flex; align-items:center; justify-content:center; width:64px; height:64px; background-color:var(--bg-main); border-radius:50%; margin-bottom:16px; color:var(--secondary); border: 1px solid var(--border);">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5c-2.2 0-4 1.8-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
            </div>
            <h2 style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 800; color: var(--primary); margin-bottom: 8px;">Daftar Kemitraan</h2>
            <p style="color: var(--text-secondary); font-size: 0.95rem;">Buat akun untuk pengadaan solusi IT perusahaan Anda</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div style="margin-bottom: 24px;">
                <label for="name" class="form-label">Nama Lengkap / Perwakilan</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required style="height:48px;" placeholder="John Doe">
                @error('name')
                    <div style="color: var(--danger); font-size: 0.85rem; margin-top: 8px; font-weight:600;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="email" class="form-label">Email Perusahaan</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required style="height:48px;" placeholder="nama@perusahaan.com">
                @error('email')
                    <div style="color: var(--danger); font-size: 0.85rem; margin-top: 8px; font-weight:600;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="phone" class="form-label">Nomor HP / WhatsApp</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required style="height:48px;" placeholder="Contoh: 081234567890">
                @error('phone')
                    <div style="color: var(--danger); font-size: 0.85rem; margin-top: 8px; font-weight:600;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="address" class="form-label">Alamat Lengkap Perusahaan</label>
                <textarea class="form-control" id="address" name="address" required style="padding: 12px; font-family: inherit; font-size: 0.95rem; resize: vertical;" rows="3" placeholder="Tuliskan nama jalan, gedung, nomor kantor, RT/RW, kota, dsb.">{{ old('address') }}</textarea>
                @error('address')
                    <div style="color: var(--danger); font-size: 0.85rem; margin-top: 8px; font-weight:600;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
                <div>
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" class="form-control" id="password" name="password" required style="height:48px;" placeholder="••••••••">
                    @error('password')
                        <div style="color: var(--danger); font-size: 0.85rem; margin-top: 8px; font-weight:600;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="form-label">Konfirmasi Sandi</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required style="height:48px;" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 50px; font-size: 1.05rem;">
                Daftar Sekarang
            </button>
        </form>

        <div style="margin-top: 32px; text-align: center; border-top: 1px solid var(--border); padding-top: 24px;">
            <p style="color: var(--text-secondary); font-size: 0.95rem;">
                Sudah memiliki akun kemitraan? <a href="{{ route('login') }}" style="color: var(--secondary); font-weight: 700;">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
