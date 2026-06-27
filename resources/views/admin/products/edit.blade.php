@extends('layouts.app')

@section('title', 'Edit Produk ' . $product->name)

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
        <div style="margin-bottom: 24px;">
            <a href="{{ route('admin.products') }}" class="btn btn-outline btn-sm">
                &larr; Kembali ke Daftar Produk
            </a>
        </div>

        <div class="card" style="max-width: 720px;">
            <h2 style="font-weight: 800; margin-bottom: 8px; color: var(--primary);">Edit Produk / Jasa</h2>
            <p style="color: var(--gray-400); margin-bottom: 32px;">Perbarui detail produk atau paket jasa di bawah ini.</p>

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

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <!-- Name -->
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="name" class="form-label">Nama Produk / Jasa / Paket</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Type -->
                    <div class="form-group">
                        <label for="type" class="form-label">Tipe Item</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="barang" {{ old('type', $product->type) == 'barang' ? 'selected' : '' }}>Barang Fisik</option>
                            <option value="jasa" {{ old('type', $product->type) == 'jasa' ? 'selected' : '' }}>Jasa / Layanan</option>
                            <option value="paket" {{ old('type', $product->type) == 'paket' ? 'selected' : '' }}>Paket (Barang + Pasang)</option>
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="form-group">
                        <label for="price" class="form-label">Harga Satuan (Rupiah)</label>
                        <input type="number" name="price" id="price" class="form-control" value="{{ old('price', (int)$product->price) }}" required min="0">
                    </div>

                    <!-- Stock -->
                    <div class="form-group" id="stock-group">
                        <label for="stock" class="form-label">Stok</label>
                        <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" min="0">
                    </div>

                    <!-- Existing Image Preview & Image Upload -->
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="image" class="form-label">Gambar Produk</label>
                        @if($product->image)
                            <div style="margin-bottom: 12px;">
                                <p style="font-size: 0.8rem; color: var(--gray-400); margin-bottom: 4px;">Gambar Saat Ini:</p>
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 6px; border: 1px solid var(--gray-200);">
                            </div>
                        @endif
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        <small style="color: var(--gray-400);">*Pilih file baru jika ingin mengganti gambar produk.</small>
                    </div>

                    <!-- Description -->
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="description" class="form-label">Deskripsi Lengkap</label>
                        <textarea name="description" id="description" class="form-control" required>{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="padding: 12px 24px; font-size: 1rem; margin-top: 16px;">
                    Perbarui Produk
                </button>
            </form>
        </div>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('type');
        const stockGroup = document.getElementById('stock-group');
        const stockInput = document.getElementById('stock');

        function toggleStockInput() {
            if (typeSelect.value === 'jasa') {
                stockGroup.style.opacity = '0.5';
                stockInput.disabled = true;
                stockInput.value = '';
                stockInput.removeAttribute('required');
            } else {
                stockGroup.style.opacity = '1';
                stockInput.disabled = false;
                if (stockInput.value === '') {
                    stockInput.value = '0';
                }
                stockInput.setAttribute('required', 'required');
            }
        }

        typeSelect.addEventListener('change', toggleStockInput);
        toggleStockInput(); // Run on load
    });
</script>
@endsection
