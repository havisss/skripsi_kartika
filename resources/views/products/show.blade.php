@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="product-detail-page">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}#katalog" class="breadcrumb-back">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Kembali ke katalog</span>
        </a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span class="breadcrumb-current">{{ $product->category->name }}</span>
    </nav>

    <div class="product-detail-grid">
        <div class="product-detail-media">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="product-detail-empty">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    <span>Gambar produk belum tersedia</span>
                </div>
            @endif
        </div>

        <div class="product-detail-body">
            <span class="product-detail-category">{{ $product->category->name }}</span>

            <h1 class="product-detail-title">{{ $product->name }}</h1>

            <div class="product-detail-price-row">
                <div class="product-detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                @if($product->type === 'jasa')
                    <div class="product-stock stock-in">
                        <span class="stock-dot" aria-hidden="true"></span>
                        <span>Layanan tersedia</span>
                    </div>
                @elseif($product->stock > 0)
                    <div class="product-stock stock-in">
                        <span class="stock-dot" aria-hidden="true"></span>
                        <span>Stok tersedia · {{ $product->stock }} unit</span>
                    </div>
                @else
                    <div class="product-stock stock-out">
                        <span class="stock-dot" aria-hidden="true"></span>
                        <span>Stok habis</span>
                    </div>
                @endif
            </div>

            <div class="product-detail-spec">
                <h2>Spesifikasi &amp; keterangan</h2>
                <div class="product-detail-desc">{{ $product->description }}</div>
            </div>

            <div class="product-detail-purchase">
                @if($product->type === 'jasa' || $product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="purchase-form">
                        @csrf
                        <div class="purchase-qty">
                            <label for="quantity" class="form-label">Jumlah</label>
                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                class="form-control purchase-qty-input"
                                value="1"
                                min="1"
                                @if($product->type !== 'jasa') max="{{ $product->stock }}" @endif
                            >
                        </div>

                        <button type="submit" class="btn btn-primary purchase-submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            <span>Tambahkan ke pengadaan</span>
                        </button>
                    </form>
                @else
                    <div class="purchase-out-of-stock">
                        <a href="{{ route('kontak') }}" class="btn btn-outline" style="width: 100%;">
                            <span>Hubungi sales untuk pemesanan ulang</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
