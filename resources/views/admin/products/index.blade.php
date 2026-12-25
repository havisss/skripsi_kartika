@extends('layouts.admin')

@section('title', 'Produk & Jasa')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Produk &amp; jasa</h1>
        <p class="page-subtitle">Kelola katalog perangkat keras, paket instalasi, dan jasa servis.</p>
    </div>
    <div class="page-header-actions">
        <span class="period-meta">{{ $products->count() }} item</span>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Tambah produk</span>
        </a>
    </div>
</div>

<section class="panel panel-tight">
    @if($products->isEmpty())
        <div class="empty-state">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
            <p class="empty-state-title">Katalog masih kosong</p>
            <p class="empty-state-desc">Tambahkan produk atau jasa pertama untuk mulai ditampilkan di toko.</p>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm" style="margin-top: 8px;">Tambah produk</a>
        </div>
    @else
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="col-right">Harga</th>
                        <th>Tipe</th>
                        <th>Stok</th>
                        <th class="col-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="thumb-cell">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-thumb">
                                    @else
                                        <div class="product-thumb-empty" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                        </div>
                                    @endif
                                    <span class="cell-primary">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td class="col-right cell-price">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                <span class="type-tag">{{ ucfirst($product->type) }}</span>
                            </td>
                            <td>
                                @if($product->type === 'jasa')
                                    <span class="cell-sub" style="margin-top: 0;">Jasa</span>
                                @elseif($product->stock > 0)
                                    <span class="status-pill status-in">
                                        <span class="status-dot" aria-hidden="true"></span>
                                        <span class="mono">{{ $product->stock }}</span>
                                    </span>
                                @else
                                    <span class="status-pill status-out">
                                        <span class="status-dot" aria-hidden="true"></span>
                                        <span>Habis</span>
                                    </span>
                                @endif
                            </td>
                            <td class="col-center">
                                <div class="inline-actions">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
