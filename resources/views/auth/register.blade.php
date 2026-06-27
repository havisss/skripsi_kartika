@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div style="max-width: 540px; margin: 40px auto;">
    <div class="card">
        <h2 style="font-size: 1.8rem; font-weight: 800; text-align: center; margin-bottom: 8px; color: var(--primary);">
            Daftar Akun Baru
        </h2>
        <p style="text-align: center; color: var(--gray-400); margin-bottom: 32px;">
            Lengkapi data diri untuk berbelanja produk & jasa CV Budi Luhur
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

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Nama Lengkap Anda" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Nomor WhatsApp / HP</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="Contoh: 081234567890" value="{{ old('phone') }}" required>
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Alamat Lengkap Pengiriman</label>
                <textarea name="address" id="address" class="form-control" placeholder="Tuliskan alamat lengkap beserta kota, provinsi, dan kode pos" required>{{ old('address') }}</textarea>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group" style="margin-bottom: 28px;">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Daftar Akun Baru
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; font-size: 0.9rem; color: var(--gray-700);">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 700;">
                Masuk Di Sini
            </a>
        </div>
    </div>
</div>
@endsection
