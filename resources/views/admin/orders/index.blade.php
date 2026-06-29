@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('extra-styles')
<style>
    .orders-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
    }
    
    .table-container {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        margin-top: 8px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background-color: #f8fafc;
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }

    .table td {
        padding: 16px;
        font-size: 0.88rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: var(--text-main);
    }

    .table tbody tr {
        transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f8fafc !important;
    }

    .client-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        color: #4338ca;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.82rem;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-align: center;
    }

    /* Custom inline form for status updates */
    .status-update-form {
        display: flex;
        gap: 8px;
        align-items: center;
        justify-content: center;
    }

    .status-select {
        height: 34px;
        padding: 6px 12px;
        font-size: 0.82rem;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        font-family: var(--font-sans);
        color: var(--text-main);
        outline: none;
        transition: border-color 0.2s ease;
        min-width: 120px;
    }

    .status-select:focus {
        border-color: var(--primary-blue);
    }

    .resi-input {
        height: 34px;
        padding: 6px 12px;
        font-size: 0.82rem;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        font-family: var(--font-sans);
        color: var(--text-main);
        outline: none;
        transition: border-color 0.2s ease;
        width: 130px;
    }

    .resi-input:focus {
        border-color: var(--primary-blue);
    }

    .btn-update {
        height: 34px;
        padding: 0 14px;
        font-size: 0.78rem;
        font-weight: 700;
        border-radius: 8px;
        background-color: var(--primary-blue);
        color: #ffffff;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .btn-update:hover {
        background-color: var(--primary-blue-hover);
    }

    .btn-detail {
        height: 32px;
        padding: 0 14px;
        font-size: 0.78rem;
        font-weight: 700;
        border-radius: 8px;
        background-color: transparent;
        color: var(--primary-blue);
        border: 1px solid rgba(91, 96, 229, 0.2);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .btn-detail:hover {
        background-color: rgba(91, 96, 229, 0.05);
        border-color: var(--primary-blue);
        transform: translateY(-1px);
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 32px;">
    <h3 style="font-size: 1.45rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; margin-bottom: 4px;">Kelola Pesanan & Invoice</h3>
    <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0;">Pantau pembayaran, ubah status pengiriman, dan input resi logistik</p>
</div>

@if($orders->isEmpty())
    <div class="orders-card" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 80px 24px; text-align: center;">
        <i class="fa-solid fa-receipt" style="font-size: 3.5rem; color: #cbd5e1; margin-bottom: 20px;"></i>
        <h3 style="font-size: 1.1rem; font-weight: 700; color: #475569; margin-bottom: 6px;">Belum Ada Pesanan Masuk</h3>
        <p style="font-size: 0.88rem; color: #94a3b8; max-width: 340px; margin: 0 auto;">Semua pesanan baru dari pelanggan Anda akan ditampilkan secara otomatis di sini.</p>
    </div>
@else
    <div class="orders-card">
        <div class="table-container" style="overflow-x: auto;">
            <table class="table" style="min-width: 950px;">
                <thead>
                    <tr>
                        <th style="width: 140px;">Invoice</th>
                        <th>Pelanggan</th>
                        <th style="width: 160px;">Tanggal</th>
                        <th style="text-align: right; width: 140px;">Total</th>
                        <th style="text-align: center; width: 120px;">Status</th>
                        <th style="text-align: center; width: 340px;">Pembalasan & Update Status</th>
                        <th style="text-align: center; width: 90px;">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        @php
                            $initials = '';
                            $parts = explode(' ', $order->user->name);
                            $initials .= strtoupper(substr($parts[0], 0, 1));
                            if (count($parts) > 1) {
                                $initials .= strtoupper(substr($parts[1], 0, 1));
                            }
                        @endphp
                        <tr>
                            <td>
                                <span style="font-weight: 700; color: var(--primary-blue); font-family: monospace; font-size: 0.88rem;">{{ $order->order_number }}</span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div class="client-avatar">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <span style="font-weight: 700; color: #0f172a; display: block; font-size: 0.9rem;">{{ $order->user->name }}</span>
                                        <span style="font-size: 0.75rem; color: #64748b;">{{ $order->user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td style="color: #475569; font-size: 0.85rem;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td style="text-align: right; font-weight: 800; color: #0f172a;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td style="text-align: center;">
                                <span class="status-badge status-{{ $order->status }}" style="font-size: 0.72rem; padding: 4px 10px;">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="status-update-form">
                                    @csrf
                                    <select name="status" class="status-select" onchange="toggleResi(this, {{ $order->id }})">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                        <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                    
                                    <!-- Shipping resi code input -->
                                    <div id="resi-box-{{ $order->id }}" style="display: {{ $order->status == 'shipping' ? 'block' : 'none' }};">
                                        <input type="text" name="shipping_code" id="resi-input-{{ $order->id }}" placeholder="Nomor Resi" value="{{ $order->shipping_code }}" class="resi-input">
                                    </div>
                                    
                                    <button type="submit" class="btn-update">Update</button>
                                </form>
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn-detail">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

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
