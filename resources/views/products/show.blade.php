@extends('layouts.app')

@section('title', $product->name . ' - Solusi Enterprise')

@section('content')
<div class="container reveal" style="padding: 40px 0;">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 32px;">
        <a href="{{ route('home') }}" class="btn btn-ghost" style="padding-left: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali ke Katalog
        </a>
    </div>

    <div class="product-card" style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; padding: 48px; border: none; box-shadow: var(--shadow-lg);">
        
        <!-- Left: Product Image -->
        <div style="background-color: var(--bg-main); border-radius: var(--radius-lg); padding: 24px; display:flex; align-items:center; justify-content:center; border: 1px solid var(--border);">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" style="max-width: 100%; height: auto; border-radius: var(--radius-md); mix-blend-mode: multiply;">
            @else
                <div style="color: var(--text-muted); font-weight: 600; display:flex; flex-direction:column; align-items:center; gap:16px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    <span>Gambar Tidak Tersedia</span>
                </div>
            @endif
        </div>

        <!-- Right: Product Info -->
        <div style="display: flex; flex-direction: column;">
            <!-- Badges -->
            <div style="display: flex; gap: 8px; margin-bottom: 24px;">
                <span style="background-color: var(--info-bg); color: var(--info); font-size: 0.75rem; padding: 4px 12px; border-radius: var(--radius-pill); font-weight: 700;">
                    {{ strtoupper($product->category) }}
                </span>
                <span style="background-color: var(--success-bg); color: var(--success); font-size: 0.75rem; padding: 4px 12px; border-radius: var(--radius-pill); font-weight: 700;">
                    ENTERPRISE GRADE
                </span>
            </div>

            <h1 style="font-family: var(--font-heading); font-size: 2.5rem; font-weight: 800; line-height: 1.2; margin-bottom: 16px; color: var(--primary);">
                {{ $product->name }}
            </h1>

            <div style="font-size: 2.25rem; font-weight: 800; color: var(--secondary); margin-bottom: 32px;">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <!-- Description -->
            <div style="margin-bottom: 32px; flex-grow: 1;">
                <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 12px; color: var(--text-primary);">Deskripsi Spesifikasi:</h3>
                <div style="color: var(--text-secondary); font-size: 1rem; line-height: 1.7; white-space: pre-line;">{{ $product->description }}</div>
            </div>

            <!-- Stock Status -->
            <div style="margin-bottom: 32px; display: flex; align-items: center; gap: 12px; padding: 16px; background-color: var(--bg-main); border-radius: var(--radius-md); border: 1px solid var(--border);">
                <span style="font-weight: 600; color: var(--text-primary);">Status Ketersediaan:</span>
                @if($product->category == 'Jasa')
                    <span class="status-badge status-paid">Layanan Tersedia</span>
                @else
                    @if($product->stock > 0)
                        <span class="status-badge status-paid">
                            Stok Tersedia ({{ $product->stock }} unit)
                        </span>
                    @else
                        <span class="status-badge status-cancelled">
                            Stok Habis
                        </span>
                    @endif
                @endif
            </div>

            <!-- Purchase Form -->
            @if($product->category == 'Jasa' || $product->stock > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display: flex; gap: 16px; align-items: flex-end;">
                    @csrf
                    
                    <div style="width: 120px;">
                        <label for="quantity" class="form-label">Jumlah</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" 
                               @if($product->category != 'Jasa') max="{{ $product->stock }}" @endif style="padding: 12px; text-align: center; font-size:1.1rem; font-weight:600;">
                    </div>

                    <button type="submit" class="btn btn-primary" style="flex-grow: 1; padding: 14px 24px; font-size: 1.05rem; height: 50px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        Tambahkan ke Pengadaan
                    </button>
                </form>
            @else
                <button class="btn btn-outline" style="width: 100%; padding: 14px; cursor: not-allowed; font-size: 1.05rem;" disabled>
                    Hubungi Sales (Stok Habis)
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
