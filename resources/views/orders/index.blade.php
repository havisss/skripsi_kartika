@extends('layouts.app')

@section('title', 'Riwayat Pengadaan')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="margin-bottom: 40px;" class="reveal">
        <h1 class="section-title">Riwayat Pengajuan</h1>
        <p class="section-subtitle">Pantau status proposal dan pengiriman perangkat Enterprise Anda</p>
    </div>

    @if($orders->isEmpty())
        <div class="card reveal" style="text-align: center; padding: 64px 40px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <div style="display:inline-flex; align-items:center; justify-content:center; width:80px; height:80px; background-color:var(--bg-main); border-radius:50%; margin-bottom:24px; color:var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16c0 1.1.9 2 2 2h12a2 2 0 0 0 2-2V8l-6-6z"></path><path d="M14 3v5h5M16 13H8M16 17H8M10 9H8"></path></svg>
            </div>
            <h3 style="margin-top: 16px; font-weight: 700; color: var(--primary); font-family: var(--font-heading); font-size: 1.5rem;">Belum Ada Riwayat Transaksi</h3>
            <p style="color: var(--text-secondary); margin-top: 8px; margin-bottom: 24px;">Anda belum melakukan pengajuan proposal atau pengadaan.</p>
            <a href="{{ route('home') }}" class="btn btn-primary" style="padding: 12px 24px;">
                Mulai Eksplorasi Solusi
            </a>
        </div>
    @else
        <div class="table-container reveal">
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Referensi (Invoice)</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Alamat Instalasi</th>
                        <th style="text-align: right;">Total Nilai</th>
                        <th style="width: 150px; text-align: center;">Status</th>
                        <th style="width: 120px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong style="color: var(--primary); font-family: monospace; font-size: 1.05rem;">{{ $order->order_number }}</strong>
                            </td>
                            <td style="color: var(--text-secondary);">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </td>
                            <td style="color: var(--text-secondary); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Str::limit($order->shipping_address, 35) }}
                            </td>
                            <td style="text-align: right; font-weight: 700; color: var(--text-primary);">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center;">
                                <span class="status-badge status-{{ $order->status }}">
                                    @if($order->status == 'pending')
                                        Menunggu Review
                                    @elseif($order->status == 'paid')
                                        Disetujui / Lunas
                                    @elseif($order->status == 'shipping')
                                        Tahap Instalasi
                                    @elseif($order->status == 'completed')
                                        Selesai
                                    @elseif($order->status == 'cancelled')
                                        Dibatalkan
                                    @endif
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm" style="padding: 8px 16px; font-size: 0.85rem;">
                                    Detail <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left:4px;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
