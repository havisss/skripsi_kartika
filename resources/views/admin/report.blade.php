@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('extra-styles')
<style>
    .report-filter-bar {
        background-color: #ffffff;
        padding: 16px 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
    }
    .report-filter-bar .form-group {
        margin-bottom: 0 !important;
    }
    .report-document-sheet {
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -1px rgba(0, 0, 0, 0.04) !important;
        padding: 40px 48px !important;
        border-radius: 12px !important;
        margin-top: 24px;
    }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-main);">Laporan Penjualan</h3>
        <p style="font-size: 0.88rem; color: var(--text-muted);">Pantau dan cetak laporan omset penjualan CV Budi Luhur</p>
    </div>
    
    <button onclick="window.print()" class="btn btn-outline">
        <i class="fa-solid fa-print"></i> Cetak Laporan
    </button>
</div>

        <!-- Filter Options (Hidden when printing) -->
        <div class="report-filter-bar">
            <form action="{{ route('admin.report') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 16px; width: 100%; align-items: flex-end;">
                
                <!-- Filter Type -->
                <div class="form-group" style="min-width: 150px;">
                    <label for="filter_type" class="form-label">Tipe Filter</label>
                    <select name="filter_type" id="filter_type" class="form-control">
                        <option value="day" {{ $filterType == 'day' ? 'selected' : '' }}>Harian</option>
                        <option value="month" {{ $filterType == 'month' ? 'selected' : '' }}>Bulanan</option>
                        <option value="year" {{ $filterType == 'year' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </div>

                <!-- Day Selector -->
                <div class="form-group" id="day-selector" style="display: {{ $filterType == 'day' ? 'block' : 'none' }}; min-width: 180px;">
                    <label for="date" class="form-label">Pilih Tanggal</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ $date }}">
                </div>

                <!-- Month Selector -->
                <div class="form-group" id="month-selector" style="display: {{ $filterType == 'month' ? 'block' : 'none' }}; min-width: 150px;">
                    <label for="month" class="form-label">Pilih Bulan</label>
                    <select name="month" id="month" class="form-control">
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
                    <input type="number" name="year" id="year" class="form-control" value="{{ $year }}" min="2000" max="2099">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">
                    Filter Laporan
                </button>
            </form>
        </div>

        <!-- Printable Report Layout -->
        <div class="card report-document-sheet">
            <!-- Header for printed copy (Visible in printing) -->
            <div style="text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 20px;">
                <h2 style="font-size: 1.8rem; font-weight: 800; color: #000; text-transform: uppercase;">CV BUDI LUHUR ABADI</h2>
                <p style="font-size: 0.9rem; margin-top: 4px;">General Trading & Jasa CCTV, Fotokopi | Telp: 081234567890</p>
                <p style="font-size: 0.85rem; color: #555; margin-top: 2px;">Jl. Budi Luhur No. 12, Surabaya</p>
                <h3 style="margin-top: 20px; font-weight: 700; color: var(--primary-blue);">{{ $reportTitle }}</h3>
            </div>

            <!-- Financial summary counters -->
            <div style="display: flex; justify-content: space-between; margin-bottom: 24px; font-size: 0.95rem; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 20px;">
                <div>
                    <span style="color: #64748b;">Total Transaksi:</span> <span style="font-weight: 700; color: #0f172a;">{{ $orders->count() }} pesanan</span>
                </div>
                <div>
                    <span style="color: #64748b;">Total Omset:</span> <span style="font-weight: 800; color: var(--primary-blue);">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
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
                                    <td><span style="font-weight: 600; color: var(--primary-blue);">{{ $order->order_number }}</span></td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>
                                        <ul style="padding-left: 16px; margin: 0; font-size: 0.85rem; color: #475569;">
                                            @foreach($order->items as $item)
                                                <li>{{ $item->product->name }} ({{ $item->quantity }}x)</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0f172a;">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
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
