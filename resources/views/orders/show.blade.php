@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.orders') }}" class="btn btn-outline btn-sm">
            &larr; Kembali ke Kelola Pesanan
        </a>
    @elseif(auth()->user()->isPimpinan())
        <a href="{{ route('pimpinan.dashboard') }}" class="btn btn-outline btn-sm">
            &larr; Kembali ke Dashboard
        </a>
    @else
        <a href="{{ route('customer.orders') }}" class="btn btn-outline btn-sm">
            &larr; Kembali ke Riwayat Pesanan
        </a>
    @endif

    <span style="font-weight: 700; color: var(--gray-400);">Tanggal Pesan: {{ $order->created_at->format('d M Y H:i') }}</span>
</div>

<div class="card" style="margin-bottom: 32px;">
    <!-- Order Header Info -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--gray-100); padding-bottom: 20px; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <span style="font-size: 0.9rem; color: var(--gray-400); font-weight: 600;">Nomor Invoice</span>
            <h2 style="font-size: 1.6rem; font-weight: 800; color: var(--primary);">{{ $order->order_number }}</h2>
        </div>
        
        <div>
            <span style="font-size: 0.9rem; color: var(--gray-400); font-weight: 600; display: block; text-align: right; margin-bottom: 4px;">Status Pesanan</span>
            <span class="status-badge status-{{ $order->status }}">
                @if($order->status == 'pending')
                    Belum Bayar
                @elseif($order->status == 'paid')
                    Lunas (Paid)
                @elseif($order->status == 'shipping')
                    Sedang Dikirim
                @elseif($order->status == 'completed')
                    Selesai
                @elseif($order->status == 'cancelled')
                    Dibatalkan
                @endif
            </span>
        </div>
    </div>

    <!-- Order Details Grid -->
    <div class="order-detail-grid">
        <!-- Billing/Customer Info -->
        <div style="border-right: 1px solid var(--gray-100); padding-right: 24px;">
            <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--primary);">Informasi Pelanggan</h4>
            <p style="font-size: 0.95rem; margin-bottom: 8px;"><strong>Nama Pembeli:</strong> {{ $order->user->name }}</p>
            <p style="font-size: 0.95rem; margin-bottom: 8px;"><strong>Email:</strong> {{ $order->user->email }}</p>
            <p style="font-size: 0.95rem; margin-bottom: 8px;"><strong>Nomor HP/WhatsApp:</strong> {{ $order->user->phone }}</p>
        </div>

        <!-- Shipping Info -->
        <div style="padding-left: 12px;">
            <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--primary);">Alamat Pengiriman</h4>
            <p style="font-size: 0.95rem; margin-bottom: 8px;"><strong>Kota Tujuan:</strong> {{ $order->shipping_city }}</p>
            <p style="font-size: 0.95rem; margin-bottom: 8px; line-height: 1.5;"><strong>Alamat Lengkap:</strong> {{ $order->shipping_address }}</p>
            @if($order->shipping_code)
                <p style="font-size: 0.95rem; margin-top: 12px; color: var(--success); font-weight: bold;">
                    📦 Nomor Resi Pengiriman: {{ $order->shipping_code }}
                </p>
            @endif
        </div>
    </div>

    <!-- Items List Table -->
    <h4 style="font-weight: 700; margin-bottom: 16px; color: var(--primary);">Daftar Produk & Jasa</h4>
    <div class="table-container" style="margin-bottom: 24px;">
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="width: 100px; text-align: center;">Tipe</th>
                    <th style="width: 150px; text-align: right;">Harga Satuan</th>
                    <th style="width: 100px; text-align: center;">Jumlah</th>
                    <th style="width: 150px; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $productTotal = 0; @endphp
                @foreach($order->items as $item)
                    @php
                        $subtotal = $item->price * $item->quantity;
                        $productTotal += $subtotal;
                    @endphp
                    <tr>
                        <td>
                            <strong style="color: var(--dark);">{{ $item->product->name }}</strong>
                        </td>
                        <td style="text-align: center;">
                            <span class="status-badge @if($item->product->type == 'barang') badge-barang @elseif($item->product->type == 'jasa') badge-jasa @else badge-paket @endif" style="padding: 2px 8px; font-size: 0.7rem;">
                                {{ ucfirst($item->product->type) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            {{ $item->quantity }}
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
                <!-- Subtotal Row -->
                <tr>
                    <td colspan="3" style="border: none;"></td>
                    <td style="text-align: right; font-weight: 600; background-color: var(--gray-100);">Subtotal Produk</td>
                    <td style="text-align: right; font-weight: 600; background-color: var(--gray-100);">
                        Rp {{ number_format($productTotal, 0, ',', '.') }}
                    </td>
                </tr>
                <!-- Shipping Cost Row -->
                <tr>
                    <td colspan="3" style="border: none;"></td>
                    <td style="text-align: right; font-weight: 600; background-color: var(--gray-100);">Ongkos Kirim</td>
                    <td style="text-align: right; font-weight: 600; background-color: var(--gray-100); color: var(--accent);">
                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </td>
                </tr>
                <!-- Total Row -->
                <tr>
                    <td colspan="3" style="border: none;"></td>
                    <td style="text-align: right; font-weight: 800; background-color: var(--primary); color: var(--white); font-size: 1rem;">Total Bayar</td>
                    <td style="text-align: right; font-weight: 800; background-color: var(--primary); color: var(--white); font-size: 1rem;">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Extra Transaction Info -->
    @if($order->status == 'paid' || $order->status == 'shipping' || $order->status == 'completed')
        <div style="background-color: var(--success-bg); border: 1.5px solid var(--success); padding: 16px 20px; border-radius: var(--radius-sm); font-size: 0.95rem; color: #065f46;">
            <strong>Informasi Pembayaran:</strong> Pembayaran lunas menggunakan <em>{{ $order->payment_method }}</em>. Kode transaksi token: <code>{{ $order->payment_token }}</code>.
        </div>
    @endif
</div>

<!-- Bottom Section: Simulated Payment Gateway (Midtrans Simulation) -->
@if($order->status == 'pending' && auth()->user()->isCustomer())
    <div class="payment-simulation-box">
        <h3>💳 Simulasi Payment Gateway (Midtrans Sandbox)</h3>
        <p>
            CV Budi Luhur Abadi telah terintegrasi dengan Payment Gateway Midtrans. Anda dapat memilih metode pembayaran Virtual Account, e-Wallet (Gopay/OVO), dll. Klik tombol di bawah untuk mensimulasikan pembayaran lunas berhasil secara langsung.
        </p>
        
        <form action="{{ route('orders.pay', $order->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-accent" style="padding: 14px 32px; font-size: 1.1rem; border-radius: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                Simulasikan Bayar Lunas (Midtrans)
            </button>
        </form>
    </div>
@endif
@endsection
