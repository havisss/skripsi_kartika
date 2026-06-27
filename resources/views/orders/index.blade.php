@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div style="margin-bottom: 32px;">
    <h1 class="section-title">Riwayat Pesanan Anda</h1>
    <p class="section-subtitle">Pantau status pembayaran dan pengiriman barang CV Budi Luhur</p>
</div>

@if($orders->isEmpty())
    <div class="card" style="text-align: center; padding: 48px;">
        <span style="font-size: 3rem;">📦</span>
        <h3 style="margin-top: 16px; font-weight: 700;">Belum Ada Transaksi</h3>
        <p style="color: var(--gray-400); margin-top: 8px; margin-bottom: 20px;">Anda belum melakukan pembelian produk atau jasa apapun.</p>
        <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
            Mulai Belanja
        </a>
    </div>
@else
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor Invoice</th>
                    <th>Tanggal Pesan</th>
                    <th>Kota Tujuan</th>
                    <th style="text-align: right;">Total Transaksi</th>
                    <th style="width: 150px; text-align: center;">Status</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>
                            <strong style="color: var(--primary);">{{ $order->order_number }}</strong>
                        </td>
                        <td style="color: var(--gray-700);">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </td>
                        <td>
                            {{ $order->shipping_city }}
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="status-badge status-{{ $order->status }}" style="font-size: 0.75rem; padding: 4px 10px;">
                                @if($order->status == 'pending')
                                    Belum Bayar
                                @elseif($order->status == 'paid')
                                    Lunas
                                @elseif($order->status == 'shipping')
                                    Dikirim
                                @elseif($order->status == 'completed')
                                    Selesai
                                @elseif($order->status == 'cancelled')
                                    Batal
                                @endif
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm" style="padding: 6px 12px;">
                                Detail &rarr;
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
