<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Laptop;
use App\Models\Cart;
use App\Models\PaymentProof;
use App\Models\User; // <-- PENTING: Tambahkan Import User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // 1. Tampilkan Halaman Checkout
    public function checkoutPage(Request $request)
    {
        $items = collect();

        if ($request->has('laptop_id')) {
            $laptop = Laptop::findOrFail($request->laptop_id);
            $laptop->quantity = 1;
            $items->push($laptop);
        }
        elseif ($request->has('from_cart')) {
            $items = Cart::where('user_id', Auth::id())->with('laptop')->get();
            if ($items->isEmpty()) return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        else {
            return redirect()->route('home');
        }

        return view('checkout.index', compact('items'));
    }

    // 2. Proses Simpan Order (DENGAN AUTO-SAVE PROFIL)
    public function processCheckout(Request $request)
    {
        $request->validate([
            'address' => 'required|string|min:10',
            'phone' => 'required|numeric|min_digits:10',
        ]);

        $address = $request->address;
        $phone = $request->phone;

        // FIX: Ambil User pakai Model User::find() biar pasti dapat object Eloquent
        // Auth::user() kadang cuma return interface/generic object yang gak punya method update()
        $user = User::find(Auth::id());

        // --- FITUR BARU: Auto-Update Profil ---
        // Jika profil user masih kosong, kita isikan dengan data dari checkout ini
        if ($user && (empty($user->address) || empty($user->phone))) {
            $user->update([
                'address' => $address,
                'phone' => $phone
            ]);
        }
        // ---------------------------------------

        // Skenario A: Single Order
        if ($request->has('laptop_id')) {
            $laptop = Laptop::findOrFail($request->laptop_id);

            if ($laptop->stock < 1) return back()->with('error', 'Stok habis!');

            $order = Order::create([
                'user_id' => $user->id,
                'laptop_id' => $laptop->id,
                'quantity' => 1,
                'total_price' => $laptop->price,
                'status' => 'pending_payment',
                'address' => $address,
                'phone' => $phone
            ]);

            return redirect()->route('my-orders.show', $order->id)->with('success', 'Pesanan dibuat! Silakan bayar.');
        }

        // Skenario B: Cart Order (Bulk)
        if ($request->has('from_cart')) {
            $carts = Cart::where('user_id', $user->id)->with('laptop')->get();

            DB::transaction(function () use ($carts, $user, $address, $phone) {
                foreach ($carts as $cart) {
                    Order::create([
                        'user_id' => $user->id,
                        'laptop_id' => $cart->laptop_id,
                        'quantity' => $cart->quantity,
                        'total_price' => $cart->laptop->price * $cart->quantity,
                        'status' => 'pending_payment',
                        'address' => $address,
                        'phone' => $phone
                    ]);
                }
                Cart::where('user_id', $user->id)->delete();
            });

            return redirect()->route('my-orders.index')->with('success', 'Semua pesanan berhasil dibuat!');
        }

        return back()->with('error', 'Terjadi kesalahan.');
    }

    // ... function index, show, uploadProof biarkan sama ...
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('laptop')->latest()->get();
        return view('my-orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())->with(['laptop', 'paymentProofs'])->findOrFail($id);
        return view('my-orders.show', compact('order'));
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate(['proof_image' => 'required|image|max:2048']);
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        PaymentProof::create([
            'order_id' => $order->id,
            'image_path' => $request->file('proof_image')->store('payment_proofs', 'public'),
            'amount' => $order->total_price,
            'is_dp' => false,
            'status' => 'pending'
        ]);

        $order->update(['status' => 'waiting_confirmation']);
        return back()->with('success', 'Bukti terkirim!');
    }
}
