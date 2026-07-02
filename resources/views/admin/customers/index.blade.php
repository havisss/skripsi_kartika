@extends('layouts.admin')

@section('title', 'Daftar Pelanggan')

@section('content')
<div class="card" style="border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 32px; background-color: var(--card-bg); box-shadow: var(--shadow-sm); animation: fadeIn 0.4s ease;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
        <div>
            <h2 style="font-family: var(--font-heading); color: var(--text-main); font-size: 1.6rem; font-weight: 800; letter-spacing: -0.5px;">Daftar Pelanggan</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">Daftar akun pelanggan kemitraan beserta riwayat pengadaan mereka.</p>
        </div>
        <div style="background-color: rgba(91, 96, 229, 0.1); color: var(--primary-blue); font-weight: 700; font-size: 0.9rem; padding: 8px 16px; border-radius: var(--radius-sm); border: 1px solid rgba(91, 96, 229, 0.2);">
            Total: {{ $customers->count() }} Pelanggan
        </div>
    </div>

    @if($customers->isEmpty())
        <div style="text-align: center; padding: 64px 20px;">
            <div style="display:inline-flex; align-items:center; justify-content:center; width:80px; height:80px; background-color:var(--bg-primary); border-radius:50%; margin-bottom:24px; color:var(--text-muted);">
                <i class="fa-solid fa-users" style="font-size: 2.2rem;"></i>
            </div>
            <h3 style="font-weight: 700; color: var(--text-main); font-size: 1.3rem;">Belum Ada Pelanggan</h3>
            <p style="color: var(--text-muted); margin-top: 8px;">Tidak ada akun pelanggan terdaftar saat ini.</p>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 200px;">Nama / Perwakilan</th>
                        <th style="width: 150px;">Kontak</th>
                        <th style="width: 250px;">Alamat Kantor</th>
                        <th style="width: 130px; text-align: right;">Total Pengadaan</th>
                        <th>Riwayat Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                        @php
                            // Calculate total expenditure (exclude cancelled orders)
                            $totalSpend = $customer->orders->where('status', '!=', 'cancelled')->sum('total_price');
                        @endphp
                        <tr>
                            <td style="vertical-align: top;">
                                <strong style="color: var(--text-main); display: block; font-size: 0.95rem;">{{ $customer->name }}</strong>
                                <span style="font-size: 0.8rem; color: var(--text-muted);">Gabung: {{ $customer->created_at->format('d M Y') }}</span>
                            </td>
                            <td style="vertical-align: top; font-size: 0.88rem;">
                                <a href="mailto:{{ $customer->email }}" style="color: var(--primary-blue); text-decoration: none; display: block; margin-bottom: 4px;">
                                    <i class="fa-solid fa-envelope" style="margin-right: 4px; font-size: 0.8rem;"></i>{{ $customer->email }}
                                </a>
                                @if($customer->phone)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" style="color: #25d366; text-decoration: none; font-weight: 600;">
                                        <i class="fa-brands fa-whatsapp" style="margin-right: 4px; font-size: 0.9rem;"></i>{{ $customer->phone }}
                                    </a>
                                @else
                                    <span style="color: var(--text-muted); font-style: italic;">Tidak ada nomor</span>
                                @endif
                            </td>
                            <td style="vertical-align: top; color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5;">
                                {{ $customer->address ?? '-' }}
                            </td>
                            <td style="text-align: right; vertical-align: top; font-weight: 700; color: var(--text-main); font-size: 0.95rem;">
                                <span style="display: block;">Rp {{ number_format($totalSpend, 0, ',', '.') }}</span>
                                <span style="font-size: 0.78rem; color: var(--text-muted); font-weight: normal;">{{ $customer->orders_count }} Transaksi</span>
                            </td>
                            <td style="vertical-align: top;">
                                <details style="cursor: pointer; font-size: 0.88rem; color: var(--text-main);">
                                    <summary style="color: var(--primary-blue); font-weight: 600; outline: none; margin-bottom: 6px; user-select: none;">
                                        Lihat Riwayat ({{ $customer->orders->count() }})
                                    </summary>
                                    @if($customer->orders->isEmpty())
                                        <div style="background-color: var(--bg-primary); padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); color: var(--text-muted); margin-top: 8px; cursor: default;">
                                            Belum ada riwayat transaksi.
                                        </div>
                                    @else
                                        <div style="background-color: var(--bg-primary); padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); margin-top: 8px; cursor: default; overflow-x: auto;">
                                            <table class="table" style="background: transparent; margin: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="font-size: 0.72rem; padding: 6px 8px;">Invoice</th>
                                                        <th style="font-size: 0.72rem; padding: 6px 8px;">Tanggal</th>
                                                        <th style="font-size: 0.72rem; padding: 6px 8px; text-align: right;">Total Nilai</th>
                                                        <th style="font-size: 0.72rem; padding: 6px 8px; text-align: center;">Status</th>
                                                        <th style="font-size: 0.72rem; padding: 6px 8px; text-align: center;">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($customer->orders as $order)
                                                        <tr>
                                                            <td style="font-size: 0.78rem; padding: 8px; font-family: monospace; font-weight: 700; color: var(--primary-blue);">{{ $order->order_number }}</td>
                                                            <td style="font-size: 0.78rem; padding: 8px; color: var(--text-secondary);">{{ $order->created_at->format('d/m/Y') }}</td>
                                                            <td style="font-size: 0.78rem; padding: 8px; text-align: right; font-weight: 700; color: var(--text-main);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                                            <td style="font-size: 0.78rem; padding: 8px; text-align: center;">
                                                                <span class="status-badge status-{{ $order->status }}" style="font-size: 0.65rem; padding: 2px 8px; font-weight: 700;">
                                                                    {{ $order->status == 'pending' ? 'Belum Bayar' : ucfirst($order->status) }}
                                                                </span>
                                                            </td>
                                                            <td style="font-size: 0.78rem; padding: 8px; text-align: center;">
                                                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm" style="font-size: 0.7rem; height: auto; padding: 4px 8px;" target="_blank">
                                                                    Detail
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </details>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
