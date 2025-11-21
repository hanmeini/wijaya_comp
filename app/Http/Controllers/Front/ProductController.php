<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Laptop;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::where('stock', '>', 0);

        // Logika Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Logika Filter Kondisi
        if ($request->has('condition') && $request->condition != 'all') {
            $query->where('condition', $request->condition);
        }

        // Logika Sortir (Opsional)
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') $query->orderBy('price', 'asc');
            elseif ($request->sort == 'price_desc') $query->orderBy('price', 'desc');
            else $query->latest();
        } else {
            $query->latest();
        }

        $laptops = $query->paginate(12)->withQueryString();

        return view('products.index', compact('laptops'));
    }
}
