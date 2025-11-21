<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laptop;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Kartu Atas
        $totalLaptop = Laptop::sum('stock');
        $pesananBaru = Order::where('status', 'waiting_confirmation')->count();
        $totalUser = User::where('role', 'user')->count();
        $totalPendapatan = Order::whereIn('status', ['paid', 'dp_paid'])->sum('total_price');

        // 2. Data Orderan Terbaru (Limit 5) untuk Tabel Ringkasan
        $recentOrders = Order::with(['user', 'laptop'])
                             ->latest()
                             ->take(5)
                             ->get();

        // 3. Data Grafik Pendapatan Real (Per Bulan di Tahun Ini)
        $revenueData = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_price) as total')
        )
        ->whereIn('status', ['paid', 'dp_paid']) // Hanya hitung yang sudah bayar
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Siapkan array kosong untuk 12 bulan
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartValues = array_fill(0, 12, 0); // Isi 0 semua dulu

        // Isi data sesuai bulan yang ada di database
        foreach ($revenueData as $data) {
            // $data->month - 1 karena array mulai dari index 0
            $chartValues[$data->month - 1] = $data->total;
        }

        $chartData = [
            'labels' => $chartLabels,
            'data' => $chartValues
        ];

        return view('admin.dashboard', compact(
            'totalLaptop',
            'pesananBaru',
            'totalUser',
            'totalPendapatan',
            'chartData',
            'recentOrders' // <-- Kita kirim variabel baru ini
        ));
    }
}
