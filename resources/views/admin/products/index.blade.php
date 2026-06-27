@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-main); margin-bottom: 4px;">Kelola Produk & Jasa</h3>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0;">Tambah, edit, atau hapus barang dan jasa dari katalog toko</p>
    </div>
    
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary" style="margin-top: 2px;">
        <i class="fa-solid fa-plus"></i> Tambah Produk Baru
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
                                                <div style="width: 36px; height: 36px; display: flex; justify-content: center; align-items: center; background-color: #f1f5f9; border-radius: 6px; font-size: 0.7rem; color: #94a3b8; font-weight: 600;">
                                                    No Img
                                                </div>
                                            @endif
                                            <span style="font-weight: 600; color: #0f172a;">{{ $product->name }}</span>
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
                                             <span style="color: #94a3b8; font-style: italic;">N/A</span>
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
                                             <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-outline btn-sm">
                                                 <i class="fa-solid fa-pen-to-square"></i> Edit
                                             </a>
                                             
                                             <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                 @csrf
                                                 @method('DELETE')
                                                 <button type="submit" class="btn btn-danger btn-sm">
                                                     <i class="fa-solid fa-trash-can"></i> Hapus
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
@endsection
