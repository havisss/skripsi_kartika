@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div style="max-width: 480px; margin: 40px auto;">
    <div class="card">
        <h2 style="font-size: 1.8rem; font-weight: 800; text-align: center; margin-bottom: 8px; color: var(--primary);">
            Masuk Akun
        </h2>
        <p style="text-align: center; color: var(--gray-400); margin-bottom: 32px;">
            Silakan masuk untuk melanjutkan transaksi belanja Anda
        </p>

        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 20px; padding: 12px 16px;">
                <span>❌</span>
                <ul style="list-style: none; margin: 0; padding: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 10px; margin-bottom: 24px;">
                <input type="checkbox" name="remember" id="remember" style="width: 16px; height: 16px; cursor: pointer;">
                <label for="remember" style="font-size: 0.9rem; cursor: pointer; color: var(--gray-700); user-select: none;">
                    Ingat Saya
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Masuk Sekarang
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; font-size: 0.9rem; color: var(--gray-700);">
            Belum punya akun? 
            <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 700;">
                Daftar Akun Baru
            </a>
        </div>
    </div>
</div>
@endsection
