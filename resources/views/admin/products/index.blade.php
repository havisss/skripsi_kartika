@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('extra-styles')
<style>
    .products-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
    }
    
    .table-container {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        margin-top: 8px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background-color: #f8fafc;
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }

    .table td {
        padding: 16px;
        font-size: 0.88rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: var(--text-main);
    }

    .table tbody tr {
        transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f8fafc !important;
    }

    .product-img {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .product-no-img {
        width: 44px;
        height: 44px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #f1f5f9;
        border-radius: 10px;
        font-size: 0.68rem;
        color: #94a3b8;
        font-weight: 700;
        border: 1px dashed #cbd5e1;
    }

    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
    }

    .stock-badge-in {
        background-color: rgba(44, 203, 118, 0.1);
        color: #1e7d47;
    }

    .stock-badge-out {
        background-color: rgba(255, 82, 82, 0.1);
        color: #d32f2f;
        font-weight: 800;
    }

    .action-btn-group {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn-action-edit {
        background-color: transparent;
        color: var(--primary-blue);
        border: 1px solid rgba(91, 96, 229, 0.2);
        padding: 0 14px;
        height: 32px;
        font-size: 0.78rem;
        font-weight: 700;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-action-edit:hover {
        background-color: rgba(91, 96, 229, 0.05);
        border-color: var(--primary-blue);
        transform: translateY(-1px);
    }

    .btn-action-delete {
        background-color: transparent;
        color: var(--danger-red);
        border: 1px solid rgba(255, 82, 82, 0.2);
        padding: 0 14px;
        height: 32px;
        font-size: 0.78rem;
        font-weight: 700;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-action-delete:hover {
        background-color: rgba(255, 82, 82, 0.05);
        border-color: var(--danger-red);
        transform: translateY(-1px);
    }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
    <div>
        <h3 style="font-size: 1.45rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; margin-bottom: 4px;">Kelola Katalog Produk & Jasa</h3>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0;">Tambah, edit, atau hapus barang dan jasa dari katalog toko</p>
    </div>
    
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary" style="border-radius: 10px; height: 42px; display: inline-flex; align-items: center; gap: 8px; font-weight: 700;">
        <i class="fa-solid fa-plus"></i> Tambah Produk Baru
    </a>
</div>

<!-- Products List Card -->
<div class="products-card">
    @if($products->isEmpty())
        <div style="text-align: center; padding: 48px 24px;">
            <i class="fa-solid fa-box-open" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 16px;"></i>
            <h4 style="font-size: 1.1rem; font-weight: 700; color: #475569; margin-bottom: 4px;">Belum Ada Produk</h4>
            <p style="color: #94a3b8; font-size: 0.88rem; margin-bottom: 16px;">Katalog produk Anda masih kosong di database.</p>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">Mulai Tambah Produk</a>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th style="text-align: right; width: 140px;">Harga</th>
                        <th style="text-align: center; width: 120px;">Tipe</th>
                        <th style="text-align: center; width: 120px;">Stok</th>
                        <th style="text-align: center; width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
                                    @else
                                        <div class="product-no-img">
                                            No Img
                                        </div>
                                    @endif
                                    <span style="font-weight: 700; color: #0f172a; font-size: 0.92rem;">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: #475569; font-size: 0.88rem;">{{ $product->category->name }}</span>
                            </td>
                            <td style="text-align: right; font-weight: 800; color: #0f172a;">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center;">
                                <span class="status-badge @if($product->type == 'barang') badge-barang @elseif($product->type == 'jasa') badge-jasa @else badge-paket @endif" style="font-size: 0.72rem; padding: 4px 10px; font-weight: 700;">
                                    {{ ucfirst($product->type) }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                @if($product->type === 'jasa')
                                     <span style="color: #94a3b8; font-style: italic; font-size: 0.82rem;">N/A (Jasa)</span>
                                @else
                                    @if($product->stock > 0)
                                        <span class="stock-badge stock-badge-in">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background-color: #2ccb76; display: inline-block;"></span>
                                            {{ $product->stock }} Item
                                        </span>
                                    @else
                                        <span class="stock-badge stock-badge-out">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background-color: #ff5252; display: inline-block;"></span>
                                            Habis
                                        </span>
                                    @endif
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <div class="action-btn-group">
                                     <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-action-edit">
                                         <i class="fa-solid fa-pen-to-square"></i> Edit
                                     </a>
                                     
                                     <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" style="margin: 0;">
                                         @csrf
                                         @method('DELETE')
                                         <button type="submit" class="btn-action-delete">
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
