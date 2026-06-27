<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class PimpinanController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::whereIn('status', ['paid', 'shipping', 'completed'])->sum('total_price');
        $pendingOrders = Order::where('status', 'pending')->count();
        
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('pimpinan.dashboard', compact(
            'totalProducts', 'totalOrders', 'totalRevenue', 'pendingOrders', 'recentOrders'
        ));
    }

    public function report(Request $request)
    {
        $filterType = $request->input('filter_type', 'month');
        $date = $request->input('date', date('Y-m-d'));
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $query = Order::with(['user', 'items.product'])
            ->whereIn('status', ['paid', 'shipping', 'completed']); // Only count paid/completed transactions

        if ($filterType === 'day') {
            $query->whereDate('created_at', $date);
            $reportTitle = 'Laporan Penjualan Harian - ' . date('d M Y', strtotime($date));
        } elseif ($filterType === 'year') {
            $query->whereYear('created_at', $year);
            $reportTitle = 'Laporan Penjualan Tahunan - Tahun ' . $year;
        } else { // default: month
            $query->whereMonth('created_at', $month)->whereYear('created_at', $year);
            $monthName = date('F', mktime(0, 0, 0, $month, 10));
            $reportTitle = 'Laporan Penjualan Bulanan - ' . $monthName . ' ' . $year;
        }

        $orders = $query->latest()->get();
        $totalSales = $orders->sum('total_price');

        return view('pimpinan.report', compact('orders', 'totalSales', 'reportTitle', 'filterType', 'date', 'month', 'year'));
    }
}
