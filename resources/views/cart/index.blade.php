@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div style="margin-bottom: 32px;">
    <h1 class="section-title">Keranjang Belanja Anda</h1>
    <p class="section-subtitle">Tinjau produk & jasa pilihan Anda sebelum melakukan pembayaran</p>
</div>

@if(empty($cart))
    <div class="card" style="text-align: center; padding: 60px;">
        <span style="font-size: 4rem;">🛒</span>
        <h2 style="margin-top: 20px; font-weight: 800;">Keranjang Belanja Kosong</h2>
        <p style="color: var(--gray-400); margin-top: 8px; margin-bottom: 24px;">Anda belum menambahkan barang atau jasa apapun ke dalam keranjang.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">
            Belanja Sekarang
        </a>
    </div>
@else
    <div class="cart-layout">
        <!-- Left: Cart Items Table -->
        <div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk & Jasa</th>
                            <th style="width: 150px;">Harga</th>
                            <th style="width: 140px; text-align: center;">Jumlah</th>
                            <th style="width: 150px;">Subtotal</th>
                            <th style="width: 60px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $item)
                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td>
                                    <div class="product-row-detail">
                                        @if($item['image'])
                                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="product-row-image">
                                        @else
                                            <div class="product-row-image" style="display: flex; justify-content: center; align-items: center; background-color: var(--gray-100); color: var(--gray-400); font-weight: 700; font-size: 0.75rem;">
                                                No Img
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('product.show', $item['slug']) }}" style="font-weight: 700; color: var(--dark); font-size: 0.95rem;">
                                                {{ $item['name'] }}
                                            </a>
                                            <div style="font-size: 0.8rem; margin-top: 4px;">
                                                <span class="status-badge @if($item['type'] == 'barang') badge-barang @elseif($item['type'] == 'jasa') badge-jasa @else badge-paket @endif" style="padding: 2px 6px;">
                                                    {{ ucfirst($item['type']) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </td>
                                <td style="text-align: center;">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" style="display: flex; align-items: center; justify-content: center; gap: 4px;">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width: 60px; padding: 6px; text-align: center; border: 1.5px solid var(--gray-200); border-radius: var(--radius-sm);" onchange="this.form.submit()">
                                        <button type="submit" class="btn btn-outline btn-sm" style="padding: 6px 8px;" title="Update">
                                            🔄
                                        </button>
                                    </form>
                                </td>
                                <td style="font-weight: 700;">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>
                                <td style="text-align: center;">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline btn-sm" style="border-color: var(--danger); color: var(--danger); padding: 6px 10px;" onclick="return confirm('Hapus produk ini dari keranjang?')" title="Hapus">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Cart Navigation Actions -->
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <a href="{{ route('home') }}" class="btn btn-outline">
                    &larr; Lanjut Belanja
                </a>
                
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-outline" style="border-color: var(--danger); color: var(--danger); background: transparent;" onclick="return confirm('Kosongkan keranjang belanja?')">
                        Kosongkan Keranjang
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Summary Card -->
        <div>
            <div class="cart-summary">
                <h3 style="font-weight: 800; border-bottom: 2px solid var(--gray-100); padding-bottom: 12px; margin-bottom: 20px; color: var(--primary);">
                    Ringkasan Belanja
                </h3>
                
                <div class="summary-row">
                    <span>Jumlah Barang/Jasa</span>
                    <span style="font-weight: 600;">
                        {{ array_sum(array_column($cart, 'quantity')) }} unit
                    </span>
                </div>
                
                <div class="summary-row">
                    <span>Subtotal Harga</span>
                    <span style="font-weight: 600;">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <div class="summary-row total">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <p style="font-size: 0.8rem; color: var(--gray-400); margin-bottom: 24px; text-align: center; line-height: 1.4;">
                    *Ongkos kirim (API RajaOngkir) & Payment Gateway (API Midtrans) akan diproses pada langkah checkout selanjutnya.
                </p>

                <a href="{{ route('checkout') }}" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 1rem; text-align: center; display: block;">
                    Lanjut ke Checkout
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
