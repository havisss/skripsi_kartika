@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="page-header no-print">
    <div>
        <h1 class="page-title">Laporan penjualan</h1>
        <p class="page-subtitle">Filter dan cetak rekapitulasi omset penjualan CV Budi Luhur Abadi.</p>
    </div>
    <div class="page-header-actions">
        <button type="button" onclick="window.print()" class="btn btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            <span>Cetak laporan</span>
        </button>
    </div>
</div>

<section class="panel no-print">
    <form action="{{ route('admin.report') }}" method="GET" class="filter-bar">
        <div class="filter-field">
            <label for="filter_type" class="form-label">Periode</label>
            <select name="filter_type" id="filter_type" class="form-control">
                <option value="day" {{ $filterType === 'day' ? 'selected' : '' }}>Harian</option>
                <option value="month" {{ $filterType === 'month' ? 'selected' : '' }}>Bulanan</option>
                <option value="year" {{ $filterType === 'year' ? 'selected' : '' }}>Tahunan</option>
            </select>
        </div>

        <div class="filter-field" id="day-selector" style="display: {{ $filterType === 'day' ? 'flex' : 'none' }};">
            <label for="date" class="form-label">Tanggal</label>
            <input type="date" name="date" id="date" class="form-control mono" value="{{ $date }}">
        </div>

        <div class="filter-field" id="month-selector" style="display: {{ $filterType === 'month' ? 'flex' : 'none' }};">
            <label for="month" class="form-label">Bulan</label>
            <select name="month" id="month" class="form-control">
                @for($m = 1; $m <= 12; $m++)
                    @php $val = sprintf('%02d', $m); @endphp
                    <option value="{{ $val }}" {{ $month == $val ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="filter-field" id="year-selector" style="display: {{ $filterType === 'month' || $filterType === 'year' ? 'flex' : 'none' }}; min-width: 112px;">
            <label for="year" class="form-label">Tahun</label>
            <input type="number" name="year" id="year" class="form-control mono" value="{{ $year }}" min="2000" max="2099">
        </div>

        <button type="submit" class="btn btn-primary">Terapkan filter</button>
    </form>
</section>

<section class="report-sheet">
    <div class="report-letterhead">
        <h2>CV Budi Luhur Abadi</h2>
        <p>Pengadaan &amp; Instalasi CCTV, Mesin Fotokopi, Jaringan · Telp. 081239334764</p>
        <div class="report-letterhead-title">{{ $reportTitle }}</div>
    </div>

    <div class="report-summary-grid">
        <div class="stat-card">
            <span class="stat-label">Total transaksi</span>
            <div class="stat-value">{{ number_format($orders->count(), 0, ',', '.') }}</div>
            <span class="stat-meta">Pesanan pada periode terpilih</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">Total omset</span>
            <div class="stat-value stat-value-accent">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            <span class="stat-meta">Akumulasi nilai penjualan</span>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <p class="empty-state-title">Tidak ada transaksi pada periode ini</p>
            <p class="empty-state-desc">Ubah pilihan tanggal, bulan, atau tahun untuk melihat data lain.</p>
        </div>
    @else
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Item terjual</th>
                        <th class="col-right">Total bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="cell-invoice cell-top">{{ $order->order_number }}</td>
                            <td class="cell-date cell-top">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="cell-primary cell-top">{{ $order->user->name }}</td>
                            <td class="cell-top">
                                <ul class="sold-items">
                                    @foreach($order->items as $item)
                                        <li>
                                            {{ $item->product->name }}
                                            <span class="sold-qty">× {{ $item->quantity }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="col-right cell-price cell-top">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection

@section('extra-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterType = document.getElementById('filter_type');
        const daySelector = document.getElementById('day-selector');
        const monthSelector = document.getElementById('month-selector');
        const yearSelector = document.getElementById('year-selector');

        function toggleSelectors() {
            const val = filterType.value;
            daySelector.style.display = val === 'day' ? 'flex' : 'none';
            monthSelector.style.display = val === 'month' ? 'flex' : 'none';
            yearSelector.style.display = (val === 'month' || val === 'year') ? 'flex' : 'none';
        }

        filterType.addEventListener('change', toggleSelectors);
        toggleSelectors();
    });
</script>
@endsection
