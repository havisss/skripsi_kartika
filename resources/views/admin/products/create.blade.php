@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah produk &amp; jasa</h1>
        <p class="page-subtitle">Lengkapi detail perangkat atau layanan baru untuk ditampilkan di katalog.</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('admin.products') }}" class="btn btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Kembali</span>
        </a>
    </div>
</div>

<section class="panel form-panel">
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 20px;" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            <ul class="alert-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="form-group form-span-2">
                <label for="name" class="form-label">Nama produk / jasa / paket</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: CCTV Hikvision 2MP Indoor Dome" required>
            </div>

            <div class="form-group">
                <label for="category_id" class="form-label">Kategori</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="" disabled selected>Pilih kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="type" class="form-label">Tipe item</label>
                <select name="type" id="type" class="form-control" required>
                    <option value="barang" {{ old('type') === 'barang' ? 'selected' : '' }}>Barang fisik</option>
                    <option value="jasa" {{ old('type') === 'jasa' ? 'selected' : '' }}>Jasa / layanan</option>
                    <option value="paket" {{ old('type') === 'paket' ? 'selected' : '' }}>Paket (barang + pasang)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="price" class="form-label">Harga satuan (Rp)</label>
                <input type="number" name="price" id="price" class="form-control mono" value="{{ old('price') }}" placeholder="350000" required min="0">
            </div>

            <div class="form-group" id="stock-group">
                <label for="stock" class="form-label">Stok awal</label>
                <input type="number" name="stock" id="stock" class="form-control mono" value="{{ old('stock', 0) }}" placeholder="10" min="0">
            </div>

            <div class="form-group form-span-2">
                <label for="image" class="form-label">Gambar produk</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                <span class="form-hint">Format JPG, PNG, atau WEBP, maksimal 2 MB.</span>
            </div>

            <div class="form-group form-span-2">
                <label for="description" class="form-label">Spesifikasi &amp; deskripsi</label>
                <textarea name="description" id="description" class="form-control" placeholder="Tuliskan spesifikasi perangkat atau cakupan pekerjaan..." required>{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan produk</button>
            <a href="{{ route('admin.products') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</section>
@endsection

@section('extra-scripts')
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
        toggleStockInput();
    });
</script>
@endsection
