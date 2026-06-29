@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('extra-styles')
<style>
    /* Filter Bar Card */
    .report-filter-bar {
        background-color: #ffffff;
        padding: 16px 20px;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        margin-bottom: 20px;
    }

    .filter-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
    }

    .filter-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
        min-width: 160px;
    }

    .filter-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-control {
        height: 38px;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        font-family: var(--font-sans);
        font-size: 0.88rem;
        color: var(--text-main);
        outline: none;
        transition: all 0.2s ease;
    }

    .filter-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(91, 96, 229, 0.15);
    }

    .btn-filter {
        height: 38px;
        padding: 0 24px;
        font-size: 0.88rem;
        font-weight: 700;
        border-radius: 8px;
        background-color: var(--primary-blue);
        color: #ffffff;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.2s ease;
    }

    .btn-filter:hover {
        background-color: var(--primary-blue-hover);
    }

    /* Document Print Sheet Card */
    .report-document-sheet {
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;
        padding: 28px 36px !important;
        border-radius: 24px !important;
        margin-top: 16px;
    }

    /* Printed Kop Surat header */
    .company-header {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 3px double #0f172a;
    }

    .company-header h2 {
        font-size: 1.8rem;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: -0.5px;
        margin-bottom: 4px;
    }

    .company-sub {
        font-size: 0.9rem;
        color: #475569;
        margin-top: 4px;
        font-weight: 500;
    }

    .company-addr {
        font-size: 0.82rem;
        color: #64748b;
        margin-top: 2px;
    }

    .report-title-text {
        margin-top: 16px;
        font-weight: 800;
        color: var(--primary-blue);
        font-size: 1.2rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Report Summary KPI Blocks */
    .summary-kpi-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .summary-kpi-card {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .summary-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .kpi-transaksi-icon {
        background-color: rgba(91, 96, 229, 0.1);
        color: #5b60e5;
    }

    .kpi-omset-icon {
        background-color: rgba(44, 203, 118, 0.1);
        color: #2ccb76;
    }

    .summary-kpi-info {
        display: flex;
        flex-direction: column;
    }

    .summary-kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .summary-kpi-value {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
    }

    /* Items sold list tag styling */
    .sold-items-list {
        padding-left: 0;
        margin: 0;
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sold-item-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        color: #334155;
        background-color: #f1f5f9;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 600;
    }

    /* Table density overrides for Report view */
    .table th {
        padding: 10px 12px !important;
        font-size: 0.74rem !important;
    }
    
    .table td {
        padding: 10px 12px !important;
        font-size: 0.84rem !important;
    }

    /* Print styling overrides */
    @media print {
        .report-filter-bar {
            display: none !important;
        }
        .report-document-sheet {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
            margin-top: 0 !important;
        }
        .summary-kpi-card {
            border: 1px solid #ccc !important;
            background-color: #fff !important;
        }
    }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h3 style="font-size: 1.45rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; margin-bottom: 4px;">Laporan Penjualan</h3>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0;">Pantau dan cetak laporan omset penjualan CV Budi Luhur</p>
    </div>
    
    <button onclick="window.print()" class="btn btn-outline" style="border-radius: 10px; height: 42px; display: inline-flex; align-items: center; gap: 8px; font-weight: 700;">
        <i class="fa-solid fa-print"></i> Cetak Laporan
    </button>
</div>

<!-- Filter Options (Hidden when printing) -->
<div class="report-filter-bar">
    <form action="{{ route('admin.report') }}" method="GET" class="filter-grid">
        <!-- Filter Type -->
        <div class="filter-form-group" style="max-width: 180px;">
            <label for="filter_type" class="filter-label">Tipe Filter</label>
            <select name="filter_type" id="filter_type" class="filter-control">
                <option value="day" {{ $filterType == 'day' ? 'selected' : '' }}>Harian</option>
                <option value="month" {{ $filterType == 'month' ? 'selected' : '' }}>Bulanan</option>
                <option value="year" {{ $filterType == 'year' ? 'selected' : '' }}>Tahunan</option>
            </select>
        </div>

        <!-- Day Selector -->
        <div class="filter-form-group" id="day-selector" style="display: {{ $filterType == 'day' ? 'flex' : 'none' }};">
            <label for="date" class="filter-label">Pilih Tanggal</label>
            <input type="date" name="date" id="date" class="filter-control" value="{{ $date }}">
        </div>

        <!-- Month Selector -->
        <div class="filter-form-group" id="month-selector" style="display: {{ $filterType == 'month' ? 'flex' : 'none' }};">
            <label for="month" class="filter-label">Pilih Bulan</label>
            <select name="month" id="month" class="filter-control">
                @for($m = 1; $m <= 12; $m++)
                    @php $val = sprintf('%02d', $m); @endphp
                    <option value="{{ $val }}" {{ $month == $val ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                    </option>
                @endfor
            </select>
        </div>

        <!-- Year Selector -->
        <div class="filter-form-group" id="year-selector" style="display: {{ $filterType == 'month' || $filterType == 'year' ? 'flex' : 'none' }}; max-width: 120px;">
            <label for="year" class="filter-label">Tahun</label>
            <input type="number" name="year" id="year" class="filter-control" value="{{ $year }}" min="2000" max="2099">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-filter">
            <i class="fa-solid fa-filter"></i> Filter Laporan
        </button>
    </form>
</div>

<!-- Printable Report Layout -->
<div class="card report-document-sheet">
    <!-- Header for printed copy (Visible in printing) -->
    <div class="company-header">
        <h2>CV BUDI LUHUR ABADI</h2>
        <p class="company-sub">General Trading & Jasa CCTV, Fotokopi | Telp: 081239334764</p>
        <p class="company-addr">Jl. Budi Luhur No. 12, Surabaya</p>
        <h3 class="report-title-text">{{ $reportTitle }}</h3>
    </div>

    <!-- Financial summary counters -->
    <div class="summary-kpi-container">
        <div class="summary-kpi-card">
            <div class="summary-kpi-icon kpi-transaksi-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="summary-kpi-info">
                <span class="summary-kpi-label">Total Transaksi</span>
                <span class="summary-kpi-value">{{ $orders->count() }} Pesanan</span>
            </div>
        </div>
        
        <div class="summary-kpi-card">
            <div class="summary-kpi-icon kpi-omset-icon">
                <i class="fa-solid fa-rupiah-sign"></i>
            </div>
            <div class="summary-kpi-info">
                <span class="summary-kpi-label">Total Omset</span>
                <span class="summary-kpi-value" style="color: #2ccb76;">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Report Table -->
    @if($orders->isEmpty())
        <div style="text-align: center; padding: 48px 24px; border: 1px solid #e2e8f0; border-radius: 12px;">
            <i class="fa-solid fa-ban" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 12px;"></i>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Tidak ada transaksi terekam pada periode ini.</p>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 140px;">No. Invoice</th>
                        <th style="width: 160px;">Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Item Terjual</th>
                        <th style="text-align: right; width: 180px;">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <span style="font-weight: 700; color: var(--primary-blue); font-family: monospace; font-size: 0.88rem;">{{ $order->order_number }}</span>
                            </td>
                            <td style="color: #475569; font-size: 0.85rem;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td style="font-weight: 700; color: #0f172a;">{{ $order->user->name }}</td>
                            <td>
                                <div class="sold-items-list">
                                    @foreach($order->items as $item)
                                        <div style="margin-bottom: 4px;">
                                            <span class="sold-item-pill">
                                                {{ $item->product->name }}
                                                <span style="color: var(--primary-blue);">&bull;</span>
                                                {{ $item->quantity }}x
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td style="text-align: right; font-weight: 800; color: #0f172a;">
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
                daySelector.style.display = 'flex';
                monthSelector.style.display = 'none';
                yearSelector.style.display = 'none';
            } else if (val === 'month') {
                daySelector.style.display = 'none';
                monthSelector.style.display = 'flex';
                yearSelector.style.display = 'flex';
            } else if (val === 'year') {
                daySelector.style.display = 'none';
                monthSelector.style.display = 'none';
                yearSelector.style.display = 'flex';
            }
        }

        filterType.addEventListener('change', toggleSelectors);
        toggleSelectors(); // run on load
    });
</script>
@endsection
