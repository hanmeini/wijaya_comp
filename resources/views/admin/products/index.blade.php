@extends('layouts.admin')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Data Laptop</h2>
        <p class="text-gray-500 text-sm">Kelola inventaris produk toko.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium px-5 py-2.5 rounded-xl shadow-lg shadow-gray-900/20 flex items-center gap-2 transition-all">
        <i class="fas fa-plus"></i> Tambah Laptop
    </a>
</div>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <th class="p-4">Produk</th>
                    <th class="p-4">Harga</th>
                    <th class="p-4">Stok</th>
                    <th class="p-4">Kondisi</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($laptops as $laptop)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="p-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden border border-gray-200">
                                @if($laptop->image)
                                    <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $laptop->name }}</h4>
                                <p class="text-gray-500 text-xs truncate w-48">{{ Str::limit($laptop->description, 40) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 font-semibold text-gray-700">
                        Rp {{ number_format($laptop->price, 0, ',', '.') }}
                    </td>
                    <td class="p-4">
                        @if($laptop->stock > 5)
                            <span class="text-green-600 bg-green-50 px-2.5 py-1 rounded-lg text-xs font-bold">{{ $laptop->stock }} Unit</span>
                        @elseif($laptop->stock > 0)
                            <span class="text-yellow-600 bg-yellow-50 px-2.5 py-1 rounded-lg text-xs font-bold">{{ $laptop->stock }} Unit</span>
                        @else
                            <span class="text-red-600 bg-red-50 px-2.5 py-1 rounded-lg text-xs font-bold">Habis</span>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($laptop->condition == 'new')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Baru
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Second
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.products.edit', $laptop->id) }}" class="p-2 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $laptop->id) }}" method="POST" onsubmit="return confirm('Hapus laptop ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-400">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-box-open text-4xl mb-3 opacity-50"></i>
                            <p>Belum ada data laptop.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination (Jika ada) -->
    <div class="p-4 border-t border-gray-100">
        {{ $laptops->links('pagination::tailwind') }}
    </div>
</div>
@endsection
