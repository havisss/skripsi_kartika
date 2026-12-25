@extends('layouts.admin')

@section('title', 'Pelanggan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pelanggan</h1>
        <p class="page-subtitle">Daftar akun pelanggan terdaftar beserta total pengadaan dan riwayat transaksi.</p>
    </div>
    <div class="page-header-actions">
        <span class="period-meta">{{ $customers->count() }} pelanggan</span>
    </div>
</div>

<section class="panel panel-tight">
    @if($customers->isEmpty())
        <div class="empty-state">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
            <p class="empty-state-title">Belum ada pelanggan</p>
            <p class="empty-state-desc">Akun pelanggan yang mendaftar akan ditampilkan di sini.</p>
        </div>
    @else
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th class="col-right">Total pengadaan</th>
                        <th>Riwayat transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                        @php
                            $totalSpend = $customer->orders->where('status', '!=', 'cancelled')->sum('total_price');
                        @endphp
                        <tr>
                            <td class="cell-top">
                                <span class="cell-primary">{{ $customer->name }}</span>
                                <span class="cell-sub mono">Gabung {{ $customer->created_at->format('d/m/Y') }}</span>
                            </td>
                            <td class="cell-top">
                                <a href="mailto:{{ $customer->email }}" style="display: block;">{{ $customer->email }}</a>
                                @if($customer->phone)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" rel="noopener noreferrer" class="cell-sub mono">{{ $customer->phone }}</a>
                                @else
                                    <span class="cell-sub">Belum ada nomor</span>
                                @endif
                            </td>
                            <td class="cell-top" style="max-width: 240px;">{{ $customer->address ?? '—' }}</td>
                            <td class="col-right cell-top">
                                <span class="cell-price">Rp {{ number_format($totalSpend, 0, ',', '.') }}</span>
                                <span class="cell-sub mono">{{ $customer->orders_count }} transaksi</span>
                            </td>
                            <td class="cell-top">
                                <details class="row-details">
                                    <summary>Riwayat ({{ $customer->orders->count() }})</summary>
                                    @if($customer->orders->isEmpty())
                                        <div class="row-details-box">Belum ada transaksi.</div>
                                    @else
                                        <div class="row-details-box" style="padding: 8px 10px;">
                                            <table class="nested-table">
                                                <thead>
                                                    <tr>
                                                        <th>Invoice</th>
                                                        <th>Tanggal</th>
                                                        <th class="col-right">Total</th>
                                                        <th>Status</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($customer->orders as $order)
                                                        <tr>
                                                            <td class="mono">{{ $order->order_number }}</td>
                                                            <td class="mono">{{ $order->created_at->format('d/m/Y') }}</td>
                                                            <td class="col-right mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                                            <td>
                                                                <span class="status-pill status-{{ $order->status }}">
                                                                    <span class="status-dot" aria-hidden="true"></span>
                                                                    <span>{{ $order->status === 'pending' ? 'Belum bayar' : ucfirst($order->status) }}</span>
                                                                </span>
                                                            </td>
                                                            <td class="col-right">
                                                                <a href="{{ route('orders.show', $order->id) }}" target="_blank" rel="noopener noreferrer">Detail</a>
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
</section>
@endsection
