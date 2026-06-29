@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $order->order_number)

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;" class="reveal">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.orders') }}" class="btn btn-ghost" style="padding-left: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Kelola Pengajuan
            </a>
        @elseif(auth()->user()->isPimpinan())
            <a href="{{ route('pimpinan.dashboard') }}" class="btn btn-ghost" style="padding-left: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('customer.orders') }}" class="btn btn-ghost" style="padding-left: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Riwayat Pengajuan
            </a>
        @endif

        <span style="font-weight: 600; color: var(--text-muted); font-size: 0.9rem;">
            Tanggal Pengajuan: {{ $order->created_at->format('d M Y H:i') }}
        </span>
    </div>

    <div class="card reveal" style="padding: 40px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: 32px;">
        <!-- Order Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border); padding-bottom: 24px; margin-bottom: 32px; flex-wrap: wrap; gap: 16px;">
            <div>
                <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Nomor Referensi (Invoice)</span>
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--primary); font-family: monospace;">{{ $order->order_number }}</h2>
            </div>
            
            <div style="text-align: right;">
                <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Status Pengajuan</span>
                <span class="status-badge status-{{ $order->status }}" style="font-size: 1rem; padding: 6px 16px;">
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
            </div>
        </div>

        <!-- Customer & Shipping Info -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
            <div>
                <h4 style="font-weight: 700; margin-bottom: 16px; color: var(--primary); font-size: 1.1rem; border-left: 4px solid var(--secondary); padding-left: 12px;">Informasi Instansi</h4>
                <div style="padding-left: 16px;">
                    <p style="font-size: 0.95rem; margin-bottom: 12px;"><strong style="color: var(--text-primary); display:inline-block; width: 120px;">Pemohon:</strong> <span style="color: var(--text-secondary);">{{ $order->user->name }}</span></p>
                    <p style="font-size: 0.95rem; margin-bottom: 12px;"><strong style="color: var(--text-primary); display:inline-block; width: 120px;">Email:</strong> <span style="color: var(--text-secondary);">{{ $order->user->email }}</span></p>
                    <p style="font-size: 0.95rem; margin-bottom: 12px;"><strong style="color: var(--text-primary); display:inline-block; width: 120px;">Kontak:</strong> <span style="color: var(--text-secondary);">{{ $order->user->phone }}</span></p>
                </div>
            </div>

            <div>
                <h4 style="font-weight: 700; margin-bottom: 16px; color: var(--primary); font-size: 1.1rem; border-left: 4px solid var(--secondary); padding-left: 12px;">Lokasi Instalasi</h4>
                <div style="padding-left: 16px;">
                    <p style="font-size: 0.95rem; margin-bottom: 12px;"><strong style="color: var(--text-primary); display:inline-block; width: 120px;">Area/Kota:</strong> <span style="color: var(--text-secondary);">{{ $order->shipping_city }}</span></p>
                    <p style="font-size: 0.95rem; margin-bottom: 12px; line-height: 1.5; display: flex;"><strong style="color: var(--text-primary); display:inline-block; width: 120px; flex-shrink: 0;">Alamat Detail:</strong> <span style="color: var(--text-secondary);">{{ $order->shipping_address }}</span></p>
                    @if($order->shipping_code)
                        <div style="margin-top: 16px; padding: 12px; background-color: var(--success-bg); border: 1px solid #A7F3D0; border-radius: var(--radius-sm); color: var(--success); font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                            Kode Referensi Logistik: {{ $order->shipping_code }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <h4 style="font-weight: 700; margin-bottom: 20px; color: var(--primary); font-size: 1.1rem; border-left: 4px solid var(--secondary); padding-left: 12px;">Rincian Pengadaan</h4>
        <div class="table-container" style="margin-bottom: 32px;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Deskripsi Solusi/Perangkat</th>
                        <th style="width: 100px; text-align: center;">Tipe</th>
                        <th style="width: 150px; text-align: right;">Harga Satuan</th>
                        <th style="width: 100px; text-align: center;">Kuantitas</th>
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
                                <strong style="color: var(--text-primary); font-size: 0.95rem;">{{ $item->product->name }}</strong>
                            </td>
                            <td style="text-align: center;">
                                <span style="background-color: var(--bg-surface-alt); padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase;">
                                    {{ $item->product->type }}
                                </span>
                            </td>
                            <td style="text-align: right; color: var(--text-secondary);">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center; color: var(--text-secondary);">
                                {{ $item->quantity }}
                            </td>
                            <td style="text-align: right; font-weight: 700; color: var(--text-primary);">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                    <!-- Subtotal -->
                    <tr>
                        <td colspan="3" style="border: none;"></td>
                        <td style="text-align: right; font-weight: 600; color: var(--text-secondary);">Subtotal Produk</td>
                        <td style="text-align: right; font-weight: 700; color: var(--text-primary);">
                            Rp {{ number_format($productTotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    <!-- Shipping -->
                    <tr>
                        <td colspan="3" style="border: none;"></td>
                        <td style="text-align: right; font-weight: 600; color: var(--text-secondary);">Mobilisasi/Logistik</td>
                        <td style="text-align: right; font-weight: 700; color: var(--primary);">
                            Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                        </td>
                    </tr>
                    <!-- Total -->
                    <tr>
                        <td colspan="3" style="border: none;"></td>
                        <td style="text-align: right; font-weight: 800; font-size: 1.1rem; color: var(--primary);">Total Nilai Pengajuan</td>
                        <td style="text-align: right; font-weight: 800; font-size: 1.1rem; color: var(--secondary);">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Payment Info -->
        @if($order->status == 'paid' || $order->status == 'shipping' || $order->status == 'completed')
            <div class="alert alert-success" style="align-items: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <div style="flex-grow: 1;">
                    <strong>Pembayaran Terkonfirmasi:</strong> Transaksi lunas via <em>{{ strtoupper($order->payment_method) }}</em>. Kode Token Gateway: <code style="background: rgba(255,255,255,0.5); padding: 2px 6px; border-radius: 4px; border: 1px solid rgba(16,185,129,0.3);">{{ $order->payment_token }}</code>.
                </div>
            </div>
        @endif
    </div>

    <!-- Payment Gateway Simulation -->
    @if($order->status == 'pending' && auth()->user()->isCustomer())
        <div class="card reveal" style="padding: 32px; background-color: var(--primary); color: white; border-radius: var(--radius-lg); text-align: center; border: 1px solid var(--primary-hover);">
            <div style="margin-bottom: 16px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
            </div>
            <h3 style="font-family: var(--font-heading); font-size: 1.5rem; margin-bottom: 12px; font-weight: 700;">Simulasi Payment Gateway Terintegrasi</h3>
            <p style="color: #94A3B8; font-size: 0.95rem; margin-bottom: 24px; max-width: 600px; margin-left: auto; margin-right: auto;">
                Sistem e-commerce kami terhubung dengan Payment Gateway Midtrans (Sandbox). Klik tombol di bawah untuk mensimulasikan proses pembayaran lunas melalui sistem B2B payment kami.
            </p>
            
            <form action="{{ route('orders.pay', $order->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="background-color: white; color: var(--primary); padding: 14px 32px; font-size: 1.05rem; font-weight: 700; border-radius: var(--radius-pill);">
                    Simulasikan Pembayaran Lunas (B2B Gateway)
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
