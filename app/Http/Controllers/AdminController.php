<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::whereIn('status', ['paid', 'shipping', 'completed'])->sum('total_price');
        $pendingOrders = Order::where('status', 'pending')->count();
        
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // Get monthly revenue for current year
        $monthlyRevenue = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyRevenue[] = (int) Order::whereIn('status', ['paid', 'shipping', 'completed'])
                ->whereYear('created_at', date('Y'))
                ->whereMonth('created_at', sprintf('%02d', $m))
                ->sum('total_price');
        }

        // Get top selling products based on total items sold
        $topProducts = Product::with('category')
            ->withCount(['orderItems as total_sold' => function ($query) {
                $query->select(\DB::raw('COALESCE(SUM(quantity), 0)'));
            }])
            ->orderBy('total_sold', 'desc')
            ->take(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalOrders', 'totalRevenue', 'pendingOrders', 'recentOrders',
            'monthlyRevenue', 'topProducts'
        ));
    }

    // --- Product CRUD ---
    public function products()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'type' => 'required|in:barang,jasa,paket',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'type.required' => 'Tipe produk wajib dipilih.',
            'image.image' => 'File harus berupa gambar.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->type === 'jasa' ? null : $request->stock,
            'type' => $request->type,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'type' => 'required|in:barang,jasa,paket',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->type === 'jasa' ? null : $request->stock,
            'type' => $request->type,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus.');
    }

    // --- Order Management ---
    public function orders()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,paid,shipping,completed,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // Perform stock reduction if status transitions to confirmed (paid/shipping/completed)
        $confirmedStatuses = ['paid', 'shipping', 'completed'];

        if (!in_array($oldStatus, $confirmedStatuses) && in_array($newStatus, $confirmedStatuses)) {
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($product->type != 'jasa' && !is_null($product->stock)) {
                    $product->stock = max(0, $product->stock - $item->quantity);
                    $product->save();
                }
            }
            if (is_null($order->payment_method)) {
                $order->payment_method = 'Konfirmasi Manual Admin';
            }
        }
        // Restore stock if it transitions back to pending/cancelled from a confirmed status
        elseif (in_array($oldStatus, $confirmedStatuses) && !in_array($newStatus, $confirmedStatuses)) {
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($product->type != 'jasa' && !is_null($product->stock)) {
                    $product->stock += $item->quantity;
                    $product->save();
                }
            }
        }

        // Save status
        $order->status = $newStatus;
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // --- Sales Report ---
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

        return view('admin.report', compact('orders', 'totalSales', 'reportTitle', 'filterType', 'date', 'month', 'year'));
    }

    // --- Contact Messages ---
    public function contacts()
    {
        $messages = Contact::latest()->get();
        return view('admin.contacts.index', compact('messages'));
    }

    public function deleteContact($id)
    {
        $message = Contact::findOrFail($id);
        $message->delete();
        return redirect()->route('admin.contacts')->with('success', 'Pesan berhasil dihapus.');
    }

    // --- Customer Directory ---
    public function customers()
    {
        $customers = User::where('role', 'customer')
            ->with(['orders' => function($query) {
                $query->latest();
            }])
            ->withCount(['orders' => function($query) {
                $query->where('status', '!=', 'cancelled');
            }])
            ->latest()
            ->get();

        return view('admin.customers.index', compact('customers'));
    }
}
