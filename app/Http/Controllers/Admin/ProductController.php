<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Buat bikin slug otomatis
use Illuminate\Support\Facades\Storage; // Buat hapus gambar lama

class ProductController extends Controller
{
    // Menampilkan daftar laptop
    public function index()
    {
        $laptops = Laptop::latest()->paginate(10); // Ambil data terbaru, 10 per halaman
        return view('admin.products.index', compact('laptops'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('admin.products.create');
    }

    // Menyimpan data ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'condition' => 'required|in:new,used',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan ke folder 'public/products'
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Laptop::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name), // "Asus ROG" -> "asus-rog"
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'condition' => $request->condition,
            'image' => $imagePath
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Laptop berhasil ditambahkan!');
    }

    // Menampilkan form edit (Nanti kita buat view-nya di langkah selanjutnya)
    public function edit(Laptop $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // Update data
    public function update(Request $request, Laptop $product)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'condition' => 'required|in:new,used',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Data laptop diperbarui!');
    }

    // Hapus data
    public function destroy(Laptop $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Laptop dihapus!');
    }
}
