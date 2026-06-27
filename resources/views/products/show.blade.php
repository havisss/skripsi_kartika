@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('home') }}" class="btn btn-outline btn-sm">
        &larr; Kembali ke Katalog
    </a>
</div>

<div class="card" style="padding: 40px;">
    <div style="display: grid; grid-template-columns: minmax(300px, 1fr) 1.2fr; gap: 40px; align-items: start;">
        
        <!-- Left: Product Image -->
        <div>
            <div style="background-color: var(--gray-100); border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--gray-200); position: relative; padding-top: 75%;">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; color: var(--gray-400); font-weight: 700; font-size: 1.2rem;">
                        Tidak Ada Gambar
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Product Info Details -->
        <div>
            <!-- Badges -->
            <div style="display: flex; gap: 8px; margin-bottom: 12px;">
                <span class="product-category" style="margin-bottom: 0; font-size: 0.9rem;">
                    {{ $product->category->name }}
                </span>
                <span style="font-size: 0.75rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; display: inline-block; text-transform: uppercase;" 
                      class="@if($product->type == 'barang') badge-barang @elseif($product->type == 'jasa') badge-jasa @else badge-paket @endif">
                    {{ $product->type }}
                </span>
            </div>

            <h1 style="font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-bottom: 16px; color: var(--dark);">
                {{ $product->name }}
            </h1>

            <div style="font-size: 2rem; font-weight: 800; color: var(--accent); margin-bottom: 24px; border-bottom: 1px solid var(--gray-200); padding-bottom: 16px;">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <!-- Description -->
            <div style="margin-bottom: 28px;">
                <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 8px; color: var(--gray-700);">Deskripsi Produk / Jasa:</h3>
                <div style="color: var(--gray-700); font-size: 0.95rem; line-height: 1.7; white-space: pre-line;">
                    {{ $product->description }}
                </div>
            </div>

            <!-- Stock status / availability -->
            <div style="margin-bottom: 32px; display: flex; align-items: center; gap: 12px; font-size: 0.95rem;">
                <span style="font-weight: 700;">Status Ketersediaan:</span>
                @if($product->type == 'jasa')
                    <span class="status-badge status-paid" style="background-color: var(--success-bg); color: var(--success);">Layanan Tersedia</span>
                @else
                    @if($product->stock > 0)
                        <span class="status-badge status-paid" style="background-color: var(--success-bg); color: var(--success);">
                            Stok Tersedia ({{ $product->stock }} unit)
                        </span>
                    @else
                        <span class="status-badge status-cancelled" style="background-color: var(--danger-bg); color: var(--danger);">
                            Stok Habis
                        </span>
                    @endif
                @endif
            </div>

            <!-- Purchase Form -->
            @if($product->type == 'jasa' || $product->stock > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display: flex; gap: 16px; align-items: flex-end;">
                    @csrf
                    
                    <div style="width: 100px;">
                        <label for="quantity" class="form-label">Jumlah</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" 
                               @if($product->type != 'jasa') max="{{ $product->stock }}" @endif style="padding: 10px 12px; text-align: center;">
                    </div>

                    <button type="submit" class="btn btn-primary" style="flex-grow: 1; padding: 12px 24px; font-size: 1rem; height: 46px;">
                        Masukkan Keranjang Belanja
                    </button>
                </form>
            @else
                <button class="btn btn-secondary" style="width: 100%; padding: 12px; cursor: not-allowed; font-size: 1rem;" disabled>
                    Stok Produk Habis
                </button>
            @endif

        </div>
    </div>
</div>
@endsection
