@extends('layouts.admin')

@section('content')
<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Tambah Laptop Baru</h2>
        <p class="text-sm text-gray-500">Masukkan detail produk dengan lengkap.</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-800 font-medium text-sm flex items-center gap-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri (2/3 Lebar) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Card Info Produk -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Informasi Produk</h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Laptop <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 transition-colors text-sm" placeholder="Contoh: MacBook Air M2...">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi & Spesifikasi <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="8" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 transition-colors text-sm" placeholder="Tulis spesifikasi lengkap...">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Kolom Kanan (1/3 Lebar) -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Card Detail Jual -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Detail Penjualan</h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-500 text-sm font-bold">Rp</span>
                        <input type="number" name="price" value="{{ old('price') }}" class="w-full pl-10 rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm" placeholder="0">
                    </div>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock') }}" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm">
                    @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                    <select name="condition" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900 text-sm">
                        <option value="" disabled selected>Pilih Kondisi</option>
                        <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>Baru (New)</option>
                        <option value="used" {{ old('condition') == 'used' ? 'selected' : '' }}>Bekas (Second)</option>
                    </select>
                    @error('condition') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-gray-100 pt-4 mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
                    <div class="flex items-center justify-center w-full">
                        <label for="image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6" id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                                <p class="text-xs text-gray-500">Klik untuk upload</p>
                            </div>
                            <!-- Preview Image (Hidden by default) -->
                            <img id="imagePreview" class="hidden w-full h-full object-cover rounded-xl">
                            <input id="image" name="image" type="file" class="hidden" accept="image/*" onchange="previewImage()" />
                        </label>
                    </div>
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-gray-900/20 transition-all flex items-center justify-center gap-2">
                <i class="fas fa-save"></i> Simpan Produk
            </button>
        </div>
    </div>
</form>

<script>
    function previewImage() {
        const image = document.querySelector('#image');
        const imgPreview = document.querySelector('#imagePreview');
        const placeholder = document.querySelector('#uploadPlaceholder');

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
            imgPreview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
    }
</script>
@endsection
