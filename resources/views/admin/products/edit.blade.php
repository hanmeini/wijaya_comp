@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Edit Laptop</h2>
        <p class="text-sm text-gray-500">Perbarui informasi produk: {{ $product->name }}</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-800 font-medium text-sm flex items-center gap-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Informasi Produk</h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Laptop</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="8" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Detail Penjualan</h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-500 text-sm font-bold">Rp</span>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full pl-10 rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                    <select name="condition" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm">
                        <option value="new" {{ old('condition', $product->condition) == 'new' ? 'selected' : '' }}>Baru (New)</option>
                        <option value="used" {{ old('condition', $product->condition) == 'used' ? 'selected' : '' }}>Bekas (Second)</option>
                    </select>
                </div>

                <div class="border-t border-gray-100 pt-4 mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Produk</label>

                    @if($product->image)
                        <div class="mb-3 relative group">
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-32 object-cover rounded-xl border border-gray-200">
                            <div class="absolute inset-0 bg-black bg-opacity-50 rounded-xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity text-white text-xs">
                                Gambar Saat Ini
                            </div>
                        </div>
                    @endif

                    <input type="file" name="image" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 transition-all cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah.</p>
                </div>
            </div>

            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-yellow-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fas fa-save"></i> Update Produk
            </button>
        </div>
    </div>
</form>
@endsection
