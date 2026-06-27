<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $qty = $request->input('quantity', 1);

        if ($qty < 1) {
            return back()->with('error', 'Jumlah produk minimal 1.');
        }

        // Check stock for hardware type (barang/paket)
        if ($product->type != 'jasa' && !is_null($product->stock)) {
            if ($product->stock < $qty) {
                return back()->with('error', 'Stok tidak mencukupi. Stok saat ini: ' . $product->stock);
            }
        }

        $cart = session()->get('cart', []);

        // If product already in cart, increment quantity
        if (isset($cart[$id])) {
            $newQty = $cart[$id]['quantity'] + $qty;
            
            // Re-validate stock for combined quantity
            if ($product->type != 'jasa' && !is_null($product->stock)) {
                if ($product->stock < $newQty) {
                    return back()->with('error', 'Tidak dapat menambah produk. Total di keranjang melebihi stok yang tersedia.');
                }
            }
            $cart[$id]['quantity'] = $newQty;
        } else {
            // Add new product to cart
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $qty,
                'image' => $product->image,
                'type' => $product->type,
                'slug' => $product->slug,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang belanja.');
    }

    public function update(Request $request, $id)
    {
        $qty = $request->input('quantity');
        $product = Product::findOrFail($id);

        if ($qty < 1) {
            return $this->remove($id);
        }

        // Verify stock limits
        if ($product->type != 'jasa' && !is_null($product->stock)) {
            if ($product->stock < $qty) {
                return back()->with('error', 'Stok tidak mencukupi. Stok saat ini: ' . $product->stock);
            }
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $qty;
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Keranjang belanja berhasil diperbarui.');
        }

        return redirect()->route('cart.index')->with('error', 'Produk tidak ditemukan di keranjang.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
        }

        return redirect()->route('cart.index')->with('error', 'Produk tidak ditemukan di keranjang.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Keranjang belanja berhasil dikosongkan.');
    }
}
