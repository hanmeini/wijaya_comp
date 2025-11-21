@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Detail Pesanan <span class="text-gray-400 font-mono text-lg">#{{ $order->id }}</span></h2>
        <p class="text-sm text-gray-500">Dibuat pada: {{ $order->created_at->format('d M Y, H:i') }}</p>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium text-sm py-2 px-4 rounded-xl shadow-sm transition-colors flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Kiri: Informasi Pesanan -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Card Info Customer & Pengiriman -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Data Pengiriman</h3>

            <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800">{{ $order->user ? $order->user->name : 'User Dihapus' }}</p>
                    <p class="text-xs text-gray-500">{{ $order->user ? $order->user->email : '-' }}</p>
                </div>
            </div>

            <!-- BAGIAN ALAMAT & HP (BARU) -->
            <div class="mb-4 bg-gray-50 p-3 rounded-xl border border-gray-200/50">
                <div class="flex items-center gap-2 mb-2 text-green-600 font-bold text-sm">
                    <i class="fab fa-whatsapp"></i> {{ $order->phone ?? '-' }}
                </div>
                <div class="flex items-start gap-2 text-gray-600 text-sm">
                    <i class="fas fa-map-marker-alt mt-1 text-red-500"></i>
                    <p>{{ $order->address ?? 'Alamat tidak tersedia' }}</p>
                </div>
            </div>

            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2 mt-6">Rincian Barang</h3>

            <div class="flex gap-4 mb-4">
                @if($order->laptop && $order->laptop->image)
                    <img src="{{ asset('storage/' . $order->laptop->image) }}" class="w-16 h-16 rounded-lg object-cover border border-gray-200">
                @else
                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 border border-gray-200">
                        <i class="fas fa-image"></i>
                    </div>
                @endif

                <div>
                    <p class="font-bold text-sm text-gray-800">
                        {{ $order->laptop ? $order->laptop->name : 'Produk Telah Dihapus' }}
                    </p>
                    <p class="text-xs text-gray-500">
                        @if($order->laptop)
                            {{ $order->laptop->condition == 'new' ? 'Baru' : 'Bekas' }}
                        @else
                            -
                        @endif
                    </p>
                    <p class="text-blue-600 font-bold text-sm mt-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Status Saat Ini -->
            <div class="bg-gray-50 rounded-xl p-4 mt-6">
                <p class="text-xs text-gray-500 mb-1">Status Pesanan:</p>
                @php
                    $statusColors = [
                        'pending_payment' => 'text-gray-600',
                        'waiting_confirmation' => 'text-yellow-600',
                        'dp_paid' => 'text-blue-600',
                        'paid' => 'text-green-600',
                        'cancelled' => 'text-red-600',
                    ];
                    $color = $statusColors[$order->status] ?? 'text-gray-600';
                @endphp
                <p class="font-bold {{ $color }} text-lg">
                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Kanan: Bukti Pembayaran (Tetap Sama) -->
    <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-full">
            <h3 class="text-sm font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-receipt text-gray-400"></i> Riwayat Pembayaran / Bukti Transfer
            </h3>

            @forelse($order->paymentProofs as $proof)
                <div class="mb-6 last:mb-0 border border-gray-100 rounded-xl p-4 {{ $proof->status == 'pending' ? 'bg-yellow-50/50 border-yellow-200 ring-1 ring-yellow-200' : 'bg-gray-50' }}">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="w-full md:w-1/3">
                            <a href="{{ asset('storage/' . $proof->image_path) }}" target="_blank" class="block relative group overflow-hidden rounded-xl border border-gray-200">
                                <img src="{{ asset('storage/' . $proof->image_path) }}" class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all flex items-center justify-center">
                                    <i class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 text-2xl"></i>
                                </div>
                            </a>
                        </div>

                        <div class="w-full md:w-2/3 flex flex-col">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-gray-800 text-lg">
                                        {{ $proof->is_dp ? 'Pembayaran DP' : 'Pelunasan' }}
                                    </h4>
                                    <p class="text-gray-500 text-sm">Rp {{ number_format($proof->amount, 0, ',', '.') }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $proof->created_at->diffForHumans() }}</p>
                                </div>

                                @if($proof->status == 'valid')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200">
                                        <i class="fas fa-check mr-1"></i> Valid
                                    </span>
                                @elseif($proof->status == 'invalid')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold border border-red-200">
                                        <i class="fas fa-times mr-1"></i> Ditolak
                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold border border-yellow-200 animate-pulse">
                                        Perlu Cek
                                    </span>
                                @endif
                            </div>

                            @if($proof->status == 'pending')
                                <form action="{{ route('admin.orders.verify', $proof->id) }}" method="POST" class="mt-auto pt-4 border-t border-yellow-200/50">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="text-xs font-medium text-gray-600 mb-1 block">Catatan Admin (Opsional):</label>
                                        <input type="text" name="admin_note" class="w-full text-sm rounded-lg border-gray-200 focus:border-yellow-500 focus:ring-yellow-500" placeholder="Alasan tolak atau catatan tambahan...">
                                    </div>

                                    <div class="flex gap-3">
                                        <button type="submit" name="action" value="accept" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg text-sm font-bold shadow-sm transition-colors" onclick="return confirm('Terima pembayaran ini?')">
                                            <i class="fas fa-check mr-1"></i> Terima
                                        </button>
                                        <button type="submit" name="action" value="reject" class="flex-1 bg-white border border-red-200 text-red-600 hover:bg-red-50 py-2 px-4 rounded-lg text-sm font-bold transition-colors" onclick="return confirm('Tolak pembayaran ini?')">
                                            <i class="fas fa-times mr-1"></i> Tolak
                                        </button>
                                    </div>
                                </form>
                            @endif

                            @if($proof->admin_note && $proof->status != 'pending')
                                <div class="mt-4 bg-gray-50 p-3 rounded-lg border border-gray-200 text-sm text-gray-600 italic">
                                    <span class="font-bold not-italic text-gray-800">Note:</span> "{{ $proof->admin_note }}"
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center h-64 text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <i class="fas fa-file-invoice-dollar text-4xl mb-2 opacity-50"></i>
                    <p class="text-sm">Belum ada bukti pembayaran.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
