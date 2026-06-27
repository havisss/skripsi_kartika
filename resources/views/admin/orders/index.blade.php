@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
<div style="margin-bottom: 24px;">
    <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-main);">Kelola Pesanan</h3>
    <p style="font-size: 0.88rem; color: var(--text-muted);">Pantau pembayaran, ubah status pengiriman, dan input resi logistik</p>
</div>

@if($orders->isEmpty())
    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 80px 24px; text-align: center;">
        <svg style="width: 72px; height: 72px; color: #cbd5e1; margin-bottom: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
        </svg>
        <h3 style="font-size: 1.1rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Belum Ada Pesanan Masuk</h3>
        <p style="font-size: 0.88rem; color: #94a3b8; max-width: 340px; margin: 0 auto;">Semua pesanan baru dari pelanggan Anda akan ditampilkan secara otomatis di sini.</p>
    </div>
@else
    <div class="card">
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
                                        <span style="font-weight: 600; color: var(--primary-blue);">{{ $order->order_number }}</span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: #0f172a; display: block;">{{ $order->user->name }}</span>
                                        <span style="font-size: 0.75rem; color: #64748b;">{{ $order->user->email }}</span>
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td style="text-align: right; font-weight: 600;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td style="text-align: center;">
                                        <span class="status-badge status-{{ $order->status }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: flex; gap: 6px; align-items: center; justify-content: center;">
                                            @csrf
                                            <select name="status" class="form-control" style="padding: 6px; font-size: 0.82rem; height: 32px; min-width: 110px;" onchange="toggleResi(this, {{ $order->id }})">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                                <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>Dikirim</option>
                                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                            </select>
                                            
                                            <!-- Shipping resi code input -->
                                            <div id="resi-box-{{ $order->id }}" style="display: {{ $order->status == 'shipping' ? 'block' : 'none' }};">
                                                <input type="text" name="shipping_code" id="resi-input-{{ $order->id }}" placeholder="Nomor Resi" value="{{ $order->shipping_code }}" class="form-control" style="padding: 6px; font-size: 0.82rem; width: 120px; height: 32px;">
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline btn-sm">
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
