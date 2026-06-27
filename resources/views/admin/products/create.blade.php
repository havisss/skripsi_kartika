@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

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
            <h2 style="font-weight: 800; margin-bottom: 8px; color: var(--primary);">Tambah Produk / Jasa</h2>
            <p style="color: var(--gray-400); margin-bottom: 32px;">Lengkapi detail produk atau paket jasa baru di bawah ini.</p>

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

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <!-- Name -->
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="name" class="form-label">Nama Produk / Jasa / Paket</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: CCTV Hikvision 2MP" required>
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Type -->
                    <div class="form-group">
                        <label for="type" class="form-label">Tipe Item</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="barang" {{ old('type') == 'barang' ? 'selected' : '' }}>Barang Fisik</option>
                            <option value="jasa" {{ old('type') == 'jasa' ? 'selected' : '' }}>Jasa / Layanan</option>
                            <option value="paket" {{ old('type') == 'paket' ? 'selected' : '' }}>Paket (Barang + Pasang)</option>
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="form-group">
                        <label for="price" class="form-label">Harga Satuan (Rupiah)</label>
                        <input type="number" name="price" id="price" class="form-control" value="{{ old('price') }}" placeholder="Contoh: 350000" required min="0">
                    </div>

                    <!-- Stock -->
                    <div class="form-group" id="stock-group">
                        <label for="stock" class="form-label">Stok Awal</label>
                        <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', 0) }}" placeholder="Contoh: 10" min="0">
                    </div>

                    <!-- Image Upload -->
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="image" class="form-label">Gambar Produk</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        <small style="color: var(--gray-400);">*Format gambar: JPG, JPEG, PNG, WEBP (Maksimal 2MB).</small>
                    </div>

                    <!-- Description -->
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="description" class="form-label">Deskripsi Lengkap</label>
                        <textarea name="description" id="description" class="form-control" placeholder="Tuliskan spesifikasi produk atau cakupan jasa pengerjaan..." required>{{ old('description') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="padding: 12px 24px; font-size: 1rem; margin-top: 16px;">
                    Simpan Produk
                </button>
            </form>
        </div>
    </main>
</div>

<!-- Script to handle Stock input behavior based on product type -->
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
                if (!stockInput.value) {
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
