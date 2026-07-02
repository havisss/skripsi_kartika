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
        ], [
            'phone.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        // Calculate pricing
        $productTotal = 0;
        foreach ($cart as $item) {
            $productTotal += $item['price'] * $item['quantity'];
        }

        // Total price = products total (no shipping cost)
        $totalPrice = $productTotal;

        // Generate Invoice Number: INV-YYYYMMDD-RAND
        $orderNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        // Create Order record
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => $orderNumber,
            'total_price' => $totalPrice,
            'shipping_cost' => 0,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => null,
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

    // Upload proof of payment for manual transfer
    public function uploadProof(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Access check: only owner can upload
        if (Auth::id() !== $order->user_id) {
            abort(403, 'Akses Ditolak');
        }

        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order->id)->with('error', 'Unggah bukti transfer hanya dapat dilakukan untuk pesanan yang berstatus pending.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'payment_proof.required' => 'Berkas bukti transfer wajib diunggah.',
            'payment_proof.image' => 'Berkas bukti transfer harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar yang diperbolehkan adalah jpeg, png, jpg, atau webp.',
            'payment_proof.max' => 'Ukuran maksimal berkas adalah 2MB.',
        ]);

        if ($request->hasFile('payment_proof')) {
            // Delete old proof if it exists
            if ($order->payment_proof) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($order->payment_proof);
            }

            // Store the file in 'payment_proofs' under 'public' disk
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            
            $order->update([
                'payment_proof' => $path
            ]);
        }

        return redirect()->route('orders.show', $order->id)->with('success', 'Bukti transfer berhasil diunggah! Mohon menunggu verifikasi dari Admin.');
    }

    // Customer order list history
    public function customerOrders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('orders.index', compact('orders'));
    }
}
