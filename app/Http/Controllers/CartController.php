<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = session('cart', []);

        return view('cart', compact('carts'));
    }

    public function patch(Request $request, int|string $id): RedirectResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:increase,decrease',
        ]);

        $cart = session('cart', []);

        if (! isset($cart[$id])) {
            return redirect()->route('cart')->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $currentQty = (int) ($cart[$id]['quantity'] ?? 1);

        if ($validated['action'] === 'increase') {
            $product = Product::find($id);
            $maxStock = $product ? (int) $product->stock_quantity : null;

            if ($maxStock !== null && $currentQty >= $maxStock) {
                return redirect()->route('cart')->with('error', 'Jumlah melebihi stok produk yang tersedia.');
            }

            $cart[$id]['quantity'] = $currentQty + 1;
        } elseif ($validated['action'] === 'decrease') {
            if ($currentQty > 1) {
                $cart[$id]['quantity'] = $currentQty - 1;
            } else {
                unset($cart[$id]);
            }
        }

        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Jumlah item di keranjang diperbarui.');
    }

    public function destroy(int|string $id): RedirectResponse
    {
        $cart = session('cart', []);

        if (! isset($cart[$id])) {
            return redirect()->route('cart')->with('error', 'Item tidak ditemukan di keranjang.');
        }

        unset($cart[$id]);
        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Item dihapus dari keranjang.');
    }
}