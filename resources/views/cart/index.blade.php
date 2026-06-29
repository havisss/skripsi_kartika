@extends('layouts.app')

@section('title', 'Keranjang Belanja - Pengadaan IT')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="margin-bottom: 40px;" class="reveal">
        <h1 class="section-title">Keranjang Pengadaan</h1>
        <p class="section-subtitle" style="margin-bottom: 0;">Tinjau perangkat & layanan IT sebelum mengajukan permohonan</p>
    </div>

    @if(empty($cart))
        <div class="card reveal" style="text-align: center; padding: 80px 40px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <div style="display:inline-flex; align-items:center; justify-content:center; width:80px; height:80px; background-color:var(--bg-main); border-radius:50%; margin-bottom:24px; color:var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
            </div>
            <h2 style="font-family: var(--font-heading); font-weight: 700; color: var(--primary); margin-bottom: 12px; font-size: 1.8rem;">Daftar Pengadaan Kosong</h2>
            <p style="color: var(--text-secondary); margin-bottom: 32px;">Anda belum menambahkan solusi atau perangkat apapun.</p>
            <a href="{{ route('home') }}" class="btn btn-primary" style="padding: 12px 32px;">
                Eksplorasi Solusi
            </a>
        </div>
    @else
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
            <!-- Left: Cart Items Table -->
            <div class="reveal-left">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Deskripsi Solusi</th>
                                <th style="width: 150px;">Harga Satuan</th>
                                <th style="width: 120px; text-align: center;">Jumlah</th>
                                <th style="width: 150px;">Subtotal</th>
                                <th style="width: 60px;"></th>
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
                                        <div style="display: flex; gap: 16px; align-items: center;">
                                            @if($item['image'])
                                                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" style="width: 64px; height: 64px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                                            @else
                                                <div style="width: 64px; height: 64px; border-radius: var(--radius-sm); background-color: var(--bg-main); display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.7rem; border: 1px solid var(--border);">
                                                    No Img
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('product.show', $item['slug']) }}" style="font-weight: 600; color: var(--text-primary); font-size: 1rem; display: block; margin-bottom: 4px;">
                                                    {{ $item['name'] }}
                                                </a>
                                                <span style="font-size: 0.75rem; background-color: var(--bg-surface-alt); padding: 2px 8px; border-radius: 4px; color: var(--text-secondary); font-weight: 600;">
                                                    {{ strtoupper($item['type']) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="color: var(--text-secondary);">
                                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                                    </td>
                                    <td style="text-align: center;">
                                        <form action="{{ route('cart.update', $id) }}" method="POST" style="display: flex; gap: 8px;">
                                            @csrf
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control" style="width: 70px; padding: 6px; text-align: center; height: 36px;" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td style="font-weight: 700; color: var(--primary);">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </td>
                                    <td style="text-align: center;">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--danger); padding: 8px;" onclick="return confirm('Hapus item dari pengadaan?')" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Cart Actions -->
                <div style="display: flex; justify-content: space-between; margin-top: 24px;">
                    <a href="{{ route('home') }}" class="btn btn-outline">Lanjut Pilih Solusi</a>
                    
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-ghost" style="color: var(--text-muted);" onclick="return confirm('Kosongkan semua daftar?')">
                            Kosongkan Daftar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Summary Card -->
            <div class="reveal-right">
                <div class="card" style="padding: 32px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); position: sticky; top: 100px;">
                    <h3 style="font-family: var(--font-heading); font-size: 1.25rem; margin-bottom: 24px; color: var(--primary);">
                        Estimasi Biaya
                    </h3>
                    
                    <div style="display:flex; justify-content:space-between; margin-bottom: 16px; color: var(--text-secondary);">
                        <span>Total Item</span>
                        <span style="font-weight: 600;">{{ array_sum(array_column($cart, 'quantity')) }} unit</span>
                    </div>
                    
                    <div style="display:flex; justify-content:space-between; margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--border); color: var(--text-secondary);">
                        <span>Subtotal Hardware/Layanan</span>
                        <span style="font-weight: 600;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <div style="display:flex; justify-content:space-between; margin-bottom: 32px;">
                        <span style="font-weight: 700; color: var(--primary); font-size: 1.1rem;">Total Estimasi</span>
                        <span style="font-weight: 800; color: var(--secondary); font-size: 1.25rem;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 24px; line-height: 1.5;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: text-bottom;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        Biaya pengiriman dan pajak (PPN) akan dihitung pada tahap checkout.
                    </p>

                    <a href="{{ route('checkout') }}" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 1.05rem;">
                        Lanjut ke Pengajuan
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
