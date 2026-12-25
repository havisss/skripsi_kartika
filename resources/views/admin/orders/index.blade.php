@extends('layouts.admin')

@section('title', 'Pesanan & Invoice')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pesanan &amp; invoice</h1>
        <p class="page-subtitle">Verifikasi bukti transfer dan perbarui status pengiriman pesanan.</p>
    </div>
    <div class="page-header-actions">
        <span class="period-meta">{{ $orders->count() }} pesanan</span>
    </div>
</div>

<section class="panel panel-tight">
    @if($orders->isEmpty())
        <div class="empty-state">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
            <p class="empty-state-title">Belum ada pesanan masuk</p>
            <p class="empty-state-desc">Pesanan baru dari pelanggan akan ditampilkan otomatis di sini.</p>
        </div>
    @else
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. invoice</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th class="col-right">Total</th>
                        <th>Status</th>
                        <th>Perbarui status &amp; bukti</th>
                        <th class="col-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr id="order-{{ $order->id }}">
                            <td class="cell-invoice">{{ $order->order_number }}</td>
                            <td>
                                <span class="cell-primary">{{ $order->user->name }}</span>
                                <span class="cell-sub">{{ $order->user->email }}</span>
                            </td>
                            <td class="cell-date">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="col-right cell-price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($order->status === 'pending' && $order->payment_proof)
                                    <span class="status-pill status-verify">
                                        <span class="status-dot" aria-hidden="true"></span>
                                        <span>Perlu verifikasi</span>
                                    </span>
                                @else
                                    <span class="status-pill status-{{ $order->status }}">
                                        <span class="status-dot" aria-hidden="true"></span>
                                        <span>{{ $order->status === 'pending' ? 'Belum bayar' : ucfirst($order->status) }}</span>
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="status-stack">
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="status-form">
                                        @csrf
                                        <select name="status" class="form-control form-control-sm" aria-label="Status pesanan {{ $order->order_number }}">
                                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Belum bayar</option>
                                            <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Lunas</option>
                                            <option value="shipping" {{ $order->status === 'shipping' ? 'selected' : '' }}>Dikirim</option>
                                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                    </form>

                                    @if($order->payment_proof)
                                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="proof-link">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                            <span>Lihat bukti transfer</span>
                                        </a>
                                    @elseif($order->status === 'pending')
                                        <span class="cell-sub">Belum mengunggah bukti</span>
                                    @endif
                                </div>
                            </td>
                            <td class="col-center">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
