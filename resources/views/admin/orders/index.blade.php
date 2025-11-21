@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Pesanan Masuk</h2>
        <p class="text-gray-500 text-sm">Pantau transaksi dan pembayaran user.</p>
    </div>
</div>

<!-- Filter Tabs -->
<div class="flex flex-wrap gap-2 mb-6">
    @php
        $currentStatus = request('status', 'all');
        $filters = [
            'all' => 'Semua',
            'pending_payment' => 'Belum Bayar',
            'waiting_confirmation' => 'Perlu Cek',
            'paid' => 'Lunas',
            'cancelled' => 'Batal'
        ];
    @endphp

    @foreach($filters as $key => $label)
        <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition-all border
           {{ $currentStatus == $key
              ? 'bg-gray-900 text-white border-gray-900 shadow-md'
              : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
           {{ $label }}
        </a>
    @endforeach
</div>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <th class="p-4">Order ID</th>
                    <th class="p-4">Pembeli</th>
                    <th class="p-4">Produk</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="p-4 font-mono text-gray-500">#{{ $order->id }}</td>

                    <!-- User Info -->
                    <td class="p-4">
                        @if($order->user)
                            <div class="font-bold text-gray-800">{{ $order->user->name }}</div>
                            <div class="text-xs text-gray-400">{{ $order->user->email }}</div>
                        @else
                            <div class="font-bold text-red-500 italic">User Dihapus</div>
                            <div class="text-xs text-gray-400">-</div>
                        @endif
                    </td>

                    <!-- Laptop Info -->
                    <td class="p-4 text-gray-600">
                        @if($order->laptop)
                            <div class="font-medium text-gray-900">{{ $order->laptop->name }}</div>
                            <div class="text-xs text-gray-500">Qty: {{ $order->quantity }} Unit</div>
                        @else
                            <span class="text-red-500 italic">Produk Telah Dihapus</span>
                        @endif
                    </td>

                    <td class="p-4 font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>

                    <!-- Status Badge -->
                    <td class="p-4">
                        @php
                            $statusStyles = [
                                'pending_payment' => 'bg-gray-100 text-gray-600',
                                'waiting_confirmation' => 'bg-yellow-50 text-yellow-700 border-yellow-100 border animate-pulse',
                                'dp_paid' => 'bg-blue-50 text-blue-700 border-blue-100 border',
                                'paid' => 'bg-green-50 text-green-700 border-green-100 border',
                                'cancelled' => 'bg-red-50 text-red-700',
                            ];
                            $style = $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600';
                            $label = ucwords(str_replace('_', ' ', $order->status));

                            // Custom Label bahasa Indonesia
                            $indoLabel = match($order->status) {
                                'pending_payment' => 'Belum Bayar',
                                'waiting_confirmation' => 'Perlu Cek',
                                'paid' => 'Lunas',
                                'cancelled' => 'Batal',
                                default => $label
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $style }}">
                            {{ $indoLabel }}
                        </span>
                    </td>

                    <td class="p-4 text-right">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1">
                            Detail <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-clipboard-list text-4xl mb-3 opacity-30"></i>
                            <p>Tidak ada pesanan dengan status ini.</p>
                            @if(request('status') && request('status') != 'all')
                                <a href="{{ route('admin.orders.index') }}" class="text-blue-600 text-xs mt-2 hover:underline">Reset Filter</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="p-4 border-t border-gray-100">
        {{ $orders->links('pagination::tailwind') }}
    </div>
</div>
@endsection
