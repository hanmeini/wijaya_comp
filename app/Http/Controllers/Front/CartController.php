<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('laptop')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('cart.index', compact('carts'));
    }

    public function store(Request $request, $laptopId)
    {
        $laptop = Laptop::findOrFail($laptopId);

        if ($laptop->stock < 1) {
            return back()->with('error', 'Stok habis!');
        }

        $cart = Cart::where('user_id', Auth::id())
                    ->where('laptop_id', $laptopId)
                    ->first();

        if ($cart) {
            // Kalau sudah ada, tambah quantity
            // Cek stok dulu apakah cukup
            if ($cart->quantity + 1 <= $laptop->stock) {
                $cart->increment('quantity');
                return redirect()->route('cart.index')->with('success', 'Jumlah barang ditambah!');
            } else {
                return back()->with('error', 'Stok tidak mencukupi untuk menambah lagi.');
            }
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'laptop_id' => $laptopId,
                'quantity' => 1
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Berhasil masuk keranjang!');
    }

    // --- FITUR BARU: Update Quantity ---
    public function update(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        $action = $request->input('action');

        if ($action === 'plus') {
            // Cek stok sebelum nambah
            if ($cart->quantity < $cart->laptop->stock) {
                $cart->increment('quantity');
            } else {
                return back()->with('error', 'Stok maksimal tercapai!');
            }
        } elseif ($action === 'minus') {
            if ($cart->quantity > 1) {
                $cart->decrement('quantity');
            } else {
                // Opsional: Kalau 1 dikurangin, mau dihapus atau tetep 1?
                // Di sini kita biarkan 1. User harus klik hapus manual kalau mau remove.
            }
        }

        return back();
    }

    public function destroy($id)
    {
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cart->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
