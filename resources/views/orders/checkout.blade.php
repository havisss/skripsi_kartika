@extends('layouts.app')

@section('title', 'Checkout Pengajuan')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="margin-bottom: 40px;" class="reveal">
        <h1 class="section-title">Konfirmasi Pengajuan</h1>
        <p class="section-subtitle">Lengkapi detail instansi/perusahaan untuk finalisasi pengadaan IT</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
            <!-- Left: Shipping Details Form -->
            <div class="reveal-left">
                <div class="card" style="padding: 32px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                    <h3 style="font-family: var(--font-heading); font-size: 1.25rem; margin-bottom: 24px; color: var(--primary); padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                        Informasi Pemohon / Instansi
                    </h3>
                    
                    <div style="margin-bottom: 24px;">
                        <label for="name" class="form-label">Nama Perwakilan</label>
                        <input type="text" id="name" class="form-control" value="{{ $user->name }}" disabled style="background-color: var(--bg-main); color: var(--text-muted); cursor: not-allowed; height: 48px;">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label for="phone" class="form-label">Nomor Kontak (WhatsApp / HP)</label>
                        <div style="position: relative;">
                            <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </span>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" required style="padding-left: 44px; height: 48px;">
                        </div>
                    </div>

                    <!-- City Selection -->
                    <div style="margin-bottom: 24px;">
                        <label for="shipping_city" class="form-label">Area / Kota Instalasi</label>
                        <select name="shipping_city" id="shipping_city" class="form-control" required style="height: 48px; appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"%23475569\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"6 9 12 15 18 9\"></polyline></svg>'); background-repeat: no-repeat; background-position: right 16px center;">
                            <option value="" disabled selected>-- Pilih Lokasi --</option>
                            @foreach($cities as $cityName => $rate)
                                <option value="{{ $cityName }}" {{ old('shipping_city') == $cityName ? 'selected' : '' }}>
                                    {{ $cityName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="shipping_address" class="form-label">Alamat Lengkap (Gedung/Kantor)</label>
                        <textarea name="shipping_address" id="shipping_address" class="form-control" placeholder="Tuliskan nama gedung, lantai, jalan, nomor, RT/RW, dsb." required rows="4" style="resize: vertical;">{{ old('shipping_address', $user->address) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="reveal-right">
                <div class="card" style="padding: 32px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); position: sticky; top: 100px;">
                    <h3 style="font-family: var(--font-heading); font-size: 1.25rem; margin-bottom: 24px; color: var(--primary);">
                        Tinjauan Solusi
                    </h3>

                    @php $productTotal = 0; @endphp
                    <div style="max-height: 240px; overflow-y: auto; margin-bottom: 24px; border-bottom: 1px solid var(--border-light); padding-bottom: 16px;">
                        @foreach($cart as $item)
                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $productTotal += $subtotal;
                            @endphp
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px; font-size: 0.9rem;">
                                <div style="max-width: 65%;">
                                    <div style="font-weight: 700; color: var(--text-primary); margin-bottom: 4px; line-height: 1.4;">{{ $item['name'] }}</div>
                                    <div style="color: var(--text-muted); font-size: 0.8rem;">Qty: {{ $item['quantity'] }} &times; Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                                </div>
                                <div style="font-weight: 600; color: var(--text-secondary);">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="display:flex; justify-content:space-between; margin-bottom: 16px; color: var(--text-secondary);">
                        <span>Subtotal Perangkat/Jasa</span>
                        <span style="font-weight: 600;">Rp {{ number_format($productTotal, 0, ',', '.') }}</span>
                    </div>
                    
                    <div style="display:flex; justify-content:space-between; margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--border); color: var(--text-secondary);">
                        <span>Estimasi Mobilisasi / Logistik</span>
                        <span id="shipping-cost-display" style="font-weight: 600;">Rp 0</span>
                    </div>

                    <div style="display:flex; justify-content:space-between; margin-bottom: 32px;">
                        <span style="font-weight: 700; color: var(--primary); font-size: 1.1rem;">Total Pengajuan</span>
                        <span id="total-price-display" style="font-weight: 800; color: var(--secondary); font-size: 1.25rem;">
                            Rp {{ number_format($productTotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 1.05rem;">
                        Konfirmasi &amp; Ajukan Proposal
                    </button>
                    
                    <p style="text-align: center; margin-top: 16px; font-size: 0.8rem; color: var(--text-muted);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        Sistem aman terenkripsi.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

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
        
        if(citySelect.value) {
            updateTotals();
        }
    });
</script>
@endsection
