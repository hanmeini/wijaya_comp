<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laptop;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 4 Laptop Terbaru untuk "New Arrivals"
        $latestLaptops = Laptop::where('stock', '>', 0)
                               ->latest()
                               ->take(4)
                               ->get();

        // Ambil 4 Laptop "Featured" (Misal yang kondisinya 'new' dan stok banyak)
        // Ini contoh logika rekomendasi sederhana
        $featuredLaptops = Laptop::where('stock', '>', 0)
                                 ->where('condition', 'new')
                                 ->inRandomOrder()
                                 ->take(4)
                                 ->get();

        return view('welcome', compact('latestLaptops', 'featuredLaptops'));
    }

    public function show($slug)
    {
        $laptop = Laptop::where('slug', $slug)->firstOrFail();
        return view('detail', compact('laptop'));
    }
}
