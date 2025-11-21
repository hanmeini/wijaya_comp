<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentProof;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Update Index dengan Filter
    public function index(Request $request)
    {
        // Mulai query dasar
        $query = Order::with(['user', 'laptop'])->latest();

        // Cek apakah ada request filter status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Paginate dan pertahankan filter saat ganti halaman (withQueryString)
        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'laptop', 'paymentProofs'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function verifyPayment(Request $request, $proofId)
    {
        $request->validate([
            'action' => 'required|in:accept,reject',
            'admin_note' => 'nullable|string'
        ]);

        $proof = PaymentProof::findOrFail($proofId);
        $order = $proof->order;

        if ($request->action == 'accept') {
            $proof->update(['status' => 'valid']);
            $order->update(['status' => 'paid']);

            // Kurangi stok karena barang keluar
            if ($order->laptop) {
                $order->laptop->decrement('stock', $order->quantity);
            }

            $message = 'Pembayaran diterima! Stok berkurang dan pesanan diproses.';
        } else {
            $proof->update([
                'status' => 'invalid',
                'admin_note' => $request->admin_note ?? 'Bukti tidak valid, silakan upload ulang.'
            ]);

            $order->update(['status' => 'pending_payment']);
            $message = 'Pembayaran ditolak. User diminta upload ulang.';
        }

        return back()->with('success', $message);
    }
}
