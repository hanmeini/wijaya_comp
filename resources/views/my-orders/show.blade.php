@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <!-- Back Button -->
    <a href="{{ route('my-orders.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-dark font-medium text-sm mb-8 transition-colors group">
        <i class="fas fa-arrow-left transform group-hover:-translate-x-1 transition-transform"></i>
        Kembali ke Pesanan Saya
    </a>

    <!-- 1. Header Status -->
    @php
        $statusColor = match($order->status) {
            'pending_payment' => 'bg-orange-50 border-orange-100 text-orange-700',
            'waiting_confirmation' => 'bg-blue-50 border-blue-100 text-blue-700',
            'dp_paid' => 'bg-cyan-50 border-cyan-100 text-cyan-700',
            'paid' => 'bg-emerald-50 border-emerald-100 text-emerald-700',
            'cancelled' => 'bg-red-50 border-red-100 text-red-700',
            default => 'bg-slate-50 border-slate-100 text-slate-700'
        };
        $statusIcon = match($order->status) {
            'pending_payment' => 'fa-clock',
            'waiting_confirmation' => 'fa-spinner fa-spin',
            'dp_paid' => 'fa-check-circle',
            'paid' => 'fa-check-circle',
            'cancelled' => 'fa-times-circle',
            default => 'fa-info-circle'
        };
        $statusTitle = match($order->status) {
            'pending_payment' => 'Menunggu Pembayaran',
            'waiting_confirmation' => 'Verifikasi Pembayaran',
            'dp_paid' => 'Pembayaran Diterima',
            'paid' => 'Pesanan Selesai',
            'cancelled' => 'Pesanan Dibatalkan',
            default => 'Status Pesanan'
        };
    @endphp

    <div class="rounded-3xl border p-6 text-center mb-8 {{ $statusColor }}">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/50 mb-3 shadow-sm">
            <i class="fas {{ $statusIcon }} text-2xl"></i>
        </div>
        <h1 class="text-xl font-bold mb-1">{{ $statusTitle }}</h1>
        <p class="text-sm opacity-90">Order ID: #{{ $order->id }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- 2. Kolom Kiri: Data Pengiriman & Produk -->
        <div class="space-y-6">

            <!-- KARTU PENGIRIMAN -->
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-dark mb-4 text-sm uppercase tracking-wider border-b border-slate-50 pb-2">
                    Data Pengiriman
                </h3>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 flex-shrink-0">
                            <i class="fas fa-user text-xs"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wide font-bold">Penerima</p>
                            <p class="font-bold text-dark">{{ Auth::user()->name }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-50 flex items-center justify-center text-green-500 flex-shrink-0">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wide font-bold">Kontak</p>
                            <p class="font-bold text-dark">{{ $order->phone ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wide font-bold">Alamat Kirim</p>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ $order->address ?? 'Alamat belum diisi (Pesanan Lama)' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Produk Singkat -->
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-dark mb-4 text-sm uppercase tracking-wider">Produk Dibeli</h3>
                <div class="flex gap-4 items-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-xl flex-shrink-0 overflow-hidden border border-slate-100">
                         @if($order->laptop && $order->laptop->image)
                            <img src="{{ asset('storage/' . $order->laptop->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center"><i class="fas fa-laptop text-slate-300"></i></div>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-sm line-clamp-2">
                            <a href="{{ route('product.detail', $order->laptop->slug) }}" class="hover:text-primary">
                                {{ $order->laptop->name }}
                            </a>
                        </h4>
                        <p class="text-xs text-slate-500 mt-1">{{ $order->quantity }} Unit x Rp {{ number_format($order->laptop->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Kolom Kanan: Pembayaran & Upload -->
        <div class="space-y-6">

            <!-- Info Rekening -->
            <div class="bg-dark text-white p-6 rounded-3xl relative overflow-hidden shadow-xl shadow-dark/20">
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total Tagihan</p>
                            <p class="text-2xl font-bold text-white mt-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-white/10 p-2 rounded-lg">
                            <i class="fas fa-wallet text-xl"></i>
                        </div>
                    </div>

                    <div class="border-t border-white/10 pt-4">
                        <p class="text-slate-400 text-xs mb-1">Transfer ke BCA</p>
                        <div class="flex items-center gap-2">
                            <p class="text-xl font-mono font-bold tracking-wider">123-456-7890</p>
                            <button onclick="navigator.clipboard.writeText('1234567890')" class="text-slate-400 hover:text-white text-xs"><i class="far fa-copy"></i></button>
                        </div>
                        <p class="text-slate-500 text-xs mt-1">a.n Laptop Store Official</p>
                    </div>
                </div>
            </div>

            <!-- Form Upload / Status Upload -->
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-dark text-lg mb-6">Konfirmasi Pembayaran</h3>

                @if($order->status == 'pending_payment')
                    <form action="{{ route('my-orders.upload', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="type" value="full">
                        <input type="hidden" name="amount" value="{{ $order->total_price }}">

                        <div class="mb-6">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Foto Bukti Transfer</label>

                            <!-- Area Preview (Muncul Setelah Pilih File) -->
                            <div id="preview-container" class="hidden mb-3 w-full h-40 rounded-2xl overflow-hidden border border-slate-200 relative group">
                                <img id="preview-image" class="w-full h-full object-cover">
                                <button type="button" onclick="resetUpload()" class="absolute top-2 right-2 bg-white/80 p-1.5 rounded-full text-red-500 shadow-sm hover:bg-white transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <!-- Area Upload (Hilang Setelah Pilih File) -->
                            <label id="upload-area" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 rounded-2xl cursor-pointer hover:bg-slate-50 hover:border-primary transition-colors group">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fas fa-cloud-upload-alt text-2xl text-slate-400 group-hover:text-primary mb-2 transition-colors"></i>
                                    <p class="text-sm text-slate-500 group-hover:text-dark">Klik untuk upload</p>
                                    <p class="text-xs text-slate-400">(Max 2MB)</p>
                                </div>
                                <input type="file" name="proof_image" id="proof_image" class="hidden" accept="image/*" required onchange="previewFile()">
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-primary/20 transform hover:-translate-y-1 flex items-center justify-center gap-2">
                            <i class="fas fa-paper-plane"></i> Kirim Bukti
                        </button>
                    </form>
                @else
                    <!-- HASIL UPLOAD (Tampil jika status bukan pending) -->
                    @php
                        $latestProof = $order->paymentProofs->last();
                    @endphp

                    <div class="text-center py-8 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        @if($latestProof)
                            <div class="mb-4 flex justify-center">
                                <div class="relative group w-32 h-32">
                                    <img src="{{ asset('storage/' . $latestProof->image_path) }}" class="w-full h-full object-cover rounded-2xl shadow-sm border border-slate-200">
                                    <!-- Overlay Hover -->
                                    <a href="{{ asset('storage/' . $latestProof->image_path) }}" target="_blank" class="absolute inset-0 bg-black/40 flex items-center justify-center rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity text-white">
                                        <i class="fas fa-eye text-lg"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="inline-flex items-center justify-center gap-2 text-green-600 bg-green-50 px-4 py-1.5 rounded-full mb-2">
                                <i class="fas fa-check-circle"></i>
                                <span class="text-xs font-bold uppercase tracking-wide">Bukti Terkirim</span>
                            </div>
                            <p class="text-sm text-slate-500">
                                @if($order->status == 'waiting_confirmation')
                                    Mohon tunggu verifikasi admin.
                                @else
                                    Pembayaran telah diproses.
                                @endif
                            </p>
                        @else
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-600 mb-3">
                                <i class="fas fa-check"></i>
                            </div>
                            <p class="font-bold text-dark">Pembayaran Selesai</p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Riwayat Bukti (List Lengkap) -->
            @if($order->paymentProofs->count() > 0)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-100">
                        <h4 class="font-bold text-dark text-sm">Riwayat Upload</h4>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach($order->paymentProofs as $proof)
                            <div class="p-4 flex gap-4 items-center">
                                <a href="{{ asset('storage/' . $proof->image_path) }}" target="_blank" class="block w-12 h-12 rounded-lg overflow-hidden border border-slate-200 relative group flex-shrink-0">
                                    <img src="{{ asset('storage/' . $proof->image_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                </a>
                                <div class="flex-grow">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="text-xs font-bold text-dark">Bukti #{{ $loop->iteration }}</p>
                                            <p class="text-[10px] text-slate-500">{{ $proof->created_at->format('d M, H:i') }}</p>
                                        </div>
                                        @if($proof->status == 'valid')
                                            <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded">Valid</span>
                                        @elseif($proof->status == 'invalid')
                                            <span class="text-[10px] font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded">Ditolak</span>
                                        @else
                                            <span class="text-[10px] font-bold text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded">Menunggu</span>
                                        @endif
                                    </div>
                                    @if($proof->admin_note)
                                        <p class="text-xs text-red-500 mt-1 italic">"{{ $proof->admin_note }}"</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Script Preview Image -->
<script>
    function previewFile() {
        const previewContainer = document.getElementById('preview-container');
        const uploadArea = document.getElementById('upload-area');
        const previewImage = document.getElementById('preview-image');
        const fileInput = document.getElementById('proof_image');
        const file = fileInput.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.classList.remove('hidden');
                uploadArea.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }

    function resetUpload() {
        const previewContainer = document.getElementById('preview-container');
        const uploadArea = document.getElementById('upload-area');
        const fileInput = document.getElementById('proof_image');

        fileInput.value = ''; // Clear input
        previewContainer.classList.add('hidden');
        uploadArea.classList.remove('hidden');
    }
</script>
@endsection
