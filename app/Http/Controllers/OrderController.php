<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // List of simulated cities & shipping rates (Placeholder for RajaOngkir)
    private $shippingRates = [
        'Surabaya' => 15000,
        'Malang' => 10000,
        'Sidoarjo' => 12000,
        'Gresik' => 14000,
        'Jakarta' => 25000,
        'Bandung' => 22000,
        'Yogyakarta' => 18000,
        'Semarang' => 18000,
        'Denpasar' => 30000,
        'Makassar' => 45000,
        'Medan' => 50000,
        'Lainnya (Luar Kota)' => 35000
    ];

    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $user = Auth::user();
        $cities = $this->shippingRates;

        return view('orders.checkout', compact('cart', 'user', 'cities'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $request->validate([
            'phone' => 'required|string|max:15',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string',
        ], [
            'phone.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_city.required' => 'Kota tujuan pengiriman wajib diisi.',
        ]);

        // Calculate pricing
        $productTotal = 0;
        foreach ($cart as $item) {
            $productTotal += $item['price'] * $item['quantity'];
        }

        // Get shipping rate from simulated RajaOngkir cities
        $city = $request->shipping_city;
        $shippingCost = isset($this->shippingRates[$city]) ? $this->shippingRates[$city] : 35000;

        // Total price = products total + shipping cost
        $totalPrice = $productTotal + $shippingCost;

        // Generate Invoice Number: INV-YYYYMMDD-RAND
        $orderNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        // Create Order record
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => $orderNumber,
            'total_price' => $totalPrice,
            'shipping_cost' => $shippingCost,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $city,
            'status' => 'pending',
            'payment_method' => null,
            'payment_token' => 'sim_tok_' . Str::random(12),
            'shipping_code' => null,
        ]);

        // Create Order Items
        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Clear shopping cart
        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan Anda berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'user'])->findOrFail($id);

        // Access check: User must own the order OR be admin/pimpinan
        $user = Auth::user();
        if ($user->role === 'customer' && $order->user_id !== $user->id) {
            abort(403, 'Akses Ditolak');
        }

        return view('orders.show', compact('order'));
    }

    // Simulated payment via payment gateway (Midtrans sandbox simulation)
    public function pay($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        // Access check: only owner can pay
        if (Auth::id() !== $order->user_id) {
            abort(403, 'Akses Ditolak');
        }

        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order->id)->with('error', 'Pesanan ini sudah dibayar atau dibatalkan.');
        }

        // 1. Check stock availability again before processing payment
        foreach ($order->items as $item) {
            $product = $item->product;
            if ($product->type != 'jasa' && !is_null($product->stock)) {
                if ($product->stock < $item->quantity) {
                    return redirect()->route('orders.show', $order->id)->with('error', "Pembayaran gagal! Stok produk {$product->name} saat ini tidak mencukupi.");
                }
            }
        }

        // 2. Perform Stock Reduction automatically upon successful payment
        foreach ($order->items as $item) {
            $product = $item->product;
            if ($product->type != 'jasa' && !is_null($product->stock)) {
                $product->stock = $product->stock - $item->quantity;
                $product->save();
            }
        }

        // 3. Update order status to paid (Lunas)
        $order->status = 'paid';
        $order->payment_method = 'Midtrans Virtual Account (Simulasi)';
        $order->save();

        return redirect()->route('orders.show', $order->id)->with('success', 'Pembayaran Berhasil! Status pesanan kini Lunas (Paid) dan stok barang otomatis dipotong.');
    }

    // Customer order list history
    public function customerOrders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('orders.index', compact('orders'));
    }
}
