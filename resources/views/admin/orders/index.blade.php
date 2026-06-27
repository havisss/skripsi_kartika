@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="admin-layout">
    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar">
        <h3 style="font-weight: 800; margin-bottom: 20px; color: var(--primary); padding-left: 16px;">Navigasi Admin</h3>
        <ul class="admin-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="admin-menu-link">
                    📊 Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}" class="admin-menu-link">
                    📦 Kelola Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders') }}" class="admin-menu-link active">
                    📝 Kelola Pesanan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.report') }}" class="admin-menu-link">
                    📈 Laporan Penjualan
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <main style="padding: 0;">
        <div style="margin-bottom: 32px;">
            <h1 class="section-title">Kelola Pesanan</h1>
            <p class="section-subtitle">Pantau pembayaran, ubah status pengiriman, dan input resi logistik</p>
        </div>

        <div class="card">
            @if($orders->isEmpty())
                <p style="color: var(--gray-400); text-align: center; padding: 24px;">Belum ada pesanan masuk.</p>
            @else
                <div class="table-container" style="box-shadow: none; border: none; margin-bottom: 0; overflow-x: auto;">
                    <table class="table" style="min-width: 900px;">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th style="text-align: right;">Total</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center; width: 320px;">Pembaruan Status</th>
                                <th style="text-align: center;">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <strong style="color: var(--primary);">{{ $order->order_number }}</strong>
                                    </td>
                                    <td>
                                        <strong>{{ $order->user->name }}</strong>
                                        <div style="font-size: 0.75rem; color: var(--gray-400);">{{ $order->user->email }}</div>
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td style="text-align: right; font-weight: 600;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td style="text-align: center;">
                                        <span class="status-badge status-{{ $order->status }}" style="font-size: 0.7rem; padding: 2px 8px;">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: flex; gap: 6px; align-items: center; justify-content: center;">
                                            @csrf
                                            <select name="status" class="form-control" style="padding: 6px; font-size: 0.85rem;" onchange="toggleResi(this, {{ $order->id }})">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                                <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>Dikirim</option>
                                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                            </select>
                                            
                                            <!-- Shipping resi code input -->
                                            <div id="resi-box-{{ $order->id }}" style="display: {{ $order->status == 'shipping' ? 'block' : 'none' }};">
                                                <input type="text" name="shipping_code" id="resi-input-{{ $order->id }}" placeholder="Nomor Resi" value="{{ $order->shipping_code }}" class="form-control" style="padding: 6px; font-size: 0.85rem; width: 120px;">
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary btn-sm" style="padding: 6px 10px;">Update</button>
                                        </form>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm" style="padding: 4px 8px; font-size: 0.75rem;">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>
</div>

<!-- JavaScript to show/hide Resi Input box conditionally -->
<script>
    function toggleResi(selectElem, orderId) {
        const resiBox = document.getElementById('resi-box-' + orderId);
        const resiInput = document.getElementById('resi-input-' + orderId);
        if (selectElem.value === 'shipping') {
            resiBox.style.display = 'block';
            resiInput.setAttribute('required', 'required');
        } else {
            resiBox.style.display = 'none';
            resiInput.removeAttribute('required');
        }
    }
</script>
@endsection
