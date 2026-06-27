@extends('layouts.app')

@section('title', 'Kelola Produk')

@section('content')
<div class="admin-layout">
    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar">
        <h3 style="font-weight: 800; margin-bottom: 20px; color: var(--primary); padding-left: 16px;">Navigasi Admin</h3>
        <ul class="admin-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="admin-menu-link">
                    📊 Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}" class="admin-menu-link active">
                    📦 Kelola Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders') }}" class="admin-menu-link">
                    📝 Kelola Pesanan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.report') }}" class="admin-menu-link">
                    📈 Laporan Penjualan
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <main style="padding: 0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
            <div>
                <h1 class="section-title">Kelola Produk</h1>
                <p class="section-subtitle">Tambah, edit, atau hapus barang dan jasa dari katalog toko</p>
            </div>
            
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                ➕ Tambah Produk Baru
            </a>
        </div>

        <!-- Products List Card -->
        <div class="card">
            @if($products->isEmpty())
                <p style="color: var(--gray-400); text-align: center; padding: 24px;">Belum ada produk di database. Silakan klik tambah produk.</p>
            @else
                <div class="table-container" style="box-shadow: none; border: none; margin-bottom: 0;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th style="text-align: right;">Harga</th>
                                <th style="text-align: center;">Tipe</th>
                                <th style="text-align: center;">Stok</th>
                                <th style="text-align: center; width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            @else
                                                <div style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; background-color: var(--gray-100); border-radius: 4px; font-size: 0.7rem; color: var(--gray-400); font-weight: bold;">
                                                    No Img
                                                </div>
                                            @endif
                                            <strong style="color: var(--dark);">{{ $product->name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $product->category->name }}</td>
                                    <td style="text-align: right; font-weight: 600;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td style="text-align: center;">
                                        <span class="status-badge @if($product->type == 'barang') badge-barang @elseif($product->type == 'jasa') badge-jasa @else badge-paket @endif" style="padding: 2px 8px; font-size: 0.7rem;">
                                            {{ ucfirst($product->type) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        @if($product->type === 'jasa')
                                            <span style="color: var(--gray-400); font-style: italic;">N/A</span>
                                        @else
                                            @if($product->stock > 0)
                                                <span class="stock-in">{{ $product->stock }}</span>
                                            @else
                                                <span class="stock-out">Habis</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display: flex; gap: 8px; justify-content: center;">
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-outline btn-sm" style="padding: 4px 8px; font-size: 0.75rem;">
                                                📝 Edit
                                            </a>
                                            
                                            <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 0.75rem;">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>
</div>
@endsection
