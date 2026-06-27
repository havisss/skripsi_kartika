@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="admin-layout">
    <!-- Sidebar Navigation (Hidden when printing) -->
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
                <a href="{{ route('admin.orders') }}" class="admin-menu-link">
                    📝 Kelola Pesanan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.report') }}" class="admin-menu-link active">
                    📈 Laporan Penjualan
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <main style="padding: 0;">
        <!-- Header (Hidden when printing) -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h1 class="section-title">Rekapitulasi Laporan Penjualan</h1>
                <p class="section-subtitle">Pantau dan cetak laporan omset penjualan CV Budi Luhur</p>
            </div>
            
            <button onclick="window.print()" class="btn btn-accent">
                🖨️ Cetak Laporan
            </button>
        </div>

        <!-- Filter Options (Hidden when printing) -->
        <div class="report-filter-bar">
            <form action="{{ route('admin.report') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 16px; width: 100%; align-items: flex-end;">
                
                <!-- Filter Type -->
                <div class="form-group" style="min-width: 150px;">
                    <label for="filter_type" class="form-label">Tipe Filter</label>
                    <select name="filter_type" id="filter_type" class="form-control" style="padding: 8px 12px;">
                        <option value="day" {{ $filterType == 'day' ? 'selected' : '' }}>Harian</option>
                        <option value="month" {{ $filterType == 'month' ? 'selected' : '' }}>Bulanan</option>
                        <option value="year" {{ $filterType == 'year' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </div>

                <!-- Day Selector -->
                <div class="form-group" id="day-selector" style="display: {{ $filterType == 'day' ? 'block' : 'none' }}; min-width: 180px;">
                    <label for="date" class="form-label">Pilih Tanggal</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ $date }}" style="padding: 8px 12px;">
                </div>

                <!-- Month Selector -->
                <div class="form-group" id="month-selector" style="display: {{ $filterType == 'month' ? 'block' : 'none' }}; min-width: 150px;">
                    <label for="month" class="form-label">Pilih Bulan</label>
                    <select name="month" id="month" class="form-control" style="padding: 8px 12px;">
                        @for($m = 1; $m <= 12; $m++)
                            @php $val = sprintf('%02d', $m); @endphp
                            <option value="{{ $val }}" {{ $month == $val ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Year Selector -->
                <div class="form-group" id="year-selector" style="display: {{ $filterType == 'month' || $filterType == 'year' ? 'block' : 'none' }}; min-width: 120px;">
                    <label for="year" class="form-label">Tahun</label>
                    <input type="number" name="year" id="year" class="form-control" value="{{ $year }}" min="2000" max="2099" style="padding: 8px 12px;">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                    Filter Laporan
                </button>
            </form>
        </div>

        <!-- Printable Report Layout -->
        <div class="card">
            <!-- Header for printed copy (Visible in printing) -->
            <div style="text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 20px;">
                <h2 style="font-size: 1.8rem; font-weight: 800; color: #000; text-transform: uppercase;">CV BUDI LUHUR ABADI</h2>
                <p style="font-size: 0.9rem; margin-top: 4px;">General Trading & Jasa CCTV, Fotokopi | Telp: 081234567890</p>
                <p style="font-size: 0.85rem; color: #555; margin-top: 2px;">Jl. Budi Luhur No. 12, Surabaya</p>
                <h3 style="margin-top: 20px; font-weight: 700; color: var(--primary);">{{ $reportTitle }}</h3>
            </div>

            <!-- Financial summary counters -->
            <div style="display: flex; justify-content: space-between; margin-bottom: 24px; font-size: 1rem; border: 1.5px solid var(--gray-200); border-radius: var(--radius-sm); padding: 16px 24px;">
                <div>
                    <strong>Total Transaksi Sukses:</strong> {{ $orders->count() }} pesanan
                </div>
                <div>
                    <strong>Total Penjualan Kotor (Omset):</strong> <span style="font-weight: 800; color: var(--accent);">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Report Table -->
            @if($orders->isEmpty())
                <p style="color: var(--gray-400); text-align: center; padding: 48px;">Tidak ada transaksi terekam pada periode ini.</p>
            @else
                <div class="table-container" style="box-shadow: none; border: none; margin-bottom: 0;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 140px;">Nomor Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Item Terjual</th>
                                <th style="text-align: right; width: 180px;">Total Bayar (Inc. Ongkir)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td><strong style="color: var(--primary);">{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>
                                        <ul style="padding-left: 16px; margin: 0; font-size: 0.85rem; color: var(--gray-700);">
                                            @foreach($order->items as $item)
                                                <li>{{ $item->product->name }} ({{ $item->quantity }}x)</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: var(--dark);">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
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

<!-- Script to handle selector displays on filter type changes -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterType = document.getElementById('filter_type');
        const daySelector = document.getElementById('day-selector');
        const monthSelector = document.getElementById('month-selector');
        const yearSelector = document.getElementById('year-selector');

        function toggleSelectors() {
            const val = filterType.value;
            if (val === 'day') {
                daySelector.style.display = 'block';
                monthSelector.style.display = 'none';
                yearSelector.style.display = 'none';
            } else if (val === 'month') {
                daySelector.style.display = 'none';
                monthSelector.style.display = 'block';
                yearSelector.style.display = 'block';
            } else if (val === 'year') {
                daySelector.style.display = 'none';
                monthSelector.style.display = 'none';
                yearSelector.style.display = 'block';
            }
        }

        filterType.addEventListener('change', toggleSelectors);
        toggleSelectors(); // run on load
    });
</script>
@endsection
