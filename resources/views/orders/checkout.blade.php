@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div style="margin-bottom: 32px;">
    <h1 class="section-title">Checkout Pesanan</h1>
    <p class="section-subtitle">Lengkapi alamat pengiriman dan konfirmasi pesanan Anda</p>
</div>

<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    
    <div class="checkout-layout">
        <!-- Left Column: Shipping Details Form -->
        <div class="card">
            <h3 style="font-weight: 800; border-bottom: 2px solid var(--gray-100); padding-bottom: 12px; margin-bottom: 20px; color: var(--primary);">
                Informasi Pengiriman
            </h3>
            
            <div class="form-group">
                <label for="name" class="form-label">Nama Penerima</label>
                <input type="text" id="name" class="form-control" value="{{ $user->name }}" disabled style="background-color: var(--gray-100);">
                <small style="color: var(--gray-400);">*Nama penerima disesuaikan dengan akun Anda.</small>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Nomor WhatsApp / HP Penerima</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" required>
            </div>

            <!-- City Selection (Simulated RajaOngkir) -->
            <div class="form-group">
                <label for="shipping_city" class="form-label">Kota Tujuan Pengiriman (Simulasi RajaOngkir)</label>
                <select name="shipping_city" id="shipping_city" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Kota Tujuan --</option>
                    @foreach($cities as $cityName => $rate)
                        <option value="{{ $cityName }}" {{ old('shipping_city') == $cityName ? 'selected' : '' }}>
                            {{ $cityName }} - Rp {{ number_format($rate, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                <small style="color: var(--gray-400);">*Tarif pengiriman otomatis terhitung berdasarkan kota yang dipilih.</small>
            </div>

            <div class="form-group">
                <label for="shipping_address" class="form-label">Alamat Lengkap Pengiriman</label>
                <textarea name="shipping_address" id="shipping_address" class="form-control" placeholder="Tuliskan jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required>{{ old('shipping_address', $user->address) }}</textarea>
            </div>
        </div>

        <!-- Right Column: Order Items Summary & Payment Info -->
        <div>
            <div class="cart-summary">
                <h3 style="font-weight: 800; border-bottom: 2px solid var(--gray-100); padding-bottom: 12px; margin-bottom: 20px; color: var(--primary);">
                    Tinjauan Pesanan
                </h3>

                <!-- Product items list summary -->
                @php $productTotal = 0; @endphp
                <div style="max-height: 200px; overflow-y: auto; margin-bottom: 20px; border-bottom: 1.5px dashed var(--gray-200); padding-bottom: 16px;">
                    @foreach($cart as $item)
                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $productTotal += $subtotal;
                        @endphp
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; font-size: 0.85rem;">
                            <div style="max-width: 70%;">
                                <div style="font-weight: 700; color: var(--dark);">{{ $item['name'] }}</div>
                                <div style="color: var(--gray-400);">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                            </div>
                            <div style="font-weight: 600; color: var(--gray-700);">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Price totals layout -->
                <div class="summary-row">
                    <span>Subtotal Produk</span>
                    <span style="font-weight: 600;">
                        Rp {{ number_format($productTotal, 0, ',', '.') }}
                    </span>
                </div>
                
                <div class="summary-row">
                    <span>Ongkos Kirim</span>
                    <span id="shipping-cost-display" style="font-weight: 600; color: var(--accent);">
                        Rp 0
                    </span>
                </div>

                <div class="summary-row total">
                    <span>Total Pembayaran</span>
                    <span id="total-price-display">
                        Rp {{ number_format($productTotal, 0, ',', '.') }}
                    </span>
                </div>

                <button type="submit" class="btn btn-accent" style="width: 100%; padding: 12px; font-size: 1rem; margin-top: 16px;">
                    Buat Pesanan & Bayar
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Interactive Javascript for RajaOngkir Simulation -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rates = @json($cities);
        const productTotal = {{ $productTotal }};
        const citySelect = document.getElementById('shipping_city');
        const shippingCostDisplay = document.getElementById('shipping-cost-display');
        const totalPriceDisplay = document.getElementById('total-price-display');

        function updateTotals() {
            const selectedCity = citySelect.value;
            const rate = rates[selectedCity] || 0;
            
            shippingCostDisplay.innerText = 'Rp ' + rate.toLocaleString('id-ID');
            totalPriceDisplay.innerText = 'Rp ' + (productTotal + rate).toLocaleString('id-ID');
        }

        citySelect.addEventListener('change', updateTotals);
        
        // Run once on load if default selection exists
        if(citySelect.value) {
            updateTotals();
        }
    });
</script>
@endsection
